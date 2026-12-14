<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Str;

class Project extends Model
{
    use HasFactory;

    public const STATUS_DRAFT = 'draft';

    public const STATUS_QUEUED = 'queued';

    public const STATUS_VALIDATING = 'validating';

    public const STATUS_NEEDS_REVISION = 'needs_revision';

    public const STATUS_PASSED = 'passed';

    public const STATUS_BUNDLED = 'bundled';

    protected $fillable = [
        'user_id',
        'rule_id',
        'title',
        'slug',
        'description',
        'repo_url',
        'live_url',
        'status',
        'readiness_score',
        'live_url_status',
        'live_url_latency_ms',
        'live_url_checked_at',
        'github_meta',
        'pipeline_log',
        'bundle_path',
        'bundle_sha256',
        'bundled_at',
        'approved_by',
        'approved_at',
        'verification_token',
    ];

    protected function casts(): array
    {
        return [
            'github_meta' => 'array',
            'pipeline_log' => 'array',
            'live_url_checked_at' => 'datetime',
            'bundled_at' => 'datetime',
            'approved_at' => 'datetime',
        ];
    }

    protected static function booted(): void
    {
        static::creating(function (Project $project) {
            if (empty($project->slug)) {
                $project->slug = Str::slug($project->title).'-'.Str::lower(Str::random(6));
            }
            if (empty($project->verification_token)) {
                $project->verification_token = Str::upper(Str::random(12));
            }
        });
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function rule(): BelongsTo
    {
        return $this->belongsTo(SubmissionRule::class, 'rule_id');
    }

    public function approver(): BelongsTo
    {
        return $this->belongsTo(User::class, 'approved_by');
    }

    public function artifacts(): HasMany
    {
        return $this->hasMany(ProjectArtifact::class)->latest();
    }

    public function revisionTickets(): HasMany
    {
        return $this->hasMany(RevisionTicket::class)->latest();
    }

    public function uploadChunks(): HasMany
    {
        return $this->hasMany(UploadChunk::class);
    }

    public function appendPipelineLog(string $stage, string $status, string $message): void
    {
        $log = $this->pipeline_log ?? [];
        $log[] = [
            'stage' => $stage,
            'status' => $status,
            'message' => $message,
            'at' => now()->toIso8601String(),
        ];
        $this->pipeline_log = array_slice($log, -30);
        $this->save();
    }

    /**
     * Recompute project readiness_score (0-100) objectively from rule checks.
     */
    public function recalculateReadinessScore(): int
    {
        $this->loadMissing(['rule', 'artifacts', 'revisionTickets']);
        $rule = $this->rule;
        $score = 0;

        // 1. Live URL health (20 pts)
        if ($this->live_url_status === 200) {
            $score += 20;
        } elseif ($this->live_url) {
            $score += 5;
        }

        // 2. GitHub public + README check (25 pts)
        $gh = $this->github_meta ?? [];
        if (! empty($gh['is_public'])) {
            $score += 12;
        }
        if (! $rule->require_readme || ! empty($gh['has_readme'])) {
            $score += 13;
        }

        // 3. Required artifacts uploaded & passed linter (40 pts)
        $requiredTypes = $rule->required_artifacts ?? [];
        $totalReq = max(count($requiredTypes), 1);
        $passedCount = 0;
        $uploadedCount = 0;
        foreach ($requiredTypes as $type) {
            $matching = $this->artifacts->where('type', $type);
            if ($matching->isNotEmpty()) {
                $uploadedCount++;
                if ($matching->where('linter_status', 'passed')->isNotEmpty()) {
                    $passedCount++;
                }
            }
        }
        $score += (int) round(($uploadedCount / $totalReq) * 15);
        $score += (int) round(($passedCount / $totalReq) * 25);

        // 4. Revision tickets resolved + ZIP bundle ready (15 pts)
        $openTickets = $this->revisionTickets->where('is_resolved', false)->count();
        if ($openTickets === 0) {
            $score += 10;
        }
        if ($this->bundle_path && $this->bundle_sha256) {
            $score += 5;
        }

        $score = min(100, max(0, $score));
        $this->readiness_score = $score;

        if ($this->approved_at && $openTickets === 0) {
            $this->status = self::STATUS_PASSED;
        } elseif ($openTickets > 0) {
            $this->status = self::STATUS_NEEDS_REVISION;
        } elseif ($this->bundle_path) {
            $this->status = self::STATUS_BUNDLED;
        }

        $this->save();

        return $score;
    }
}
