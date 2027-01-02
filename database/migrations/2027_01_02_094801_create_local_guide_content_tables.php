<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        /* ---------- settings (single row, id = 1) ---------- */
        Schema::create('lg_settings', function (Blueprint $table) {
            $table->id();
            // hero
            $table->string('hero_badge')->nullable();
            $table->string('hero_title')->nullable();
            $table->string('hero_highlight')->nullable();
            $table->text('hero_text')->nullable();
            $table->string('hero_image')->nullable();
            // contact
            $table->string('contact_phone')->nullable();
            $table->string('contact_phone_link')->nullable();
            $table->string('contact_whatsapp')->nullable();
            // hero floating cards
            $table->string('float_init')->nullable();
            $table->string('float_name')->nullable();
            $table->string('float_sub')->nullable();
            $table->json('float_langs')->nullable();
            $table->string('float_route')->nullable();
            $table->string('float_verified_title')->nullable();
            $table->string('float_verified_sub')->nullable();
            $table->string('journey_tag')->nullable();
            $table->string('dest_label')->nullable();
            // section headings
            $table->string('helps_eyebrow')->nullable();
            $table->string('helps_title')->nullable();
            $table->text('helps_text')->nullable();
            $table->string('day_eyebrow')->nullable();
            $table->string('day_title')->nullable();
            $table->text('day_text')->nullable();
            $table->string('day_image')->nullable();
            $table->string('day_note')->nullable();
            $table->string('guides_eyebrow')->nullable();
            $table->string('guides_title')->nullable();
            $table->text('guides_text')->nullable();
            $table->string('plans_eyebrow')->nullable();
            $table->string('plans_title')->nullable();
            $table->text('plans_text')->nullable();
            // booking section
            $table->string('book_eyebrow')->nullable();
            $table->string('book_title')->nullable();
            $table->text('book_text')->nullable();
            $table->json('book_points')->nullable();
            $table->string('faq_eyebrow')->nullable();
            $table->string('faq_title')->nullable();
            $table->timestamps();
        });

        /* ---------- destination cities ---------- */
        Schema::create('lg_cities', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('country')->nullable();
            $table->string('flag')->nullable();   // emoji flag
            $table->boolean('is_active')->default(true);
            $table->unsignedInteger('sort_order')->default(0);
            $table->timestamps();
        });

        /* ---------- journey steps (hero card) ---------- */
        Schema::create('lg_journey', function (Blueprint $table) {
            $table->id();
            $table->string('icon')->default('plane');
            $table->string('label');
            $table->boolean('is_active')->default(true);
            $table->unsignedInteger('sort_order')->default(0);
            $table->timestamps();
        });

        /* ---------- trust stats (hero) ---------- */
        Schema::create('lg_trust', function (Blueprint $table) {
            $table->id();
            $table->string('value');
            $table->string('label');
            $table->boolean('is_active')->default(true);
            $table->unsignedInteger('sort_order')->default(0);
            $table->timestamps();
        });

        /* ---------- helps ---------- */
        Schema::create('lg_helps', function (Blueprint $table) {
            $table->id();
            $table->string('icon')->default('hospital');
            $table->string('title');
            $table->text('text')->nullable();
            $table->boolean('is_active')->default(true);
            $table->unsignedInteger('sort_order')->default(0);
            $table->timestamps();
        });

        /* ---------- day timeline ---------- */
        Schema::create('lg_day', function (Blueprint $table) {
            $table->id();
            $table->string('time')->nullable();
            $table->string('title');
            $table->text('text')->nullable();
            $table->boolean('is_active')->default(true);
            $table->unsignedInteger('sort_order')->default(0);
            $table->timestamps();
        });

        /* ---------- guides ---------- */
        Schema::create('lg_guides', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('city')->nullable();
            $table->json('languages')->nullable();
            $table->unsignedInteger('years')->default(0);
            $table->decimal('rating', 2, 1)->default(5.0);
            $table->unsignedInteger('trips')->default(0);
            $table->string('focus')->nullable();
            $table->boolean('female')->default(false);
            $table->boolean('is_active')->default(true);
            $table->unsignedInteger('sort_order')->default(0);
            $table->timestamps();
        });

        /* ---------- plans ---------- */
        Schema::create('lg_plans', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->unsignedInteger('price')->default(0);
            $table->string('unit')->nullable();
            $table->json('items')->nullable();
            $table->string('icon')->default('clock');
            $table->boolean('popular')->default(false);
            $table->boolean('is_active')->default(true);
            $table->unsignedInteger('sort_order')->default(0);
            $table->timestamps();
        });

        /* ---------- faqs ---------- */
        Schema::create('lg_faqs', function (Blueprint $table) {
            $table->id();
            $table->string('question');
            $table->text('answer')->nullable();
            $table->boolean('is_active')->default(true);
            $table->unsignedInteger('sort_order')->default(0);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('lg_faqs');
        Schema::dropIfExists('lg_plans');
        Schema::dropIfExists('lg_guides');
        Schema::dropIfExists('lg_day');
        Schema::dropIfExists('lg_helps');
        Schema::dropIfExists('lg_trust');
        Schema::dropIfExists('lg_journey');
        Schema::dropIfExists('lg_cities');
        Schema::dropIfExists('lg_settings');
    }
};
