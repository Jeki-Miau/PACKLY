<?php

namespace App\Http\Controllers;

use App\Models\Project;
use App\Models\SubmissionRule;
use App\Services\RevisionReportService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class ExaminerController extends Controller
{
    public function index(Request $request): View
    {
        abort_unless(Auth::user()->isExaminer(), 403, 'Halaman khusus Penguji & Kaprog.');

        $dept = $request->query('dept');
        $status = $request->query('status');

        $projects = Project::with(['user', 'rule', 'artifacts', 'revisionTickets'])
            ->when($dept, fn ($q) => $q->whereHas('rule', fn ($r) => $r->where('department_code', $dept)))
            ->when($status, fn ($q) => $q->where('status', $status))
            ->latest()
            ->get();

        $rules = SubmissionRule::where('is_active', true)->get();

        return view('examiner.index', compact('projects', 'rules', 'dept', 'status'));
    }

    public function approve(Project $project): RedirectResponse
    {
        abort_unless(Auth::user()->isExaminer(), 403);

        $openTickets = $project->revisionTickets()->where('is_resolved', false)->count();
        if ($openTickets > 0) {
            return back()->withErrors(['approve' => "Masih ada {$openTickets} tiket revisi yang belum diselesaikan murid."]);
        }

        $project->update([
            'approved_by' => Auth::id(),
            'approved_at' => now(),
            'status' => Project::STATUS_PASSED,
        ]);

        $project->recalculateReadinessScore();
        $project->appendPipelineLog('examiner_approval', 'passed', 'Disetujui Layak Sidang oleh '.Auth::user()->name);

        return back()->with('status', "Proyek '{$project->title}' dinyatakan LAYAK SIDANG.");
    }

    public function readinessCard(Project $project, RevisionReportService $reports): View
    {
        $user = Auth::user();
        if ($user->isStudent() && $project->user_id !== $user->id) {
            abort(403);
        }

        $project->load(['user', 'rule', 'artifacts', 'revisionTickets', 'approver']);
        $qrSvg = $reports->generateQrSvg($project);

        return view('examiner.readiness-card', compact('project', 'qrSvg'));
    }

    public function verifyPublic(string $token, RevisionReportService $reports): View
    {
        $project = Project::with(['user', 'rule', 'artifacts', 'approver'])
            ->where('verification_token', $token)
            ->firstOrFail();

        $qrSvg = $reports->generateQrSvg($project);

        return view('examiner.verify-public', compact('project', 'qrSvg'));
    }
}
