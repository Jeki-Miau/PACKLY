<?php

namespace Database\Seeders;

use App\Models\Project;
use App\Models\ProjectArtifact;
use App\Models\RevisionTicket;
use App\Models\SubmissionRule;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Dynamic Rule Engine presets per IT Department
        $rplRule = SubmissionRule::updateOrCreate(
            ['department_code' => 'RPL'],
            [
                'department_name' => 'Rekayasa Perangkat Lunak',
                'naming_pattern' => '[{NISN}]_{NAME}_{PROJECT}',
                'max_video_mb' => 150,
                'min_video_sec' => 60,
                'max_video_sec' => 300,
                'min_resolution_height' => 720,
                'require_audio_track' => true,
                'require_readme' => true,
                'required_artifacts' => ['video_demo', 'documentation', 'source_archive'],
                'description' => 'Wajib aplikasi web/mobile ter-deploy (HTTP 200), repositori GitHub publik dengan README, video demo 720p+ bersuara, dan manual book PDF.',
                'is_active' => true,
            ]
        );

        $tkjRule = SubmissionRule::updateOrCreate(
            ['department_code' => 'TKJ'],
            [
                'department_name' => 'Teknik Komputer & Jaringan',
                'naming_pattern' => '[{NISN}]_{NAME}_{DEPT}_{PROJECT}',
                'max_video_mb' => 200,
                'min_video_sec' => 90,
                'max_video_sec' => 420,
                'min_resolution_height' => 720,
                'require_audio_track' => true,
                'require_readme' => true,
                'required_artifacts' => ['video_demo', 'documentation', 'source_archive'],
                'description' => 'Wajib topologi jaringan, arsip konfigurasi Mikrotik/Ansible/Docker, video demonstrasi failover dengan narasi audio, dan dokumentasi topologi.',
                'is_active' => true,
            ]
        );

        $dkvRule = SubmissionRule::updateOrCreate(
            ['department_code' => 'DKV'],
            [
                'department_name' => 'Desain Komunikasi Visual',
                'naming_pattern' => '[{NISN}]_{NAME}_{PROJECT}',
                'max_video_mb' => 250,
                'min_video_sec' => 45,
                'max_video_sec' => 240,
                'min_resolution_height' => 720,
                'require_audio_track' => true,
                'require_readme' => false,
                'required_artifacts' => ['video_demo', 'poster', 'presentation'],
                'description' => 'Wajib video showcase/motion reel minimal 720p dengan audio, poster cetak resolusi tinggi, dan deck presentasi brand guideline.',
                'is_active' => true,
            ]
        );

        // 2. Demo Users (Student, Examiner, Kaprog)
        $studentRpl = User::updateOrCreate(
            ['email' => 'rafi.rpl@smk-it.sch.id'],
            [
                'name' => 'Rafi Pratama',
                'password' => Hash::make('password'),
                'role' => User::ROLE_STUDENT,
                'nisn' => '0074819201',
                'department_code' => 'RPL',
            ]
        );

        $studentTkj = User::updateOrCreate(
            ['email' => 'nadia.tkj@smk-it.sch.id'],
            [
                'name' => 'Nadia Kusuma',
                'password' => Hash::make('password'),
                'role' => User::ROLE_STUDENT,
                'nisn' => '0074819288',
                'department_code' => 'TKJ',
            ]
        );

        $examiner = User::updateOrCreate(
            ['email' => 'penguji@smk-it.sch.id'],
            [
                'name' => 'Budi Santoso, S.Kom',
                'password' => Hash::make('password'),
                'role' => User::ROLE_EXAMINER,
                'nisn' => null,
                'department_code' => 'RPL',
            ]
        );

        $kaprog = User::updateOrCreate(
            ['email' => 'kaprog@smk-it.sch.id'],
            [
                'name' => 'Dian Purnama, M.T.',
                'password' => Hash::make('password'),
                'role' => User::ROLE_KAPROG,
                'nisn' => null,
                'department_code' => 'RPL',
            ]
        );

        // 3. Demo Projects
        $project1 = Project::updateOrCreate(
            ['slug' => 'smart-canteen-pos-rafi'],
            [
                'user_id' => $studentRpl->id,
                'rule_id' => $rplRule->id,
                'title' => 'Smart Canteen Cashless POS',
                'description' => 'Aplikasi kasir kantin berbasis QRIS dan manajemen stok real-time untuk lingkungan sekolah.',
                'repo_url' => 'https://github.com/laravel/laravel',
                'live_url' => 'https://example.com',
                'status' => Project::STATUS_PASSED,
                'readiness_score' => 95,
                'live_url_status' => 200,
                'live_url_latency_ms' => 142,
                'live_url_checked_at' => now()->subHours(2),
                'github_meta' => [
                    'is_public' => true,
                    'has_readme' => true,
                    'default_branch' => 'main',
                    'last_commit_sha' => '8f3a91c4e2d10b4c',
                    'stars' => 12,
                    'checked_at' => now()->subHours(2)->toIso8601String(),
                ],
                'pipeline_log' => [
                    ['stage' => 'health_check', 'status' => 'passed', 'message' => 'Live URL HTTP 200 OK (142ms) & GitHub README verified.', 'at' => now()->subHours(2)->toIso8601String()],
                    ['stage' => 'ffprobe', 'status' => 'passed', 'message' => '1280x720 H.264, 148s, audio stream AAC terdeteksi.', 'at' => now()->subHours(1)->toIso8601String()],
                    ['stage' => 'bundler', 'status' => 'passed', 'message' => 'ZIP Bundle & SHA-256 manifest berhasil dibuat.', 'at' => now()->subMinutes(40)->toIso8601String()],
                ],
                'approved_by' => $examiner->id,
                'approved_at' => now()->subMinutes(25),
                'verification_token' => 'SKL-RPL-95OK',
            ]
        );

        ProjectArtifact::updateOrCreate(
            ['project_id' => $project1->id, 'type' => 'video_demo'],
            [
                'original_filename' => 'demo_rekaman_final_fix_beneran.mp4',
                'standardized_filename' => '[0074819201]_RAFI_PRATAMA_SMART_CANTEEN_CASHLESS_POS_VIDEO_DEMO.mp4',
                'storage_path' => 'artifacts/demo_sample.mp4',
                'mime_type' => 'video/mp4',
                'file_size_bytes' => 24851200,
                'sha256_hash' => hash('sha256', 'demo-video-rpl-1'),
                'media_metadata' => [
                    'duration_sec' => 148,
                    'width' => 1280,
                    'height' => 720,
                    'has_audio' => true,
                    'video_codec' => 'h264',
                    'audio_codec' => 'aac',
                ],
                'linter_status' => ProjectArtifact::STATUS_PASSED,
                'linter_notes' => ['Video 720p terpenuhi', 'Audio stream AAC aktif', 'Durasi 148 detik (rentang 60-300 detik)'],
            ]
        );

        ProjectArtifact::updateOrCreate(
            ['project_id' => $project1->id, 'type' => 'documentation'],
            [
                'original_filename' => 'manual_book_skl.pdf',
                'standardized_filename' => '[0074819201]_RAFI_PRATAMA_SMART_CANTEEN_CASHLESS_POS_DOCUMENTATION.pdf',
                'storage_path' => 'artifacts/manual_sample.pdf',
                'mime_type' => 'application/pdf',
                'file_size_bytes' => 2450120,
                'sha256_hash' => hash('sha256', 'demo-doc-rpl-1'),
                'linter_status' => ProjectArtifact::STATUS_PASSED,
                'linter_notes' => ['Dokumen PDF valid & telah distandarisasi'],
            ]
        );

        ProjectArtifact::updateOrCreate(
            ['project_id' => $project1->id, 'type' => 'source_archive'],
            [
                'original_filename' => 'src_canteen.zip',
                'standardized_filename' => '[0074819201]_RAFI_PRATAMA_SMART_CANTEEN_CASHLESS_POS_SOURCE_ARCHIVE.zip',
                'storage_path' => 'artifacts/src_sample.zip',
                'mime_type' => 'application/zip',
                'file_size_bytes' => 8340000,
                'sha256_hash' => hash('sha256', 'demo-src-rpl-1'),
                'linter_status' => ProjectArtifact::STATUS_PASSED,
                'linter_notes' => ['Arsip source code valid'],
            ]
        );

        RevisionTicket::updateOrCreate(
            ['project_id' => $project1->id, 'github_commit_sha' => '8f3a91c4e2d10b4c'],
            [
                'examiner_id' => $examiner->id,
                'examiner_name' => 'Budi Santoso, S.Kom',
                'issue_description' => 'Tambahkan validasi race condition saldo QRIS saat transaksi bersamaan di kasir.',
                'code_diff_snippet' => "@@ -42,6 +42,10 @@ public function checkout(Request \$request)\n+ DB::transaction(function () use (\$wallet, \$total) {\n+     \$locked = Wallet::where('id', \$wallet->id)->lockForUpdate()->first();\n+     abort_if(\$locked->balance < \$total, 422, 'Saldo tidak cukup');\n+     \$locked->decrement('balance', \$total);\n+ });",
                'resolution_notes' => 'Sudah ditambahkan pessimistic row locking (`lockForUpdate()`) di transaksi checkout.',
                'is_resolved' => true,
                'resolved_at' => now()->subMinutes(50),
            ]
        );

        $project2 = Project::updateOrCreate(
            ['slug' => 'auto-failover-mikrotik-nadia'],
            [
                'user_id' => $studentTkj->id,
                'rule_id' => $tkjRule->id,
                'title' => 'Dual-ISP Auto Failover & Monitoring',
                'description' => 'Konfigurasi Mikrotik BGP/Recursive Routing otomatis dengan dashboard Prometheus + Grafana.',
                'repo_url' => 'https://github.com/laravel/docs',
                'live_url' => null,
                'status' => Project::STATUS_NEEDS_REVISION,
                'readiness_score' => 58,
                'github_meta' => [
                    'is_public' => true,
                    'has_readme' => true,
                    'default_branch' => 'main',
                    'checked_at' => now()->subHours(3)->toIso8601String(),
                ],
                'pipeline_log' => [
                    ['stage' => 'ffprobe', 'status' => 'failed', 'message' => 'Trek audio tidak terdeteksi pada video demo awal. Mohon unggah ulang dengan narasi.', 'at' => now()->subHours(1)->toIso8601String()],
                ],
                'verification_token' => 'SKL-TKJ-58RV',
            ]
        );

        ProjectArtifact::updateOrCreate(
            ['project_id' => $project2->id, 'type' => 'video_demo'],
            [
                'original_filename' => 'screen_record_no_mic.mp4',
                'standardized_filename' => '[0074819288]_NADIA_KUSUMA_TKJ_DUAL_ISP_AUTO_FAILOVER_VIDEO_DEMO.mp4',
                'storage_path' => 'artifacts/demo_tkj.mp4',
                'mime_type' => 'video/mp4',
                'file_size_bytes' => 19200000,
                'sha256_hash' => hash('sha256', 'demo-video-tkj-1'),
                'media_metadata' => [
                    'duration_sec' => 112,
                    'width' => 1280,
                    'height' => 720,
                    'has_audio' => false,
                    'video_codec' => 'h264',
                ],
                'linter_status' => ProjectArtifact::STATUS_FAILED,
                'linter_notes' => ['GAGAL: Tidak ada trek audio (video bisu). Rubrik TKJ mewajibkan narasi pengujian failover.'],
            ]
        );

        RevisionTicket::updateOrCreate(
            ['project_id' => $project2->id, 'examiner_name' => 'Budi Santoso, S.Kom'],
            [
                'examiner_id' => $examiner->id,
                'issue_description' => 'Video demonstrasi belum memiliki suara penjelasan saat memutus jalur ISP utama.',
                'is_resolved' => false,
            ]
        );
    }
}
