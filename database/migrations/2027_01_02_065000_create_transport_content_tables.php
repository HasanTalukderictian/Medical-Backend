<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        /* ---------- settings (single row, id = 1) ---------- */
        Schema::create('tr_settings', function (Blueprint $table) {
            $table->id();
            // hero
            $table->string('hero_chip')->nullable();
            $table->string('hero_title')->nullable();
            $table->string('hero_highlight')->nullable();
            $table->text('hero_text')->nullable();
            $table->string('hero_image')->nullable();
            // contact
            $table->string('hotline')->nullable();
            $table->string('hotline_link')->nullable();
            // hero route card
            $table->string('route_head')->nullable();
            $table->json('route_items')->nullable();   // [{icon,title,sub,time}]
            // section headings
            $table->string('services_label')->nullable();
            $table->string('services_title')->nullable();
            $table->string('journey_label')->nullable();
            $table->string('journey_title')->nullable();
            $table->string('cities_label')->nullable();
            $table->string('cities_title')->nullable();
            $table->string('cities_sub')->nullable();
            $table->string('perks_label')->nullable();
            $table->string('perks_title')->nullable();
            // booking side panel
            $table->string('book_label')->nullable();
            $table->string('book_title')->nullable();
            $table->text('book_text')->nullable();
            $table->json('book_points')->nullable();    // ["...", "..."]
            // faq
            $table->string('faq_label')->nullable();
            $table->string('faq_title')->nullable();
            $table->text('faq_text')->nullable();
            // related
            $table->string('related_label')->nullable();
            $table->string('related_title')->nullable();
            // cta
            $table->string('cta_title')->nullable();
            $table->text('cta_text')->nullable();
            $table->timestamps();
        });

        /* ---------- stats ---------- */
        Schema::create('tr_stats', function (Blueprint $table) {
            $table->id();
            $table->string('value');
            $table->string('label');
            $table->boolean('is_active')->default(true);
            $table->unsignedInteger('sort_order')->default(0);
            $table->timestamps();
        });

        /* ---------- services (tabs) ---------- */
        Schema::create('tr_services', function (Blueprint $table) {
            $table->id();
            $table->string('slug')->unique();
            $table->string('icon')->default('car');
            $table->string('tab');
            $table->string('title');
            $table->text('text')->nullable();
            $table->string('image')->nullable();
            $table->json('points')->nullable();
            $table->boolean('is_active')->default(true);
            $table->unsignedInteger('sort_order')->default(0);
            $table->timestamps();
        });

        /* ---------- journey steps ---------- */
        Schema::create('tr_journey', function (Blueprint $table) {
            $table->id();
            $table->string('icon')->default('pin');
            $table->string('title');
            $table->text('text')->nullable();
            $table->boolean('is_active')->default(true);
            $table->unsignedInteger('sort_order')->default(0);
            $table->timestamps();
        });

        /* ---------- treatment cities ---------- */
        Schema::create('tr_cities', function (Blueprint $table) {
            $table->id();
            $table->string('city');
            $table->string('country')->nullable();
            $table->string('flag')->nullable();
            $table->string('code')->nullable();      // iso for flagcdn (in, th, my)
            $table->string('airport')->nullable();
            $table->json('hospitals')->nullable();   // ["..",".."]
            $table->string('link')->nullable();
            $table->boolean('is_active')->default(true);
            $table->unsignedInteger('sort_order')->default(0);
            $table->timestamps();
        });

        /* ---------- fleet (vehicles) ---------- */
        Schema::create('tr_fleet', function (Blueprint $table) {
            $table->id();
            $table->string('slug')->unique();
            $table->string('name');
            $table->string('image')->nullable();
            $table->string('seats')->nullable();
            $table->string('bags')->nullable();
            $table->string('tag')->nullable();
            $table->text('extra')->nullable();
            $table->string('icon')->default('car');
            $table->boolean('is_active')->default(true);
            $table->unsignedInteger('sort_order')->default(0);
            $table->timestamps();
        });

        /* ---------- mobility options ---------- */
        Schema::create('tr_mobility', function (Blueprint $table) {
            $table->id();
            $table->string('slug')->unique();
            $table->string('label');
            $table->string('hint')->nullable();
            $table->string('icon')->default('users');
            $table->string('vehicle')->nullable();   // fleet slug it maps to
            $table->boolean('is_active')->default(true);
            $table->unsignedInteger('sort_order')->default(0);
            $table->timestamps();
        });

        /* ---------- perks ---------- */
        Schema::create('tr_perks', function (Blueprint $table) {
            $table->id();
            $table->string('icon')->default('shield');
            $table->string('title');
            $table->text('text')->nullable();
            $table->boolean('is_active')->default(true);
            $table->unsignedInteger('sort_order')->default(0);
            $table->timestamps();
        });

        /* ---------- related services ---------- */
        Schema::create('tr_related', function (Blueprint $table) {
            $table->id();
            $table->string('icon')->default('plane');
            $table->string('title');
            $table->string('text')->nullable();
            $table->string('link')->nullable();
            $table->boolean('is_active')->default(true);
            $table->unsignedInteger('sort_order')->default(0);
            $table->timestamps();
        });

        /* ---------- faqs ---------- */
        Schema::create('tr_faqs', function (Blueprint $table) {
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
        Schema::dropIfExists('tr_faqs');
        Schema::dropIfExists('tr_related');
        Schema::dropIfExists('tr_perks');
        Schema::dropIfExists('tr_mobility');
        Schema::dropIfExists('tr_fleet');
        Schema::dropIfExists('tr_cities');
        Schema::dropIfExists('tr_journey');
        Schema::dropIfExists('tr_services');
        Schema::dropIfExists('tr_stats');
        Schema::dropIfExists('tr_settings');
    }
};
