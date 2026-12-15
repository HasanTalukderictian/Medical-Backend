<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/** Contact page er lekha + phone/WhatsApp/email/address/hours (ekta-i row) */
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('contact_settings', function (Blueprint $table) {
            $table->id();

            // Contact info ("Get in touch" panel)
            $table->string('phone', 30)->nullable();
            $table->string('whatsapp', 30)->nullable();
            $table->string('email', 120)->nullable();
            $table->string('address', 250)->nullable();
            $table->json('hours')->nullable();             // ["Sat - Thu: 9:00 AM - 8:00 PM"]

            // Hero
            $table->string('hero_badge', 40)->nullable();
            $table->string('hero_title', 100);
            $table->string('hero_highlight', 80)->nullable();
            $table->string('hero_text', 400)->nullable();

            // "Get in touch" panel
            $table->string('info_title', 80)->nullable();
            $table->string('info_text', 250)->nullable();
            $table->string('wa_label', 40)->nullable();

            // Form
            $table->string('form_title', 80)->nullable();
            $table->string('form_text', 150)->nullable();
            $table->json('services')->nullable();          // form er "Service" dropdown
            $table->string('success_title', 80)->nullable();
            $table->string('success_text', 250)->nullable();

            $table->foreignId('updated_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('contact_settings');
    }
};
