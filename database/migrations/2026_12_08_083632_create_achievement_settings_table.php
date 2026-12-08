<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Home page "Our Achievements" section er heading (ekta-i row).
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('achievement_settings', function (Blueprint $table) {
            $table->id();
            $table->string('eyebrow', 60)->nullable();   // "Our"
            $table->string('heading', 80);               // "Achievements"
            $table->foreignId('updated_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('achievement_settings');
    }
};
