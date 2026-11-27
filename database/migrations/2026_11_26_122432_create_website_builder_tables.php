<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('projects', function (Blueprint $table) {
            $table->id();
            $table->string('slug')->unique();
            $table->string('business_name');
            $table->string('city');
            $table->enum('status', ['disambiguating', 'needs_review', 'draft', 'published'])->default('disambiguating');
            $table->json('candidate_businesses')->nullable();
            $table->json('verified_facts')->nullable();
            $table->json('sections')->nullable();
            $table->json('photos')->nullable();
            $table->timestamps();
        });

        Schema::create('project_sources', function (Blueprint $table) {
            $table->id();
            $table->foreignId('project_id')->constrained()->cascadeOnDelete();
            $table->string('type');
            $table->string('label');
            $table->longText('raw_content')->nullable();
            $table->enum('status', ['parsed', 'blocked', 'failed'])->default('parsed');
            $table->string('note')->nullable();
            $table->timestamps();
        });

        Schema::create('project_conflicts', function (Blueprint $table) {
            $table->id();
            $table->foreignId('project_id')->constrained()->cascadeOnDelete();
            $table->string('field');
            $table->string('question');
            $table->json('options');
            $table->string('resolved_value')->nullable();
            $table->boolean('is_resolved')->default(false);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('project_conflicts');
        Schema::dropIfExists('project_sources');
        Schema::dropIfExists('projects');
    }
};