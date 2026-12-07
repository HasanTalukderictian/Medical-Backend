<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Home page "What We Offer" section er heading (ekta-i row).
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('offer_settings', function (Blueprint $table) {
            $table->id();
            $table->string('label', 60)->nullable();        // "Our Services"
            $table->string('heading', 80);                  // "What We"
            $table->string('highlight', 40)->nullable();    // "Offer" (rong kora shobdo)
            $table->string('subtitle', 300)->nullable();
            $table->foreignId('updated_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('offer_settings');
    }
};
