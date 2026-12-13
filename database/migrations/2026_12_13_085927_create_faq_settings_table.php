<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/** FAQ page er lekha (ekta-i row): hero + nicher "Still have questions?" box */
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('faq_settings', function (Blueprint $table) {
            $table->id();
            $table->string('hero_badge', 40)->nullable();
            $table->string('hero_title', 80);
            $table->string('hero_highlight', 60)->nullable();
            $table->string('hero_text', 400)->nullable();

            $table->string('cta_title', 100)->nullable();
            $table->string('cta_text', 300)->nullable();
            $table->string('cta_btn_label', 30)->nullable();
            $table->string('cta_btn_link')->nullable();
            $table->string('cta_btn2_label', 30)->nullable();
            $table->string('cta_btn2_link')->nullable();

            $table->foreignId('updated_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('faq_settings');
    }
};
