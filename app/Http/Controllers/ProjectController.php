<?php

namespace App\Http\Controllers;

use App\Jobs\BuildSubmissionBundleJob;
use App\Jobs\InspectVideoArtifactJob;
use App\Models\Project;
use App\Models\ProjectArtifact;
use App\Models\SubmissionRule;
use App\Services\HealthCheckService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\BinaryFileResponse;

class ProjectController extends Controller
{
    public function index(): View
    {
        $user = Auth::user();
        $query = Project::with(['user', 'rule', 'artifacts', 'revisionTickets'])->latest();

        if ($user->isStudent()) {
            $query->where('user_id', $user->id);
        }

        $projects = $query->get();
        $rules = SubmissionRule::where('is_active', true)->get();

        return view('projects.index', compact('projects', 'rules'));
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'rule_id' => 'required|exists:submission_rules,id',
            'title' => 'required|string|max:140',
            'description' => 'nullable|string|max:2000',
            'repo_url' => 'nullable|url|max:500',
            'live_url' => 'nullable|url|max:500',
        ]);

        $project = Project::create([
            'user_id' => Auth::id(),
            'rule_id' => $data['rule_id'],
            'title' => $data['title'],
            'description' => $data['description'] ?? null,
            'repo_url' => $data['repo_url'] ?? null,
            'live_url' => $data['live_url'] ?? null,
            'status' => Project::STATUS_DRAFT,
        ]);

        $project->appendPipelineLog('created', 'passed', 'Proyek SKL dibuat dan siap untuk validasi artefak.');

        return redirect()->route('projects.show', $project)->with('status', 'Proyek berhasil dibuat. Silakan jalankan Health Check dan unggah artefak.');
    }

    public function show(Project $project): View
    {
        $this->authorizeProject($project);
        $project->load(['user', 'rule', 'artifacts', 'revisionTickets']);
        $artifactLabels = SubmissionRule::artifactTypeLabels();

        return view('projects.show', compact('project', 'artifactLabels'));
    }

    public function update(Request $request, Project $project): RedirectResponse
    {
        $this->authorizeProject($project);
        $data = $request->validate([
            'title' => 'required|string|max:140',
            'description' => 'nullable|string|max:2000',
            'repo_url' => 'nullable|url|max:500',
            'live_url' => 'nullable|url|max:500',
        ]);

        $project->update($data);

        return back()->with('status', 'Informasi proyek diperbarui.');
    }

    public function runHealthCheck(Project $project, HealthCheckService $healthCheck): JsonResponse|RedirectResponse
    {
        $this->authorizeProject($project);

        $live = $healthCheck->checkLiveUrl($project->live_url);
        $gh = $healthCheck->checkGitHubRepo($project->repo_url);

        $project->update([
            'live_url_status' => $live['status'],
            'live_url_latency_ms' => $live['latency_ms'],
            'live_url_checked_at' => now(),
            'github_meta' => $gh,
        ]);

        $project->appendPipelineLog('health_check', ($live['ok'] || ! $project->live_url) && $gh['is_public'] ? 'passed' : 'warning', $live['message'].' '.$gh['message']);
        $score = $project->recalculateReadinessScore();

        if (request()->expectsJson()) {
            return response()->json([
                'live' => $live,
                'github' => $gh,
                'readiness_score' => $score,
            ]);
        }

        return back()->with('status', "Health Check selesai. Skor kesiapan saat ini: {$score}/100.");
    }

    public function recheckArtifact(Project $project, ProjectArtifact $artifact): RedirectResponse
    {
        $this->authorizeProject($project);
        abort_unless($artifact->project_id === $project->id, 404);

        if (config('skl.async_queue')) {
            InspectVideoArtifactJob::dispatch($artifact->id);
        } else {
            InspectVideoArtifactJob::dispatchSync($artifact->id);
        }

        return back()->with('status', 'Validasi ulang artefak selesai dijalankan.');
    }

    public function deleteArtifact(Project $project, int $artifactId): RedirectResponse
    {
        $this->authorizeProject($project);
        $artifact = ProjectArtifact::where('project_id', $project->id)->find($artifactId);
        if (! $artifact) {
            return redirect()->route('projects.show', $project)->with('status', 'Artefak sudah dihapus sebelumnya.');
        }

        if ($artifact->storage_path && Storage::disk('local')->exists($artifact->storage_path)) {
            Storage::disk('local')->delete($artifact->storage_path);
        }
        if ($artifact->processed_path && Storage::disk('local')->exists($artifact->processed_path)) {
            Storage::disk('local')->delete($artifact->processed_path);
        }

        $artifact->delete();
        $project->recalculateReadinessScore();

        return redirect()->route('projects.show', $project)->with('status', 'Artefak dihapus dan skor kesiapan diperbarui.');
    }

    public function buildBundle(Project $project): JsonResponse|RedirectResponse
    {
        $this->authorizeProject($project);

        if (config('skl.async_queue')) {
            BuildSubmissionBundleJob::dispatch($project->id);
        } else {
            BuildSubmissionBundleJob::dispatchSync($project->id);
        }

        $project->refresh();

        if (request()->expectsJson()) {
            return response()->json([
                'ok' => true,
                'bundle_sha256' => $project->bundle_sha256,
                'download_url' => route('projects.bundle.download', $project),
            ]);
        }

        return back()->with('status', 'Arsip ZIP & manifest SHA-256 berhasil dibuat!');
    }

    public function downloadBundle(Project $project): BinaryFileResponse
    {
        $this->authorizeProject($project);
        abort_unless($project->bundle_path && Storage::disk('local')->exists($project->bundle_path), 404, 'Bundle ZIP belum dibuat.');

        $absPath = Storage::disk('local')->path($project->bundle_path);

        return response()->download($absPath, basename($absPath));
    }

    public function downloadArtifact(Project $project, ProjectArtifact $artifact): BinaryFileResponse|RedirectResponse
    {
        $this->authorizeProject($project);
        abort_unless($artifact->project_id === $project->id, 404);

        $path = $artifact->processed_path ?: $artifact->storage_path;
        if (! $path || ! Storage::disk('local')->exists($path)) {
            return back()->withErrors(['artifact' => 'Berkas fisik untuk artefak sampel ini belum tersedia di storage lokal. Unggah file asli lewat Chunked Upload untuk mengunduhnya.']);
        }

        return response()->download(
            Storage::disk('local')->path($path),
            $artifact->standardized_filename ?: $artifact->original_filename
        );
    }

    private function authorizeProject(Project $project): void
    {
        $user = Auth::user();
        if ($user->isStudent() && $project->user_id !== $user->id) {
            abort(403, 'Anda tidak memiliki akses ke proyek murid lain.');
        }
    }
}
