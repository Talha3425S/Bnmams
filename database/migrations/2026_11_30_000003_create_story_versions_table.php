<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('story_versions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('story_id')->constrained()->cascadeOnDelete();
            $table->foreignId('edited_by')->nullable()->constrained('users')->nullOnDelete();
            $table->unsignedInteger('version_number');
            $table->string('title');
            $table->longText('body');
            $table->string('change_note')->nullable();
            $table->timestamp('created_at')->useCurrent();

            $table->unique(['story_id', 'version_number']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('story_versions');
    }
};
