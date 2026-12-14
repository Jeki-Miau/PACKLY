<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->string('role', 32)->default('student')->after('password');
            $table->string('nisn', 32)->nullable()->index()->after('role');
            $table->string('department_code', 16)->nullable()->index()->after('nisn');
            $table->string('google_id')->nullable()->unique()->after('department_code');
            $table->string('avatar_url')->nullable()->after('google_id');
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn(['role', 'nisn', 'department_code', 'google_id', 'avatar_url']);
        });
    }
};
