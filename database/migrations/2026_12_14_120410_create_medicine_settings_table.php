<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/** Medicine (Overseas Pharmacy) page er lekha + phone/WhatsApp (ekta-i row) */
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('medicine_settings', function (Blueprint $table) {
            $table->id();
            $table->string('hotline', 30)->nullable();
            $table->string('whatsapp', 30)->nullable();

            // Hero
            $table->string('hero_badge', 40)->nullable();
            $table->string('hero_title', 100);
            $table->string('hero_highlight', 80)->nullable();
            $table->string('hero_text', 500)->nullable();
            $table->json('hero_points')->nullable();
            $table->string('hero_btn_label', 30)->nullable();
            $table->string('hero_wa_label', 30)->nullable();

            // Hero er order card (demo)
            $table->boolean('track_show')->default(true);
            $table->string('track_code', 20)->nullable();
            $table->string('track_temp', 12)->nullable();
            $table->string('track_from', 40)->nullable();
            $table->string('track_from_text', 40)->nullable();
            $table->string('track_to', 40)->nullable();
            $table->string('track_to_text', 40)->nullable();
            $table->json('track_steps')->nullable();
            $table->unsignedTinyInteger('track_done')->default(3);

            // Section heading
            $table->string('pillars_label', 40)->nullable();
            $table->string('pillars_title', 120)->nullable();
            $table->string('pillars_text', 300)->nullable();
            $table->string('steps_label', 40)->nullable();
            $table->string('steps_title', 120)->nullable();
            $table->string('steps_text', 300)->nullable();
            $table->string('cats_label', 40)->nullable();
            $table->string('cats_title', 120)->nullable();
            $table->string('cats_text', 300)->nullable();
            $table->string('cats_note', 250)->nullable();

            // Request form
            $table->string('request_label', 40)->nullable();
            $table->string('request_title', 120)->nullable();
            $table->string('request_text', 300)->nullable();
            $table->json('request_points')->nullable();
            $table->string('call_label', 40)->nullable();
            $table->string('form_note', 150)->nullable();

            // Notice
            $table->string('notice_title', 80)->nullable();
            $table->json('notice_points')->nullable();

            $table->foreignId('updated_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('medicine_settings');
    }
};
