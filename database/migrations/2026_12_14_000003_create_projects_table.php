<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('projects', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->foreignId('rule_id')->constrained('submission_rules')->restrictOnDelete();
            $table->string('title');
            $table->string('slug')->unique();
            $table->text('description')->nullable();
            $table->string('repo_url')->nullable();
            $table->string('live_url')->nullable();
            $table->string('status', 32)->default('draft')->index();
            $table->unsignedTinyInteger('readiness_score')->default(0);
            $table->unsignedSmallInteger('live_url_status')->nullable();
            $table->unsignedInteger('live_url_latency_ms')->nullable();
            $table->timestamp('live_url_checked_at')->nullable();
            $table->json('github_meta')->nullable();
            $table->json('pipeline_log')->nullable();
            $table->string('bundle_path')->nullable();
            $table->string('bundle_sha256', 64)->nullable();
            $table->timestamp('bundled_at')->nullable();
            $table->foreignId('approved_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamp('approved_at')->nullable();
            $table->string('verification_token', 64)->nullable()->unique();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('projects');
    }
};
