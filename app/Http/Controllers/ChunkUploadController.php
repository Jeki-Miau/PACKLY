<?php

namespace App\Http\Controllers;

use App\Models\Project;
use App\Models\UploadChunk;
use App\Services\ChunkUploadService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ChunkUploadController extends Controller
{
    public function init(Request $request, Project $project, ChunkUploadService $service): JsonResponse
    {
        $this->authorizeOwner($project);

        $data = $request->validate([
            'artifact_type' => 'required|in:video_demo,source_archive,documentation,presentation,poster,other',
            'original_filename' => 'required|string|max:255',
            'mime_type' => 'nullable|string|max:120',
            'total_size' => 'required|integer|min:1|max:536870912', // max 512MB
            'chunk_size' => 'required|integer|min:65536|max:10485760',
            'total_chunks' => 'required|integer|min:1|max:500',
        ]);

        $upload = $service->initUpload(Auth::user(), $project, $data);

        return response()->json([
            'upload_uuid' => $upload->upload_uuid,
            'total_chunks' => $upload->total_chunks,
            'uploaded_chunks' => $upload->uploaded_chunks,
        ]);
    }

    public function status(string $uuid): JsonResponse
    {
        $upload = UploadChunk::where('upload_uuid', $uuid)->firstOrFail();
        abort_unless($upload->user_id === Auth::id() || Auth::user()->isExaminer(), 403);

        return response()->json([
            'upload_uuid' => $upload->upload_uuid,
            'status' => $upload->status,
            'total_chunks' => $upload->total_chunks,
            'uploaded_chunks' => $upload->uploaded_chunks,
        ]);
    }

    public function uploadChunk(Request $request, string $uuid, ChunkUploadService $service): JsonResponse
    {
        $upload = UploadChunk::where('upload_uuid', $uuid)->firstOrFail();
        abort_unless($upload->user_id === Auth::id() || Auth::user()->isExaminer(), 403);

        $data = $request->validate([
            'chunk_index' => 'required|integer|min:0',
            'chunk' => 'required|file',
        ]);

        $updated = $service->storeChunk($upload, (int) $data['chunk_index'], $request->file('chunk'));

        return response()->json([
            'upload_uuid' => $updated->upload_uuid,
            'uploaded_count' => count($updated->uploaded_chunks),
            'total_chunks' => $updated->total_chunks,
        ]);
    }

    public function complete(string $uuid, ChunkUploadService $service): JsonResponse
    {
        $upload = UploadChunk::where('upload_uuid', $uuid)->firstOrFail();
        abort_unless($upload->user_id === Auth::id() || Auth::user()->isExaminer(), 403);

        $artifact = $service->assemble($upload);

        return response()->json([
            'ok' => true,
            'artifact' => [
                'id' => $artifact->id,
                'standardized_filename' => $artifact->standardized_filename,
                'linter_status' => $artifact->linter_status,
                'linter_notes' => $artifact->linter_notes,
                'sha256_hash' => $artifact->sha256_hash,
            ],
        ]);
    }

    private function authorizeOwner(Project $project): void
    {
        if (Auth::user()->isStudent() && $project->user_id !== Auth::id()) {
            abort(403);
        }
    }
}
