<?php

namespace App\Services;

use App\Models\Project;
use Illuminate\Support\Facades\Storage;
use ZipArchive;

class BundleBuilderService
{
    public function __construct(private RevisionReportService $revisionReportService) {}

    public function build(Project $project): array
    {
        $project->load(['user', 'rule', 'artifacts', 'revisionTickets']);
        $baseName = $project->rule->formatBaseFilename($project->user, $project);
        $zipFilename = "{$baseName}.zip";
        $relativeZipPath = "bundles/project_{$project->id}/{$zipFilename}";
        $absZipPath = Storage::disk('local')->path($relativeZipPath);
        @mkdir(dirname($absZipPath), 0775, true);

        $zip = new ZipArchive;
        if ($zip->open($absZipPath, ZipArchive::CREATE | ZipArchive::OVERWRITE) !== true) {
            throw new \RuntimeException('Gagal membuat arsip ZIP SKL.');
        }

        $manifestArtifacts = [];

        foreach ($project->artifacts as $artifact) {
            $sourceRel = $artifact->processed_path ?: $artifact->storage_path;
            $sourceAbs = Storage::disk('local')->path($sourceRel);
            $targetName = $artifact->standardized_filename ?: $artifact->original_filename;

            if (file_exists($sourceAbs)) {
                $zip->addFile($sourceAbs, "artifacts/{$targetName}");
                $sha = hash_file('sha256', $sourceAbs);
                $bytes = filesize($sourceAbs);
            } else {
                // Seeded demo metadata record without physical binary
                $note = "SKL-Validator Manifest Stub\nOriginal: {$artifact->original_filename}\nStandardized: {$targetName}\nRecorded SHA-256: {$artifact->sha256_hash}\n";
                $zip->addFromString("artifacts/{$targetName}.meta.txt", $note);
                $sha = $artifact->sha256_hash ?: hash('sha256', $note);
                $bytes = strlen($note);
            }

            $manifestArtifacts[] = [
                'type' => $artifact->type,
                'original_filename' => $artifact->original_filename,
                'standardized_filename' => $targetName,
                'sha256' => $sha,
                'size_bytes' => $bytes,
                'linter_status' => $artifact->linter_status,
                'media_metadata' => $artifact->media_metadata,
            ];
        }

        // Attach automated Revision Report PDF into the bundle
        $pdfBytes = $this->revisionReportService->generatePdf($project);
        $pdfFilename = "{$baseName}_LAPORAN_REVISI.pdf";
        $zip->addFromString("reports/{$pdfFilename}", $pdfBytes);

        // Build SHA-256 manifest.json for accreditation integrity
        $manifest = [
            'schema' => 'skl-validator/manifest/v1',
            'generated_at' => now()->toIso8601String(),
            'student' => [
                'name' => $project->user->name,
                'nisn' => $project->user->nisn,
                'department_code' => $project->rule->department_code,
            ],
            'project' => [
                'title' => $project->title,
                'repo_url' => $project->repo_url,
                'live_url' => $project->live_url,
                'live_url_status' => $project->live_url_status,
                'readiness_score' => $project->readiness_score,
                'verification_token' => $project->verification_token,
            ],
            'artifacts' => $manifestArtifacts,
            'revision_report_pdf' => [
                'filename' => "reports/{$pdfFilename}",
                'sha256' => hash('sha256', $pdfBytes),
            ],
        ];

        $zip->addFromString('manifest.json', json_encode($manifest, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES));
        $zip->close();

        $zipHash = hash_file('sha256', $absZipPath);
        $project->update([
            'bundle_path' => $relativeZipPath,
            'bundle_sha256' => $zipHash,
            'bundled_at' => now(),
        ]);

        $project->recalculateReadinessScore();
        $project->appendPipelineLog('zip_bundler', 'passed', "Bundle {$zipFilename} & manifest.json berhasil dibuat (SHA-256: ".substr($zipHash, 0, 12).'...).');

        return [
            'zip_filename' => $zipFilename,
            'path' => $relativeZipPath,
            'sha256' => $zipHash,
        ];
    }
}
