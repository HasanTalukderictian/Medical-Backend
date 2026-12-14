<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Doctor Appointment page er lekha (ekta-i row).
 * specialties, countries, how_steps, bring_points = JSON list.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('appointment_settings', function (Blueprint $table) {
            $table->id();

            // Hero
            $table->string('hero_badge', 40)->nullable();
            $table->string('hero_title', 100);
            $table->string('hero_highlight', 60)->nullable();
            $table->string('hero_text', 400)->nullable();

            // Step 1: appointment er dhoron + list
            $table->string('inperson_title', 40)->nullable();
            $table->string('inperson_text', 80)->nullable();
            $table->boolean('online_enabled')->default(true);
            $table->string('online_title', 40)->nullable();
            $table->string('online_text', 80)->nullable();
            $table->json('specialties')->nullable();
            $table->json('countries')->nullable();

            // Step 2: date
            $table->unsignedTinyInteger('booking_days')->default(14);   // kal theke koto din bachai kora jabe
            $table->string('date_note', 200)->nullable();

            // Pasher "Need help" box
            $table->string('help_title', 60)->nullable();
            $table->string('help_text', 160)->nullable();
            $table->string('help_btn_label', 30)->nullable();
            $table->string('help_btn_link')->nullable();

            // How it works
            $table->string('how_label', 40)->nullable();
            $table->string('how_title', 120)->nullable();
            $table->json('how_steps')->nullable();                  // [{title, text}]

            // What to bring
            $table->string('bring_label', 40)->nullable();
            $table->string('bring_title', 120)->nullable();
            $table->string('bring_text', 300)->nullable();
            $table->json('bring_points')->nullable();

            $table->foreignId('updated_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('appointment_settings');
    }
};
