<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Home page "Online Consultation" section (ekta-i row).
 * Chobi storage/app/public/online-consultation e thake, ekhane shudhu path.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('online_consultations', function (Blueprint $table) {
            $table->id();
            $table->string('heading', 80);                    // upore boro "Online Consultation"
            $table->string('eyebrow', 60)->nullable();        // card er bhitore choto lal lekha
            $table->string('title', 150);                     // "Not Sure About Your Diagnosis..."
            $table->string('description', 500)->nullable();
            $table->string('button_label', 40)->nullable();   // "Book Online Consultation"
            $table->string('button_link', 255)->nullable();   // "/services/tele-consultation"
            $table->string('image_path')->nullable();         // na thakle website er local chobi
            $table->string('image_alt', 150)->nullable();
            $table->boolean('is_active')->default(true);      // puro section dekhabe / lukabe
            $table->foreignId('updated_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('online_consultations');
    }
};
