<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/** Medical Visa page: lekha (ekta row) + country + "How We Help" card + "Our Process" step */
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('visa_settings', function (Blueprint $table) {
            $table->id();
            $table->string('hero_badge', 60)->nullable();
            $table->string('hero_title', 80)->nullable();
            $table->string('hero_highlight', 40)->nullable();
            $table->string('hero_text', 400)->nullable();
            $table->string('float_title', 40)->nullable();
            $table->string('float_text', 60)->nullable();
            $table->string('hero_image')->nullable();          // storage/app/public/medical-visa/...
            $table->json('hero_points')->nullable();
            $table->string('services_label', 40)->nullable();
            $table->string('services_title', 100)->nullable();
            $table->string('services_text', 200)->nullable();
            $table->string('steps_label', 40)->nullable();
            $table->string('steps_title', 100)->nullable();
            $table->string('docs_label', 40)->nullable();
            $table->string('docs_title', 100)->nullable();
            $table->string('docs_text', 200)->nullable();
            $table->string('personal_title', 60)->nullable();
            $table->string('medical_title', 60)->nullable();
            $table->json('personal_docs')->nullable();
            $table->json('medical_docs')->nullable();
            $table->string('countries_label', 40)->nullable();
            $table->string('countries_title', 100)->nullable();
            $table->string('countries_text', 200)->nullable();
            $table->string('note_text', 500)->nullable();
            $table->string('cta_title', 100)->nullable();
            $table->string('cta_text', 200)->nullable();
            $table->foreignId('updated_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();
        });

        Schema::create('visa_countries', function (Blueprint $table) {
            $table->id();
            $table->string('name', 60);
            $table->string('hospitals', 200)->nullable();
            $table->json('docs')->nullable();                  // [{ "text": "...", "opt": true }]
            $table->boolean('is_active')->default(true);
            $table->unsignedInteger('sort_order')->default(0);
            $table->timestamps();
            $table->index(['is_active', 'sort_order']);
        });

        Schema::create('visa_services', function (Blueprint $table) {
            $table->id();
            $table->string('icon', 20)->default('list');
            $table->string('title', 60);
            $table->string('text', 200)->nullable();
            $table->boolean('is_active')->default(true);
            $table->unsignedInteger('sort_order')->default(0);
            $table->timestamps();
            $table->index(['is_active', 'sort_order']);
        });

        Schema::create('visa_steps', function (Blueprint $table) {
            $table->id();
            $table->string('title', 60);
            $table->string('text', 200)->nullable();
            $table->boolean('is_active')->default(true);
            $table->unsignedInteger('sort_order')->default(0);
            $table->timestamps();
            $table->index(['is_active', 'sort_order']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('visa_steps');
        Schema::dropIfExists('visa_services');
        Schema::dropIfExists('visa_countries');
        Schema::dropIfExists('visa_settings');
    }
};