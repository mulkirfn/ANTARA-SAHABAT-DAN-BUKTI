<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('scenes', function (Blueprint $table) {
            $table->id();
            $table->foreignId('novel_id')->constrained('novels')->cascadeOnDelete();
            $table->unsignedInteger('chapter_number')->default(1);
            $table->string('scene_code')->unique();
            $table->string('title');
            $table->string('location')->nullable();
            $table->text('dialogue_excerpt');
            $table->text('story_summary');
            $table->string('animation_title');
            $table->unsignedInteger('animation_duration_seconds')->default(15);
            $table->string('evidence_image')->nullable();
            $table->unsignedInteger('sort_order')->default(1);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('scenes');
    }
};
