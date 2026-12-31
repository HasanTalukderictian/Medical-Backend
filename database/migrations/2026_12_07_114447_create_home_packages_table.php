<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Home page "Treatment Packages" er card gula.
 * Chobi storage/app/public/home-packages e thake, ekhane shudhu path.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('home_packages', function (Blueprint $table) {
            $table->id();
            $table->string('title', 80);
            $table->string('slug', 100)->unique();
            $table->string('estimated_cost', 60)->nullable();
            $table->string('icon', 30)->default('heart');
            $table->string('image_path')->nullable();
            $table->json('items');                            // ["Bypass Surgery", "Angioplasty", ...]
            $table->string('link', 255)->nullable();          // details page (na thakle quote page e jay)
            $table->boolean('is_popular')->default(false);    // "Most Popular" badge
            $table->unsignedSmallInteger('sort_order')->default(0);
            $table->boolean('is_active')->default(true);
            $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
            $table->foreignId('updated_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();

            $table->index(['is_active', 'sort_order']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('home_packages');
    }
};
