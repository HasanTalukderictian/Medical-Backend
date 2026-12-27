<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('packages', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->string('slug')->unique();
            $table->string('image')->nullable();      // storage path
            $table->string('icon')->default('stetho');
            $table->string('category')->default('general');
            $table->string('color', 20)->default('#689f38');
            $table->unsignedSmallInteger('cost_min')->default(0); // lakh
            $table->unsignedSmallInteger('cost_max')->default(0); // lakh
            $table->unsignedInteger('sort')->default(0);
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('packages');
    }
};
