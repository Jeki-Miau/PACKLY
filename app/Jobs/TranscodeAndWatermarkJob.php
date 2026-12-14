<?php

namespace App\Jobs;

use App\Models\ProjectArtifact;
use App\Services\MediaInspectorService;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;

class TranscodeAndWatermarkJob implements ShouldQueue
{
    use Queueable;

    public function __construct(public int $artifactId) {}

    public function handle(MediaInspectorService $inspector): void
    {
        $artifact = ProjectArtifact::with('project.user')->find($this->artifactId);
        if (! $artifact || ! $artifact->project) {
            return;
        }

        $result = $inspector->transcodeAndWatermark($artifact, $artifact->project);
        $artifact->project->appendPipelineLog(
            'ffmpeg_watermark',
            $result['transcoded'] ? 'passed' : 'skipped',
            $result['message']
        );
    }
}
