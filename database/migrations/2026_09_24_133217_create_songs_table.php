<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('songs', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->string('title')->index();
            $table->integer('view_count')->default(0);
            $table->integer('like_count')->default(0);
            $table->json('lyrics')->default('[]');
            $table->unsignedInteger('duration');
            $table->boolean('is_active')->default(true);
            $table->binary('audio');
            $table->string('audio_mime_type', 100);
            $table->binary('icon')->nullable();
            $table->string('icon_mime_type', 100)->nullable();
            $table->timestamps();
            $table->index(['is_active', 'view_count']);
            $table->index(['is_active', 'like_count']);
            $table->index(['is_active', 'created_at']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('songs');
    }
};
