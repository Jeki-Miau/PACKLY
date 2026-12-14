<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('project_artifacts', function (Blueprint $table) {
            $table->id();
            $table->foreignId('project_id')->constrained()->cascadeOnDelete();
            $table->string('type', 32)->index();
            $table->string('original_filename');
            $table->string('standardized_filename')->nullable();
            $table->string('storage_path');
            $table->string('processed_path')->nullable();
            $table->string('mime_type', 120)->nullable();
            $table->unsignedBigInteger('file_size_bytes')->default(0);
            $table->string('sha256_hash', 64)->nullable();
            $table->json('media_metadata')->nullable();
            $table->string('linter_status', 32)->default('pending')->index();
            $table->json('linter_notes')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('project_artifacts');
    }
};
