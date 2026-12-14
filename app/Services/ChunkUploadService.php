<?php

namespace App\Services;

use App\Jobs\InspectVideoArtifactJob;
use App\Models\Project;
use App\Models\ProjectArtifact;
use App\Models\UploadChunk;
use App\Models\User;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class ChunkUploadService
{
    public function initUpload(User $user, Project $project, array $data): UploadChunk
    {
        return UploadChunk::create([
            'upload_uuid' => (string) Str::uuid(),
            'user_id' => $user->id,
            'project_id' => $project->id,
            'artifact_type' => $data['artifact_type'],
            'original_filename' => basename($data['original_filename']),
            'mime_type' => $data['mime_type'] ?? 'application/octet-stream',
            'total_size' => (int) $data['total_size'],
            'chunk_size' => (int) $data['chunk_size'],
            'total_chunks' => (int) $data['total_chunks'],
            'uploaded_chunks' => [],
            'status' => 'uploading',
        ]);
    }

    public function storeChunk(UploadChunk $upload, int $chunkIndex, UploadedFile $file): UploadChunk
    {
        $chunkDir = "chunks/{$upload->upload_uuid}";
        Storage::disk('local')->makeDirectory($chunkDir);
        Storage::disk('local')->putFileAs($chunkDir, $file, "{$chunkIndex}.part");

        $chunks = $upload->uploaded_chunks ?? [];
        if (! in_array($chunkIndex, $chunks, true)) {
            $chunks[] = $chunkIndex;
            sort($chunks);
            $upload->uploaded_chunks = $chunks;
            $upload->save();
        }

        return $upload;
    }

    public function assemble(UploadChunk $upload): ProjectArtifact
    {
        $project = $upload->project()->with(['user', 'rule'])->firstOrFail();
        $ext = strtolower(pathinfo($upload->original_filename, PATHINFO_EXTENSION) ?: 'bin');

        $baseName = $project->rule->formatBaseFilename($project->user, $project);
        $typeSuffix = strtoupper($upload->artifact_type);
        $standardizedName = "{$baseName}_{$typeSuffix}.{$ext}";

        $relativePath = "artifacts/project_{$project->id}/{$upload->upload_uuid}.{$ext}";
        $absPath = Storage::disk('local')->path($relativePath);
        @mkdir(dirname($absPath), 0775, true);

        $out = fopen($absPath, 'wb');
        for ($i = 0; $i < $upload->total_chunks; $i++) {
            $partAbs = Storage::disk('local')->path("chunks/{$upload->upload_uuid}/{$i}.part");
            if (! file_exists($partAbs)) {
                fclose($out);
                throw new \RuntimeException("Chunk #{$i} belum lengkap; lanjutkan upload terlebih dahulu.");
            }
            $in = fopen($partAbs, 'rb');
            stream_copy_to_stream($in, $out);
            fclose($in);
        }
        fclose($out);

        // Clean up temporary chunk directory
        Storage::disk('local')->deleteDirectory("chunks/{$upload->upload_uuid}");
        $upload->update(['status' => 'assembled']);

        $hash = hash_file('sha256', $absPath);
        $size = filesize($absPath);

        $artifact = ProjectArtifact::create([
            'project_id' => $project->id,
            'type' => $upload->artifact_type,
            'original_filename' => $upload->original_filename,
            'standardized_filename' => $standardizedName,
            'storage_path' => $relativePath,
            'mime_type' => $upload->mime_type,
            'file_size_bytes' => $size,
            'sha256_hash' => $hash,
            'linter_status' => ProjectArtifact::STATUS_PROCESSING,
            'linter_notes' => ['Artefak dirakit dari chunk dan masuk antrean linter...'],
        ]);

        $project->appendPipelineLog('chunk_assembler', 'passed', "Artefak {$standardizedName} selesai dirakit ({$upload->total_chunks} chunk).");

        if (config('skl.async_queue')) {
            InspectVideoArtifactJob::dispatch($artifact->id);
        } else {
            InspectVideoArtifactJob::dispatchSync($artifact->id);
            $artifact->refresh();
        }

        return $artifact;
    }
}
