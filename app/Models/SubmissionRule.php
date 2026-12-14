<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Str;

class SubmissionRule extends Model
{
    use HasFactory;

    protected $fillable = [
        'department_code',
        'department_name',
        'naming_pattern',
        'max_video_mb',
        'min_video_sec',
        'max_video_sec',
        'min_resolution_height',
        'require_audio_track',
        'require_readme',
        'required_artifacts',
        'description',
        'is_active',
    ];

    protected function casts(): array
    {
        return [
            'required_artifacts' => 'array',
            'require_audio_track' => 'boolean',
            'require_readme' => 'boolean',
            'is_active' => 'boolean',
        ];
    }

    public function projects(): HasMany
    {
        return $this->hasMany(Project::class, 'rule_id');
    }

    /**
     * Format standardized base name using the configured pattern, e.g. [{NISN}]_{NAME}_{PROJECT}.
     */
    public function formatBaseFilename(User $student, Project $project): string
    {
        $nisn = preg_replace('/[^A-Za-z0-9_-]/', '', $student->nisn ?: '0000000000');
        $name = Str::of($student->name)->ascii()->replaceMatches('/[^A-Za-z0-9]+/', '_')->trim('_')->upper();
        $proj = Str::of($project->title)->ascii()->replaceMatches('/[^A-Za-z0-9]+/', '_')->trim('_')->upper()->limit(36, '');

        $formatted = str_replace(
            ['{NISN}', '{NAME}', '{PROJECT}', '{DEPT}'],
            [$nisn, (string) $name, (string) $proj, $this->department_code],
            $this->naming_pattern
        );

        return trim((string) preg_replace('/_+/', '_', $formatted), '_');
    }

    public static function artifactTypeLabels(): array
    {
        return [
            'video_demo' => 'Video Demo Aplikasi (720p+ & Audio)',
            'source_archive' => 'Arsip Source Code / Config',
            'documentation' => 'Laporan / Manual Book (PDF)',
            'presentation' => 'Slide Presentasi Sidang',
            'poster' => 'Poster Karya / Infografis',
        ];
    }
}
