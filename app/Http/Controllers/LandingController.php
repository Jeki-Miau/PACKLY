<?php

namespace App\Http\Controllers;

use App\Models\Project;
use App\Models\ProjectArtifact;
use App\Models\SubmissionRule;
use App\Services\HealthCheckService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class LandingController extends Controller
{
    public function index(): View
    {
        $rules = SubmissionRule::where('is_active', true)->orderBy('id')->get();
        $stats = [
            'projects_count' => Project::count(),
            'artifacts_count' => ProjectArtifact::count(),
            'passed_count' => Project::where('status', Project::STATUS_PASSED)->count(),
        ];

        return view('landing', compact('rules', 'stats'));
    }

    public function simulateCheck(Request $request, HealthCheckService $healthCheck): JsonResponse
    {
        $validated = $request->validate([
            'department_code' => 'required|string|exists:submission_rules,department_code',
            'repo_url' => 'nullable|string|max:500',
            'live_url' => 'nullable|string|max:500',
            'video_duration_sec' => 'nullable|integer|min:0|max:3600',
            'video_size_mb' => 'nullable|numeric|min:0|max:2000',
            'has_audio' => 'nullable|boolean',
        ]);

        $rule = SubmissionRule::where('department_code', $validated['department_code'])->firstOrFail();

        $score = 0;
        $checks = [];

        // Video duration & size against rule
        $dur = (int) ($validated['video_duration_sec'] ?? 120);
        $sizeMb = (float) ($validated['video_size_mb'] ?? 45);
        $hasAudio = (bool) ($validated['has_audio'] ?? true);

        if ($dur >= $rule->min_video_sec && $dur <= $rule->max_video_sec) {
            $score += 25;
            $checks[] = ['label' => "Durasi {$dur}s masuk rubrik ({$rule->min_video_sec}-{$rule->max_video_sec}s)", 'ok' => true];
        } else {
            $checks[] = ['label' => "Durasi {$dur}s di luar rubrik ({$rule->min_video_sec}-{$rule->max_video_sec}s)", 'ok' => false];
        }

        if ($sizeMb <= $rule->max_video_mb && $sizeMb > 0) {
            $score += 15;
            $checks[] = ['label' => "Ukuran {$sizeMb} MB <= batas {$rule->max_video_mb} MB", 'ok' => true];
        } else {
            $checks[] = ['label' => "Ukuran {$sizeMb} MB melebihi {$rule->max_video_mb} MB", 'ok' => false];
        }

        if (! $rule->require_audio_track || $hasAudio) {
            $score += 20;
            $checks[] = ['label' => 'Trek audio demonstrasi aktif', 'ok' => true];
        } else {
            $checks[] = ['label' => 'Video bisu (tidak ada trek audio)', 'ok' => false];
        }

        if (! empty($validated['live_url'])) {
            $live = $healthCheck->checkLiveUrl($validated['live_url']);
            $score += $live['ok'] ? 20 : 5;
            $checks[] = ['label' => $live['message'], 'ok' => $live['ok']];
        } else {
            $score += 10;
            $checks[] = ['label' => 'Simulasi URL: siap dicek HTTP 200 OK', 'ok' => true];
        }

        if (! empty($validated['repo_url'])) {
            $gh = $healthCheck->checkGitHubRepo($validated['repo_url']);
            $score += ($gh['is_public'] && (! $rule->require_readme || $gh['has_readme'])) ? 20 : 5;
            $checks[] = ['label' => $gh['message'], 'ok' => $gh['is_public'] && (! $rule->require_readme || $gh['has_readme'])];
        } else {
            $score += 15;
            $checks[] = ['label' => 'Simulasi GitHub: README.md & repo publik', 'ok' => true];
        }

        return response()->json([
            'score' => min(100, $score),
            'verdict' => $score >= 80 ? 'PASS — Layak Sidang' : ($score >= 55 ? 'PERLU PERBAIKAN' : 'DITOLAK LINTER'),
            'naming_preview' => str_replace(
                ['{NISN}', '{NAME}', '{PROJECT}', '{DEPT}'],
                ['0074819201', 'RAFI_PRATAMA', 'SMART_CANTEEN', $rule->department_code],
                $rule->naming_pattern
            ).'.zip',
            'checks' => $checks,
        ]);
    }
}
