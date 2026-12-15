<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/** Career page er lekha (ekta-i row) */
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('career_settings', function (Blueprint $table) {
            $table->id();
            $table->string('hero_eyebrow', 60)->nullable();
            $table->string('hero_title', 100)->nullable();
            $table->string('hero_text', 400)->nullable();
            $table->string('cta_title', 100)->nullable();
            $table->string('cta_text', 300)->nullable();
            $table->string('hr_email', 120)->nullable();
            $table->json('benefits')->nullable();          // shob job er common benefit
            $table->foreignId('updated_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('career_settings');
    }
};
