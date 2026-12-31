<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * PlanTreatment page er shob content:
 * settings (page text) + departments + countries + hospitals + doctors
 * (query er table "treatment_plans" alada — eta tar sathe mishbe na)
 */
return new class extends Migration
{
    public function up(): void
    {
        // ---------- page text / settings (ek row) ----------
        Schema::create('tp_settings', function (Blueprint $table) {
            $table->id();
            $table->string('hero_eyebrow')->nullable();
            $table->string('hero_title')->nullable();
            $table->string('hero_highlight')->nullable();
            $table->text('hero_text')->nullable();
            $table->json('hero_points')->nullable();          // ["No fees", ...]
            $table->string('contact_phone')->nullable();       // dekhanor jonno
            $table->string('contact_phone_link')->nullable();  // tel:...
            $table->string('contact_whatsapp')->nullable();    // https://wa.me/...
            $table->string('notice_title')->nullable();
            $table->text('notice_text')->nullable();
            $table->json('trust')->nullable();                 // [{icon,title,text}, ...]
            $table->timestamps();
        });

        // ---------- departments ----------
        Schema::create('tp_departments', function (Blueprint $table) {
            $table->id();
            $table->string('slug')->unique();
            $table->string('name');
            $table->string('sub')->nullable();
            $table->string('icon')->default('plus');
            $table->json('examples')->nullable();             // ["Angioplasty", ...]
            $table->unsignedBigInteger('cost_min')->default(0);
            $table->unsignedBigInteger('cost_max')->default(0);
            $table->boolean('is_active')->default(true);
            $table->unsignedInteger('sort_order')->default(0);
            $table->timestamps();
        });

        // ---------- countries ----------
        Schema::create('tp_countries', function (Blueprint $table) {
            $table->id();
            $table->string('slug')->unique();
            $table->string('name');
            $table->string('code')->nullable();               // flag image er jonno (in/th/my)
            $table->string('flag')->nullable();               // emoji fallback
            $table->string('note')->nullable();
            $table->string('flight')->nullable();
            $table->string('visa')->nullable();
            $table->decimal('factor', 6, 2)->default(1);
            $table->boolean('is_active')->default(true);
            $table->unsignedInteger('sort_order')->default(0);
            $table->timestamps();
        });

        // ---------- hospitals ----------
        Schema::create('tp_hospitals', function (Blueprint $table) {
            $table->id();
            $table->string('slug')->unique();
            $table->string('name');
            $table->string('city')->nullable();
            $table->string('country_slug')->nullable();       // tp_countries.slug
            $table->json('depts')->nullable();                // ["cardiology", ...] (tp_departments.slug)
            $table->decimal('rating', 3, 1)->default(0);
            $table->unsignedInteger('beds')->default(0);
            $table->decimal('factor', 6, 2)->default(1);
            $table->string('image')->nullable();              // file path
            $table->boolean('is_active')->default(true);
            $table->unsignedInteger('sort_order')->default(0);
            $table->timestamps();
        });

        // ---------- doctors ----------
        Schema::create('tp_doctors', function (Blueprint $table) {
            $table->id();
            $table->string('slug')->unique();
            $table->string('name');
            $table->string('title')->nullable();
            $table->string('hospital_slug')->nullable();      // tp_hospitals.slug
            $table->string('dept_slug')->nullable();          // tp_departments.slug
            $table->unsignedInteger('experience')->default(0);
            $table->json('languages')->nullable();            // ["English", ...]
            $table->unsignedBigInteger('fee')->default(0);
            $table->boolean('is_active')->default(true);
            $table->unsignedInteger('sort_order')->default(0);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('tp_doctors');
        Schema::dropIfExists('tp_hospitals');
        Schema::dropIfExists('tp_countries');
        Schema::dropIfExists('tp_departments');
        Schema::dropIfExists('tp_settings');
    }
};
