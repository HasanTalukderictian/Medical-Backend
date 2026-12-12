<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Home page "Testimonials" section er bam pasher lekha ar button (ekta-i row).
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('testimonial_settings', function (Blueprint $table) {
            $table->id();
            $table->string('label', 60)->nullable();          // "Testimonials"
            $table->string('heading', 80);                    // "What our"
            $table->string('highlight', 60)->nullable();      // "patients say" (rong kora)
            $table->string('heading_end', 60)->nullable();    // "about us"
            $table->string('subtitle', 300)->nullable();
            $table->string('button_label', 40)->nullable();   // "Share Your Experience"
            $table->string('button_link', 255)->nullable();   // "/contact"
            $table->unsignedTinyInteger('auto_seconds')->default(6); // koto second por porer review
            $table->foreignId('updated_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('testimonial_settings');
    }
};
