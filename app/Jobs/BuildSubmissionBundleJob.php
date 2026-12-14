<?php

namespace App\Jobs;

use App\Models\Project;
use App\Services\BundleBuilderService;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;

class BuildSubmissionBundleJob implements ShouldQueue
{
    use Queueable;

    public function __construct(public int $projectId) {}

    public function handle(BundleBuilderService $bundler): void
    {
        $project = Project::find($this->projectId);
        if (! $project) {
            return;
        }

        $bundler->build($project);
    }
}
