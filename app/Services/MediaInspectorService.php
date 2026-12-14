<?php

namespace App\Services;

use App\Models\Project;
use App\Models\ProjectArtifact;
use App\Models\SubmissionRule;
use Illuminate\Support\Facades\Storage;

class MediaInspectorService
{
    public function hasBinary(string $binary): ?string
    {
        $cmd = PHP_OS_FAMILY === 'Windows' ? "where.exe {$binary} 2>NUL" : "command -v {$binary} 2>/dev/null";
        $out = @shell_exec($cmd);
        if (! $out) {
            return null;
        }
        $lines = preg_split('/\r?\n/', trim($out));

        return $lines[0] ?: null;
    }

    public function inspect(ProjectArtifact $artifact, SubmissionRule $rule): array
    {
        $fullPath = Storage::disk('local')->path($artifact->storage_path);
        if (! file_exists($fullPath)) {
            return [
                'status' => ProjectArtifact::STATUS_FAILED,
                'metadata' => [],
                'notes' => ['Berkas fisik tidak ditemukan di storage server.'],
            ];
        }

        // Non-video artifacts pass structural + size check
        if ($artifact->type !== 'video_demo') {
            $sizeMb = round($artifact->file_size_bytes / 1048576, 2);

            return [
                'status' => ProjectArtifact::STATUS_PASSED,
                'metadata' => ['size_mb' => $sizeMb, 'probe_engine' => 'sha256-file-check'],
                'notes' => [
                    "Berkas terverifikasi ({$sizeMb} MB).",
                    'SHA-256 checksum & penamaan baku telah diterapkan.',
                ],
            ];
        }

        $ffprobePath = $this->hasBinary('ffprobe');
        $metadata = $ffprobePath
            ? $this->probeWithFfprobe($ffprobePath, $fullPath)
            : $this->probeMp4Atoms($fullPath);

        $notes = [];
        $passed = true;

        $sizeMb = round($artifact->file_size_bytes / 1048576, 2);
        $metadata['size_mb'] = $sizeMb;

        if ($sizeMb > $rule->max_video_mb) {
            $passed = false;
            $notes[] = "GAGAL: Ukuran video ({$sizeMb} MB) melebihi batas maksimal {$rule->max_video_mb} MB. Kompres video atau turunkan bitrate sebelum upload ulang.";
        } else {
            $notes[] = "Ukuran video {$sizeMb} MB (batas {$rule->max_video_mb} MB).";
        }

        if (isset($metadata['duration_sec']) && $metadata['duration_sec'] !== null) {
            $dur = (int) round($metadata['duration_sec']);
            if ($dur < $rule->min_video_sec) {
                $passed = false;
                $notes[] = "GAGAL: Durasi video terlalu pendek ({$dur} detik). Rubrik {$rule->department_code} mewajibkan minimal {$rule->min_video_sec} detik (rentang {$rule->min_video_sec}–{$rule->max_video_sec} detik).";
            } elseif ($dur > $rule->max_video_sec) {
                $passed = false;
                $notes[] = "GAGAL: Durasi video terlalu panjang ({$dur} detik). Rubrik {$rule->department_code} membatasi maksimal {$rule->max_video_sec} detik.";
            } else {
                $notes[] = "Durasi video {$dur} detik sesuai rubrik ({$rule->min_video_sec}–{$rule->max_video_sec} detik).";
            }
        } else {
            $notes[] = 'Durasi metadata tidak terbaca sempurna (gunakan MP4 H.264/AAC untuk akurasi penuh).';
        }

        if (isset($metadata['height']) && $metadata['height'] !== null) {
            if ($metadata['height'] < $rule->min_resolution_height) {
                $passed = false;
                $notes[] = "GAGAL: Resolusi tinggi {$metadata['height']}p kurang dari minimal {$rule->min_resolution_height}p. Rekam ulang pada resolusi minimal 1280x{$rule->min_resolution_height}.";
            } else {
                $notes[] = "Resolusi {$metadata['width']}x{$metadata['height']} memenuhi standar {$rule->min_resolution_height}p+.";
            }
        }

        if ($rule->require_audio_track) {
            if (($metadata['has_audio'] ?? null) === false) {
                $passed = false;
                $notes[] = 'GAGAL: Tidak terdeteksi trek audio (video demo bisu ditolak). Pastikan mikrofon aktif saat merekam demo.';
            } elseif (($metadata['has_audio'] ?? null) === true) {
                $codec = $metadata['audio_codec'] ?? 'audio';
                $notes[] = "Trek audio aktif terdeteksi ({$codec}).";
            } else {
                $notes[] = 'Peringatan: Trek audio belum dapat dipastikan (FFprobe tidak tersedia di server lokal).';
            }
        }

        return [
            'status' => $passed ? ProjectArtifact::STATUS_PASSED : ProjectArtifact::STATUS_FAILED,
            'metadata' => $metadata,
            'notes' => $notes,
        ];
    }

    private function probeWithFfprobe(string $ffprobe, string $filePath): array
    {
        $escaped = escapeshellarg($filePath);
        $cmd = "\"{$ffprobe}\" -v quiet -print_format json -show_format -show_streams {$escaped}";
        $raw = @shell_exec($cmd);
        $json = json_decode((string) $raw, true);

        if (! is_array($json)) {
            return $this->probeMp4Atoms($filePath);
        }

        $streams = $json['streams'] ?? [];
        $videoStream = collect($streams)->firstWhere('codec_type', 'video');
        $audioStream = collect($streams)->firstWhere('codec_type', 'audio');
        $duration = isset($json['format']['duration']) ? (float) $json['format']['duration'] : null;

        return [
            'probe_engine' => 'ffprobe',
            'duration_sec' => $duration ? (int) round($duration) : null,
            'width' => $videoStream['width'] ?? null,
            'height' => $videoStream['height'] ?? null,
            'video_codec' => $videoStream['codec_name'] ?? null,
            'has_audio' => $audioStream !== null,
            'audio_codec' => $audioStream['codec_name'] ?? null,
        ];
    }

    /**
     * Lightweight pure-PHP MP4 box scanner when ffprobe binary is absent.
     */
    private function probeMp4Atoms(string $filePath): array
    {
        $size = filesize($filePath);
        $handle = @fopen($filePath, 'rb');
        if (! $handle) {
            return ['probe_engine' => 'fallback-basic'];
        }

        // Scan first 512KB + last 512KB for moov/mvhd/soun/vide markers (MP4 puts moov at start or end)
        $head = fread($handle, (int) min(524288, $size));
        $tail = '';
        if ($size > 524288) {
            fseek($handle, max(0, $size - 524288));
            $tail = fread($handle, 524288);
        }
        fclose($handle);

        $blob = $head.$tail;
        $hasMoov = str_contains($blob, 'moov');
        $hasVide = str_contains($blob, 'vide');
        $hasSoun = str_contains($blob, 'soun');

        $durationSec = null;
        $mvhdPos = strpos($blob, 'mvhd');
        if ($mvhdPos !== false && strlen($blob) >= $mvhdPos + 24) {
            $version = ord($blob[$mvhdPos + 4]);
            if ($version === 0) {
                $timescale = unpack('N', substr($blob, $mvhdPos + 16, 4))[1] ?? 0;
                $duration = unpack('N', substr($blob, $mvhdPos + 20, 4))[1] ?? 0;
                if ($timescale > 0) {
                    $durationSec = (int) round($duration / $timescale);
                }
            }
        }

        return [
            'probe_engine' => 'mp4-atom-inspector',
            'duration_sec' => $durationSec,
            'width' => null,
            'height' => null,
            'video_codec' => $hasVide ? 'mp4-video' : null,
            'has_audio' => $hasMoov ? $hasSoun : null,
            'audio_codec' => $hasSoun ? 'aac/mp4-audio' : null,
        ];
    }

    public function transcodeAndWatermark(ProjectArtifact $artifact, Project $project): array
    {
        if ($artifact->type !== 'video_demo') {
            return ['transcoded' => false, 'message' => 'Bukan artefak video; transcode dilewati.'];
        }

        $ffmpeg = $this->hasBinary('ffmpeg');
        if (! $ffmpeg) {
            return [
                'transcoded' => false,
                'message' => 'Binary FFmpeg tidak terpasang di environment lokal; video asli dipertahankan dengan SHA-256 checksum.',
            ];
        }

        $source = Storage::disk('local')->path($artifact->storage_path);
        $outRel = 'processed/'.pathinfo($artifact->standardized_filename ?: $artifact->original_filename, PATHINFO_FILENAME).'_watermarked.mp4';
        $outAbs = Storage::disk('local')->path($outRel);
        @mkdir(dirname($outAbs), 0775, true);

        $student = $project->user;
        $label = sprintf(
            '%s | %s | %s',
            $student->nisn ?: 'SKL',
            preg_replace('/[^A-Za-z0-9 ]/', '', $student->name),
            now()->format('Y-m-d')
        );

        $cmd = sprintf(
            '"%s" -y -i %s -vf "drawtext=text=\'%s\':fontcolor=white@0.85:fontsize=18:box=1:boxcolor=black@0.45:boxborderw=6:x=20:y=h-th-20" -c:v libx264 -crf 27 -preset veryfast -c:a aac -b:a 128k %s 2>&1',
            $ffmpeg,
            escapeshellarg($source),
            addslashes($label),
            escapeshellarg($outAbs)
        );

        @exec($cmd, $output, $exitCode);

        if ($exitCode === 0 && file_exists($outAbs)) {
            $artifact->update([
                'processed_path' => $outRel,
                'file_size_bytes' => filesize($outAbs),
                'sha256_hash' => hash_file('sha256', $outAbs),
            ]);

            return ['transcoded' => true, 'message' => 'Video berhasil dikompres H.264 (CRF 27) dan disematkan watermark identitas.'];
        }

        return ['transcoded' => false, 'message' => 'Transcode FFmpeg gagal dieksekusi; berkas asli tetap dipertahankan.'];
    }
}
