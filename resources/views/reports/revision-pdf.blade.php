<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <title>Laporan Revisi SKL — {{ $project->title }}</title>
    <style>
        body { font-family: DejaVu Sans, sans-serif; font-size: 11px; color: #0f172a; line-height: 1.5; }
        .header { background: #07133B; color: #ffffff; padding: 18px 22px; border-radius: 10px; margin-bottom: 18px; }
        .badge { display: inline-block; background: #CCFF00; color: #09090B; font-weight: bold; font-size: 10px; padding: 3px 9px; border-radius: 99px; }
        h1 { margin: 8px 0 4px; font-size: 18px; }
        .meta-table { width: 100%; border-collapse: collapse; margin-bottom: 18px; }
        .meta-table td { padding: 6px 8px; border: 1px solid #cbd5e1; }
        .ticket { border: 1px solid #cbd5e1; border-radius: 8px; padding: 12px; margin-bottom: 14px; page-break-inside: avoid; }
        .diff { background: #0f172a; color: #e2e8f0; font-family: DejaVu Sans Mono, monospace; font-size: 9px; padding: 10px; border-radius: 6px; white-space: pre-wrap; margin-top: 8px; }
        .img-row { width: 100%; margin-top: 8px; }
        .img-row td { width: 50%; vertical-align: top; padding-right: 8px; }
        .shot { max-width: 100%; max-height: 160px; border: 1px solid #cbd5e1; }
    </style>
</head>
<body>
    <div class="header">
        <span class="badge">SKL-VALIDATOR · LAPORAN REVISI RESMI</span>
        <h1>{{ $project->title }}</h1>
        <div>{{ $project->user->name }} (NISN {{ $project->user->nisn ?: '-' }}) · Jurusan {{ $project->rule->department_code }}</div>
    </div>

    <table class="meta-table">
        <tr>
            <td><strong>Token Verifikasi</strong></td>
            <td>{{ $project->verification_token }}</td>
            <td><strong>Skor Kesiapan</strong></td>
            <td>{{ $project->readiness_score }} / 100</td>
        </tr>
        <tr>
            <td><strong>Repositori GitHub</strong></td>
            <td>{{ $project->repo_url ?: '-' }}</td>
            <td><strong>Live Demo URL</strong></td>
            <td>{{ $project->live_url ?: '-' }} (HTTP {{ $project->live_url_status ?: '-' }})</td>
        </tr>
    </table>

    @forelse($project->revisionTickets as $idx => $ticket)
        <div class="ticket">
            <strong>Revisi #{{ $idx + 1 }} [{{ $ticket->is_resolved ? 'SELESAI' : 'TERBUKA' }}]</strong> — Penguji: {{ $ticket->examiner_name }}
            <p><strong>Temuan:</strong> {{ $ticket->issue_description }}</p>
            @if($ticket->resolution_notes)
                <p><strong>Tindak Lanjut:</strong> {{ $ticket->resolution_notes }}</p>
            @endif
            @if($ticket->github_commit_sha)
                <p><strong>Commit SHA:</strong> <code>{{ $ticket->github_commit_sha }}</code></p>
            @endif

            @if($ticket->before_image_path || $ticket->after_image_path)
                <table class="img-row">
                    <tr>
                        <td>
                            @if($ticket->before_image_path && \Illuminate\Support\Facades\Storage::disk('local')->exists($ticket->before_image_path))
                                <div><strong>Before:</strong></div>
                                <img class="shot" src="{{ \Illuminate\Support\Facades\Storage::disk('local')->path($ticket->before_image_path) }}" alt="Before">
                            @endif
                        </td>
                        <td>
                            @if($ticket->after_image_path && \Illuminate\Support\Facades\Storage::disk('local')->exists($ticket->after_image_path))
                                <div><strong>After:</strong></div>
                                <img class="shot" src="{{ \Illuminate\Support\Facades\Storage::disk('local')->path($ticket->after_image_path) }}" alt="After">
                            @endif
                        </td>
                    </tr>
                </table>
            @endif

            @if($ticket->code_diff_snippet)
                <div class="diff">{{ $ticket->code_diff_snippet }}</div>
            @endif
        </div>
    @empty
        <p>Belum ada catatan tiket revisi untuk proyek ini.</p>
    @endforelse
</body>
</html>
