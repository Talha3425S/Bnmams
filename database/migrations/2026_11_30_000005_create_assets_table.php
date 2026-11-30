<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('assets', function (Blueprint $table) {
            $table->id();
            $table->foreignId('uploaded_by')->constrained('users')->restrictOnDelete();
            $table->foreignId('category_id')->nullable()->constrained()->nullOnDelete();

            $table->string('type', 20);              // video | audio | image | document
            $table->string('title');
            $table->text('description')->nullable();

            // File storage (kept on a private disk, never in /public)
            $table->string('disk', 30)->default('local');
            $table->string('path');
            $table->string('original_name');
            $table->string('mime_type', 100);
            $table->unsignedBigInteger('size_bytes');
            $table->char('checksum_sha256', 64)->index();

            // Media metadata
            $table->unsignedInteger('duration_seconds')->nullable();
            $table->string('thumbnail_path')->nullable();
            $table->date('recorded_on')->nullable();

            $table->boolean('is_archived')->default(false);

            $table->timestamps();
            $table->softDeletes();

            $table->index(['type', 'is_archived']);
            $table->index('recorded_on');
            $table->fullText(['title', 'description']);
        });

        Schema::create('asset_tag', function (Blueprint $table) {
            $table->foreignId('asset_id')->constrained()->cascadeOnDelete();
            $table->foreignId('tag_id')->constrained()->cascadeOnDelete();
            $table->primary(['asset_id', 'tag_id']);
        });

        Schema::create('asset_story', function (Blueprint $table) {
            $table->foreignId('asset_id')->constrained()->cascadeOnDelete();
            $table->foreignId('story_id')->constrained()->cascadeOnDelete();
            $table->primary(['asset_id', 'story_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('asset_story');
        Schema::dropIfExists('asset_tag');
        Schema::dropIfExists('assets');
    }
};
