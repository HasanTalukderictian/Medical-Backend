<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/** Website er Pick & Drop page er lekha (ekta row) */
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('pick_drop_pages', function (Blueprint $table) {
            $table->id();
            $table->json('content')->nullable();          // hero, contact, stats, steps, services, cta, cities, vehicles
            $table->string('hero_image')->nullable();     // storage/app/public/pick-drop/...
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('pick_drop_pages');
    }
};
