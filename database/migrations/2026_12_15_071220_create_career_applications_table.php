<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/** Website er "Apply Now" form theke asha application (CV shoho) */
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('career_applications', function (Blueprint $table) {
            $table->id();
            $table->string('ref_code', 20)->unique();             // JOB-7KQ2XM
            $table->foreignId('career_job_id')->nullable()->constrained('career_jobs')->nullOnDelete();
            $table->string('job_title', 120)->nullable();         // job delete holeo naam thake (null = general CV)
            $table->string('full_name', 80);
            $table->string('email', 120);
            $table->string('phone', 30);
            $table->string('experience', 20);                     // entry | 1-2 | 3-5 | 5-10 | 10+
            $table->string('current_company', 100)->nullable();
            $table->string('designation', 80)->nullable();
            $table->string('notice_period', 20)->nullable();
            $table->text('cover_letter')->nullable();
            $table->string('cv_path');                            // storage/app/career-cvs/... (public na)
            $table->string('cv_name', 150);
            $table->unsignedInteger('cv_size')->default(0);
            $table->string('status', 20)->default('new');         // new | shortlisted | interview | hired | rejected
            $table->text('admin_note')->nullable();
            $table->string('ip', 45)->nullable();
            $table->foreignId('handled_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();
            $table->index(['status', 'created_at']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('career_applications');
    }
};
