<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/** Tele Consultation page er lekha + 2 ta chobi (ekta-i row) */
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('tele_settings', function (Blueprint $table) {
            $table->id();

            // Hero
            $table->string('hero_eyebrow', 80)->nullable();
            $table->string('hero_title', 100);
            $table->string('hero_highlight', 60)->nullable();
            $table->string('hero_text', 400)->nullable();
            $table->json('hero_points')->nullable();
            $table->string('hero_btn_label', 30)->nullable();
            $table->string('hero_btn_link')->nullable();
            $table->string('hero_btn2_label', 30)->nullable();
            $table->string('hero_btn2_link')->nullable();
            $table->string('hero_card_title', 40)->nullable();
            $table->string('hero_card_text', 60)->nullable();
            $table->string('hero_image')->nullable();

            // Process heading
            $table->string('process_label', 40)->nullable();
            $table->string('process_title', 120)->nullable();

            // Notice box
            $table->string('notice_title', 80)->nullable();
            $table->string('notice_text', 600)->nullable();

            // Final CTA
            $table->string('cta_label', 40)->nullable();
            $table->string('cta_title', 120)->nullable();
            $table->string('cta_text', 300)->nullable();
            $table->string('cta_btn_label', 30)->nullable();
            $table->string('cta_btn_link')->nullable();
            $table->string('cta_btn2_label', 30)->nullable();
            $table->string('cta_btn2_link')->nullable();
            $table->string('cta_note', 100)->nullable();
            $table->string('cta_card_title', 40)->nullable();
            $table->string('cta_card_text', 60)->nullable();
            $table->string('cta_image')->nullable();

            $table->foreignId('updated_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('tele_settings');
    }
};
