<?php

namespace App\Http\Controllers;

use App\Models\Project;
use App\Models\RevisionTicket;
use App\Services\HealthCheckService;
use App\Services\RevisionReportService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\BinaryFileResponse;

class RevisionController extends Controller
{
    public function index(Project $project): View
    {
        $this->authorizeAccess($project);
        $project->load(['user', 'rule', 'revisionTickets']);

        return view('revisions.index', compact('project'));
    }

    public function storeTicket(Request $request, Project $project): RedirectResponse
    {
        $this->authorizeAccess($project);
        $data = $request->validate([
            'examiner_name' => 'nullable|string|max:120',
            'issue_description' => 'required|string|max:2000',
        ]);

        RevisionTicket::create([
            'project_id' => $project->id,
            'examiner_id' => Auth::user()->isExaminer() ? Auth::id() : null,
            'examiner_name' => $data['examiner_name'] ?: Auth::user()->name,
            'issue_description' => $data['issue_description'],
            'is_resolved' => false,
        ]);

        $project->recalculateReadinessScore();

        return back()->with('status', 'Tiket revisi sidang ditambahkan.');
    }

    public function updateTicket(Request $request, Project $project, RevisionTicket $ticket): RedirectResponse
    {
        $this->authorizeAccess($project);
        abort_unless($ticket->project_id === $project->id, 404);

        $data = $request->validate([
            'github_commit_sha' => 'nullable|string|max:64',
            'resolution_notes' => 'nullable|string|max:2000',
            'code_diff_snippet' => 'nullable|string|max:20000',
            'before_image' => 'nullable|image|mimes:png,jpg,jpeg|max:5120',
            'after_image' => 'nullable|image|mimes:png,jpg,jpeg|max:5120',
            'is_resolved' => 'nullable|boolean',
        ]);

        if ($request->hasFile('before_image')) {
            $data['before_image_path'] = $request->file('before_image')->store("revisions/project_{$project->id}", 'local');
        }
        if ($request->hasFile('after_image')) {
            $data['after_image_path'] = $request->file('after_image')->store("revisions/project_{$project->id}", 'local');
        }

        $isResolved = $request->boolean('is_resolved');
        $ticket->update([
            'github_commit_sha' => $data['github_commit_sha'] ?? $ticket->github_commit_sha,
            'resolution_notes' => $data['resolution_notes'] ?? $ticket->resolution_notes,
            'code_diff_snippet' => $data['code_diff_snippet'] ?? $ticket->code_diff_snippet,
            'before_image_path' => $data['before_image_path'] ?? $ticket->before_image_path,
            'after_image_path' => $data['after_image_path'] ?? $ticket->after_image_path,
            'is_resolved' => $isResolved,
            'resolved_at' => $isResolved ? ($ticket->resolved_at ?: now()) : null,
        ]);

        $project->recalculateReadinessScore();

        return back()->with('status', 'Tiket revisi & bukti Before-After disimpan.');
    }

    public function fetchDiff(Request $request, Project $project, RevisionTicket $ticket, HealthCheckService $healthCheck): JsonResponse|RedirectResponse
    {
        $this->authorizeAccess($project);
        abort_unless($ticket->project_id === $project->id, 404);

        $sha = $request->input('github_commit_sha') ?: $ticket->github_commit_sha;
        $result = $healthCheck->fetchGitCommitDiff($project->repo_url, (string) $sha);

        if ($result['ok']) {
            $ticket->update([
                'github_commit_sha' => $sha,
                'code_diff_snippet' => $result['diff'],
            ]);
        }

        if ($request->expectsJson()) {
            return response()->json($result);
        }

        return back()->with('status', $result['message']);
    }

    public function ticketImage(Project $project, RevisionTicket $ticket, string $side): BinaryFileResponse
    {
        $this->authorizeAccess($project);
        abort_unless($ticket->project_id === $project->id, 404);

        $path = $side === 'before' ? $ticket->before_image_path : $ticket->after_image_path;
        abort_unless($path && Storage::disk('local')->exists($path), 404);

        return response()->file(Storage::disk('local')->path($path));
    }

    public function exportPdf(Project $project, RevisionReportService $reports): Response
    {
        $this->authorizeAccess($project);
        $bytes = $reports->generatePdf($project);
        $filename = $project->rule->formatBaseFilename($project->user, $project).'_REVISI.pdf';

        return response($bytes, 200, [
            'Content-Type' => 'application/pdf',
            'Content-Disposition' => 'attachment; filename="'.$filename.'"',
        ]);
    }

    public function exportDocx(Project $project, RevisionReportService $reports): Response
    {
        $this->authorizeAccess($project);
        $bytes = $reports->generateDocx($project);
        $filename = $project->rule->formatBaseFilename($project->user, $project).'_REVISI.docx';

        return response($bytes, 200, [
            'Content-Type' => 'application/vnd.openxmlformats-officedocument.wordprocessingml.document',
            'Content-Disposition' => 'attachment; filename="'.$filename.'"',
        ]);
    }

    private function authorizeAccess(Project $project): void
    {
        $user = Auth::user();
        if ($user->isStudent() && $project->user_id !== $user->id) {
            abort(403);
        }
    }
}
