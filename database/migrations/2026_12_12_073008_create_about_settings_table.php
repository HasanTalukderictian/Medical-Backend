<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * About Us page er shob lekha + 2 ta chobi (ekta-i row).
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('about_settings', function (Blueprint $table) {
            $table->id();

            // Hero
            $table->string('hero_badge', 40)->nullable();          // "About Us"
            $table->string('hero_title', 120);                     // "Your trusted partner in every step of the"
            $table->string('hero_highlight', 60)->nullable();      // "medical journey" (rong kora)
            $table->string('hero_title_end', 60)->nullable();      // highlight er pore (optional)
            $table->string('hero_text', 400)->nullable();
            $table->string('hero_btn1_label', 30)->nullable();     // "Contact Us"
            $table->string('hero_btn1_link', 255)->nullable();     // "/contact"
            $table->string('hero_btn2_label', 30)->nullable();     // "Our Services"
            $table->string('hero_btn2_link', 255)->nullable();
            $table->string('float_title', 40)->nullable();         // "Trusted Care"
            $table->string('float_text', 60)->nullable();          // "Guided at every step"
            $table->string('hero_image_path')->nullable();

            // Our Story
            $table->string('story_label', 40)->nullable();
            $table->string('story_title', 100)->nullable();
            $table->text('story_text')->nullable();                // faka line diye paragraph alada
            $table->string('story_image_path')->nullable();

            // Why Choose Us
            $table->string('why_label', 40)->nullable();
            $table->string('why_title', 100)->nullable();
            $table->string('why_text', 300)->nullable();

            // CTA
            $table->string('cta_title', 120)->nullable();
            $table->string('cta_text', 300)->nullable();
            $table->string('cta_btn1_label', 30)->nullable();
            $table->string('cta_btn1_link', 255)->nullable();
            $table->string('cta_btn2_label', 30)->nullable();
            $table->string('cta_btn2_link', 255)->nullable();

            $table->foreignId('updated_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('about_settings');
    }
};
