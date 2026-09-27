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
            $table->text('lyrics')->nullable();
            $table->unsignedInteger('duration');
            $table->boolean('isActive')->default(true);
            $table->binary('audio');
            $table->binary('icon')->nullable();
            $table->timestamps();
            $table->index(['isActive', 'view_count']);
            $table->index(['isActive', 'like_count']);
            $table->index(['isActive', 'created_at']);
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
