<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Home page "Treatment Packages" section er heading, niche er note ar button (ekta-i row).
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('home_package_settings', function (Blueprint $table) {
            $table->id();
            $table->string('label', 60)->nullable();          // "Medical Packages"
            $table->string('heading', 80);                    // "Our"
            $table->string('highlight', 60)->nullable();      // "Treatment Packages"
            $table->string('subtitle', 300)->nullable();
            $table->string('note', 300)->nullable();          // niche er "Costs are estimates..."
            $table->string('button_label', 40)->nullable();   // "View All Packages"
            $table->string('button_link', 255)->nullable();   // "/packages"
            $table->string('quote_link', 255);                // "Free Quote" button er link
            $table->foreignId('updated_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('home_package_settings');
    }
};
