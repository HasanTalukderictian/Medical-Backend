<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Sister Concern page er lekha (ekta-i row).
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('sister_settings', function (Blueprint $table) {
            $table->id();
            $table->string('hero_badge', 40)->nullable();
            $table->string('hero_title', 80);
            $table->string('hero_highlight', 60)->nullable();
            $table->string('hero_title_end', 80)->nullable();
            $table->string('hero_text', 400)->nullable();
            $table->string('hero_btn1_label', 30)->nullable();
            $table->string('hero_btn1_link')->nullable();
            $table->string('hero_btn2_label', 30)->nullable();
            $table->string('hero_btn2_link')->nullable();

            $table->string('companies_label', 40)->nullable();
            $table->string('companies_title', 100)->nullable();
            $table->string('companies_text', 300)->nullable();

            $table->string('journey_label', 40)->nullable();
            $table->string('journey_title', 100)->nullable();
            $table->string('journey_text', 300)->nullable();

            $table->string('values_label', 40)->nullable();
            $table->string('values_title', 100)->nullable();
            $table->string('values_text', 400)->nullable();

            $table->foreignId('updated_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('sister_settings');
    }
};
