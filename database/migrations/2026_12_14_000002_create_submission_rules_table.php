<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('submission_rules', function (Blueprint $table) {
            $table->id();
            $table->string('department_code', 16)->unique();
            $table->string('department_name', 120);
            $table->string('naming_pattern')->default('[{NISN}]_{NAME}_{PROJECT}');
            $table->unsignedInteger('max_video_mb')->default(150);
            $table->unsignedInteger('min_video_sec')->default(60);
            $table->unsignedInteger('max_video_sec')->default(300);
            $table->unsignedInteger('min_resolution_height')->default(720);
            $table->boolean('require_audio_track')->default(true);
            $table->boolean('require_readme')->default(true);
            $table->json('required_artifacts');
            $table->text('description')->nullable();
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('submission_rules');
    }
};
