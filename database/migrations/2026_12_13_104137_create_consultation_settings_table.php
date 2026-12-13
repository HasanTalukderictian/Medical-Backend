<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Medical Consultation page er lekha (ekta-i row).
 * trust_points, specialties, steps, why_points = JSON list.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('consultation_settings', function (Blueprint $table) {
            $table->id();

            // Hero
            $table->string('hero_badge', 40)->nullable();
            $table->string('hero_title', 100);
            $table->string('hero_highlight', 60)->nullable();
            $table->string('hero_text', 400)->nullable();
            $table->json('trust_points')->nullable();            // ["Experienced specialists", ...]
            $table->string('hero_btn_label', 30)->nullable();
            $table->string('hero_btn_link')->nullable();
            $table->string('hero_btn2_label', 30)->nullable();
            $table->string('hero_btn2_link')->nullable();

            // Hero er pasher form
            $table->string('form_title', 80)->nullable();
            $table->string('form_text', 200)->nullable();
            $table->json('specialties')->nullable();             // form er "Specialty Needed" list

            // What we offer / How it works
            $table->string('offers_label', 40)->nullable();
            $table->string('offers_title', 120)->nullable();
            $table->string('offers_text', 300)->nullable();
            $table->string('steps_label', 40)->nullable();
            $table->string('steps_title', 120)->nullable();
            $table->json('steps')->nullable();                   // [{title, text}]

            // Why choose us
            $table->string('why_label', 40)->nullable();
            $table->string('why_title', 120)->nullable();
            $table->string('why_text', 500)->nullable();
            $table->json('why_points')->nullable();
            $table->string('why_image')->nullable();             // boro chobi (storage path)
            $table->string('why_inset_image')->nullable();       // choto chobi
            $table->string('why_card_title', 40)->nullable();
            $table->string('why_card_text', 60)->nullable();

            // FAQ heading
            $table->string('faq_label', 40)->nullable();
            $table->string('faq_title', 100)->nullable();

            // Nicher box
            $table->string('cta_title', 100)->nullable();
            $table->string('cta_text', 300)->nullable();
            $table->string('cta_btn_label', 30)->nullable();
            $table->string('cta_btn_link')->nullable();
            $table->string('cta_btn2_label', 30)->nullable();
            $table->string('cta_btn2_link')->nullable();

            $table->foreignId('updated_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('consultation_settings');
    }
};
