<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('novels', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->string('subtitle')->nullable();
            $table->string('genre')->default('Misteri & Persahabatan AR');
            $table->text('synopsis');
            $table->longText('prologue');
            $table->string('ar_app_name')->default('ASB AR Reader');
            $table->string('ar_app_version')->default('v1.0.0');
            $table->string('ar_app_url')->nullable();
            $table->unsignedInteger('total_chapters')->default(5);
            $table->boolean('is_published')->default(true);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('novels');
    }
};
