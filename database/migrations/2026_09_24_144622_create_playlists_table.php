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
        Schema::create('playlists', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->string('name')->index();
            $table->boolean('is_public')->default(false);
            $table->boolean('is_active')->default(true);
            $table->binary('icon')->nullable();
            $table->string('icon_mime_type', 100)->nullable();
            $table->timestamps();
            $table->index(['is_active', 'is_public', 'created_at']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('playlists');
    }
};
