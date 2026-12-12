<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Team page er shob heading / lekha (ekta-i row).
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('team_settings', function (Blueprint $table) {
            $table->id();

            // Hero
            $table->string('hero_chip', 40)->nullable();          // "Our Team"
            $table->string('hero_title', 80);                     // "The people who"
            $table->string('hero_highlight', 60)->nullable();     // "walk with you" (rong kora)
            $table->string('hero_title_end', 60)->nullable();     // "on every step"
            $table->string('hero_text', 400)->nullable();
            $table->string('members_label', 40)->nullable();      // "Team members" (number nije gune)
            $table->string('offices_value', 10)->nullable();      // "5"
            $table->string('offices_label', 40)->nullable();      // "Offices & desks"
            $table->string('support_value', 10)->nullable();      // "24/7"
            $table->string('support_label', 40)->nullable();      // "Support"
            $table->string('mosaic_badge', 60)->nullable();       // "Caring for patients like family"

            // Leadership
            $table->string('leaders_label', 40)->nullable();
            $table->string('leaders_title', 100)->nullable();

            // Team grid
            $table->string('people_label', 40)->nullable();
            $table->string('people_title', 100)->nullable();
            $table->string('people_text', 200)->nullable();

            // Values
            $table->string('values_label', 40)->nullable();
            $table->string('values_title', 100)->nullable();
            $table->string('values_text', 200)->nullable();

            $table->foreignId('updated_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('team_settings');
    }
};
