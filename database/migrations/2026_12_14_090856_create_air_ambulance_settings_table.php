<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/** Air Ambulance page er lekha + hero chobi + hotline (ekta-i row) */
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('air_ambulance_settings', function (Blueprint $table) {
            $table->id();
            $table->string('hotline', 30)->nullable();

            // Hero
            $table->string('hero_badge', 40)->nullable();
            $table->string('hero_title', 100);
            $table->string('hero_highlight', 80)->nullable();
            $table->string('hero_text', 400)->nullable();
            $table->json('hero_points')->nullable();
            $table->string('hero_btn_label', 30)->nullable();
            $table->string('hero_call_label', 30)->nullable();
            $table->string('hero_card_title', 40)->nullable();
            $table->string('hero_card_text', 60)->nullable();
            $table->string('hero_image')->nullable();

            // Emergency strip
            $table->string('alert_title', 80)->nullable();
            $table->string('alert_text', 200)->nullable();

            // Section heading
            $table->string('services_label', 40)->nullable();
            $table->string('services_title', 120)->nullable();
            $table->string('services_text', 300)->nullable();
            $table->string('benefits_label', 40)->nullable();
            $table->string('benefits_title', 120)->nullable();

            // Request form
            $table->string('request_label', 40)->nullable();
            $table->string('request_title', 120)->nullable();
            $table->string('request_text', 300)->nullable();
            $table->string('form_title', 80)->nullable();
            $table->json('cities')->nullable();

            // CTA
            $table->string('cta_title', 120)->nullable();
            $table->string('cta_text', 300)->nullable();
            $table->string('cta_call_label', 30)->nullable();
            $table->string('cta_btn2_label', 30)->nullable();
            $table->string('cta_btn2_link')->nullable();

            $table->foreignId('updated_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('air_ambulance_settings');
    }
};
