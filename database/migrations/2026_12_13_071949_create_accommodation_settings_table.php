<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Medical Accommodation page er lekha (ekta-i row).
 * hero_points, steps, cities = JSON list.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('accommodation_settings', function (Blueprint $table) {
            $table->id();

            // Hero
            $table->string('hero_badge', 40)->nullable();
            $table->string('hero_title', 80);
            $table->string('hero_highlight', 60)->nullable();
            $table->string('hero_text', 400)->nullable();
            $table->json('hero_points')->nullable();            // ["Stays close to ...", ...]
            $table->string('hero_image')->nullable();           // storage path
            $table->string('float_title', 40)->nullable();      // chobir upor er choto card
            $table->string('float_text', 60)->nullable();
            $table->string('hero_btn_label', 30)->nullable();   // form e niye jay
            $table->string('talk_btn_label', 30)->nullable();
            $table->string('talk_btn_link')->nullable();

            // Stay options / Why us / Request / FAQ er heading
            $table->string('stays_label', 40)->nullable();
            $table->string('stays_title', 100)->nullable();
            $table->string('stays_text', 250)->nullable();
            $table->string('features_label', 40)->nullable();
            $table->string('features_title', 100)->nullable();
            $table->string('request_label', 40)->nullable();
            $table->string('request_title', 100)->nullable();
            $table->string('request_text', 300)->nullable();
            $table->json('steps')->nullable();                  // [{title, text}]
            $table->string('faq_label', 40)->nullable();
            $table->string('faq_title', 100)->nullable();

            // Nicher Contact box
            $table->string('cta_title', 100)->nullable();
            $table->string('cta_text', 300)->nullable();
            $table->string('cta_btn_label', 30)->nullable();
            $table->string('cta_btn_link')->nullable();
            $table->string('cta_btn2_label', 30)->nullable();
            $table->string('cta_btn2_link')->nullable();

            // Form er "City or Hospital" er suggestion
            $table->json('cities')->nullable();

            $table->foreignId('updated_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('accommodation_settings');
    }
};
