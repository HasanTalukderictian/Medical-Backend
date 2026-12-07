<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Home page banner er lekha (ekta-i row thake).
 * List gula (typing er shobdo, trust point, button, stat, phone) JSON e.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('banner_settings', function (Blueprint $table) {
            $table->id();
            $table->string('tag_text', 80)->nullable();          // "Akashbari Medical Tourism"
            $table->string('title', 120);                        // "Saving lives by"
            $table->json('typed_words');                          // ["EMPOWERING PEOPLE", ...]
            $table->text('description')->nullable();
            $table->json('trust_points')->nullable();             // ["Free medical opinion", ...]
            $table->json('buttons')->nullable();                  // [{label,url,style}]
            $table->json('stats')->nullable();                    // [{value,label}]
            $table->unsignedInteger('slide_interval')->default(5000); // millisecond
            $table->string('address')->nullable();
            $table->string('map_link', 500)->nullable();
            $table->string('email')->nullable();
            $table->json('phones')->nullable();                   // ["+8801335-075563", ...]
            $table->foreignId('updated_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('banner_settings');
    }
};
