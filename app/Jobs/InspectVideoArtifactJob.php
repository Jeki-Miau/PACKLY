<?php

namespace App\Jobs;

use App\Models\ProjectArtifact;
use App\Services\MediaInspectorService;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;

class InspectVideoArtifactJob implements ShouldQueue
{
    use Queueable;

    public function __construct(public int $artifactId) {}

    public function handle(MediaInspectorService $inspector): void
    {
        $artifact = ProjectArtifact::with('project.rule')->find($this->artifactId);
        if (! $artifact || ! $artifact->project) {
            return;
        }

        $project = $artifact->project;
        $result = $inspector->inspect($artifact, $project->rule);

        $artifact->update([
            'linter_status' => $result['status'],
            'media_metadata' => $result['metadata'],
            'linter_notes' => $result['notes'],
        ]);

        $project->appendPipelineLog(
            'media_linter',
            $result['status'],
            ($artifact->standardized_filename ?: $artifact->original_filename).': '.implode(' ', $result['notes'])
        );

        $project->recalculateReadinessScore();

        if ($artifact->type === 'video_demo' && $result['status'] === ProjectArtifact::STATUS_PASSED) {
            TranscodeAndWatermarkJob::dispatch($artifact->id);
        }
    }
}
