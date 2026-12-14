<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('revision_tickets', function (Blueprint $table) {
            $table->id();
            $table->foreignId('project_id')->constrained()->cascadeOnDelete();
            $table->foreignId('examiner_id')->nullable()->constrained('users')->nullOnDelete();
            $table->string('examiner_name');
            $table->text('issue_description');
            $table->string('before_image_path')->nullable();
            $table->string('after_image_path')->nullable();
            $table->string('github_commit_sha', 64)->nullable();
            $table->longText('code_diff_snippet')->nullable();
            $table->text('resolution_notes')->nullable();
            $table->boolean('is_resolved')->default(false)->index();
            $table->timestamp('resolved_at')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('revision_tickets');
    }
};
