<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('projects', function (Blueprint $table) {
            $table->id();

            $table->string('title');
            $table->string('slug')->unique();
            $table->string('category')->default('Web Application');

            $table->text('excerpt')->nullable();
            $table->longText('description')->nullable();

            $table->json('tech_stack')->nullable();

            $table->enum('status', [
                'planned',
                'in_progress',
                'done',
                'paused',
            ])->default('in_progress');

            $table->unsignedTinyInteger('progress_percentage')->default(0);

            $table->string('repository_url')->nullable();
            $table->string('demo_url')->nullable();
            $table->string('thumbnail_path')->nullable();

            $table->boolean('is_featured')->default(false);
            $table->unsignedInteger('sort_order')->default(0);

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('projects');
    }
};