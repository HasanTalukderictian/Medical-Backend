<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/** Job post (website er /career list + /career/{id} details) */
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('career_jobs', function (Blueprint $table) {
            $table->id();
            $table->string('title', 120);
            $table->string('department', 60);
            $table->string('location', 80);
            $table->string('type', 20)->default('Full-time');   // Full-time | Part-time | Remote | Contract | Internship
            $table->string('experience', 40)->nullable();
            $table->string('salary', 60)->nullable();
            $table->unsignedSmallInteger('vacancy')->nullable();
            $table->string('start_time', 20)->nullable();
            $table->string('end_time', 20)->nullable();
            $table->date('deadline')->nullable();                // er por website e dekhabe na
            $table->string('summary', 300)->nullable();
            $table->text('overview')->nullable();
            $table->json('responsibilities')->nullable();
            $table->json('requirements')->nullable();
            $table->json('benefits')->nullable();                // khali = settings er common benefit
            $table->boolean('is_urgent')->default(false);
            $table->boolean('is_active')->default(true);
            $table->unsignedInteger('sort_order')->default(0);
            $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
            $table->foreignId('updated_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();
            $table->index(['is_active', 'sort_order']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('career_jobs');
    }
};
