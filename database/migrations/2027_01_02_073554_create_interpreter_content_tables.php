<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        /* ---------- settings (single row, id = 1) ---------- */
        Schema::create('ic_settings', function (Blueprint $table) {
            $table->id();
            // hero
            $table->string('hero_badge')->nullable();
            $table->string('hero_title')->nullable();
            $table->string('hero_highlight')->nullable();
            $table->text('hero_text')->nullable();
            // contact
            $table->string('contact_phone')->nullable();
            $table->string('contact_phone_link')->nullable();
            $table->string('contact_whatsapp')->nullable();
            // hero chat card labels
            $table->string('chat_title')->nullable();
            $table->string('chat_pair_left')->nullable();
            $table->string('chat_pair_right')->nullable();
            // helps section
            $table->string('helps_eyebrow')->nullable();
            $table->string('helps_title')->nullable();
            $table->text('helps_text')->nullable();
            // languages section
            $table->string('lang_eyebrow')->nullable();
            $table->string('lang_title')->nullable();
            $table->text('lang_text')->nullable();
            $table->json('lang_points')->nullable();
            // booking section
            $table->string('book_eyebrow')->nullable();
            $table->string('book_title')->nullable();
            $table->text('book_text')->nullable();
            $table->json('book_points')->nullable();
            $table->timestamps();
        });

        /* ---------- languages ---------- */
        Schema::create('ic_languages', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('native')->nullable();
            $table->boolean('is_main')->default(false);
            $table->boolean('is_active')->default(true);
            $table->unsignedInteger('sort_order')->default(0);
            $table->timestamps();
        });

        /* ---------- helps ---------- */
        Schema::create('ic_helps', function (Blueprint $table) {
            $table->id();
            $table->string('icon')->default('stetho');
            $table->string('title');
            $table->text('text')->nullable();
            $table->boolean('is_active')->default(true);
            $table->unsignedInteger('sort_order')->default(0);
            $table->timestamps();
        });

        /* ---------- modes ---------- */
        Schema::create('ic_modes', function (Blueprint $table) {
            $table->id();
            $table->string('slug')->unique();
            $table->string('icon')->default('users');
            $table->string('title');
            $table->text('text')->nullable();
            $table->unsignedInteger('price')->default(0);
            $table->string('unit')->nullable();
            $table->json('points')->nullable();
            $table->boolean('popular')->default(false);
            $table->boolean('is_active')->default(true);
            $table->unsignedInteger('sort_order')->default(0);
            $table->timestamps();
        });

        /* ---------- cities ---------- */
        Schema::create('ic_cities', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->boolean('is_active')->default(true);
            $table->unsignedInteger('sort_order')->default(0);
            $table->timestamps();
        });

        /* ---------- promises (stats) ---------- */
        Schema::create('ic_promises', function (Blueprint $table) {
            $table->id();
            $table->string('value');
            $table->string('label');
            $table->boolean('is_active')->default(true);
            $table->unsignedInteger('sort_order')->default(0);
            $table->timestamps();
        });

        /* ---------- faqs ---------- */
        Schema::create('ic_faqs', function (Blueprint $table) {
            $table->id();
            $table->string('question');
            $table->text('answer')->nullable();
            $table->boolean('is_active')->default(true);
            $table->unsignedInteger('sort_order')->default(0);
            $table->timestamps();
        });

        /* ---------- hero demo chat ---------- */
        Schema::create('ic_chat', function (Blueprint $table) {
            $table->id();
            $table->string('who')->default('doctor');   // doctor | interpreter | patient
            $table->string('name')->nullable();
            $table->string('lang')->nullable();
            $table->text('text')->nullable();
            $table->boolean('is_active')->default(true);
            $table->unsignedInteger('sort_order')->default(0);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('ic_chat');
        Schema::dropIfExists('ic_faqs');
        Schema::dropIfExists('ic_promises');
        Schema::dropIfExists('ic_cities');
        Schema::dropIfExists('ic_modes');
        Schema::dropIfExists('ic_helps');
        Schema::dropIfExists('ic_languages');
        Schema::dropIfExists('ic_settings');
    }
};
