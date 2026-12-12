<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Group er company gula (Akashbari Holidays, Resort, Medical ...).
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('sister_concerns', function (Blueprint $table) {
            $table->id();
            $table->string('slug', 60)->unique();          // website e #sc-{slug}
            $table->string('name', 80);
            $table->string('short', 4)->nullable();         // logo na thakle initials
            $table->string('url')->nullable();              // null = website nai
            $table->boolean('is_internal')->default(false); // ei website er nijer page
            $table->string('domain', 80)->nullable();
            $table->string('category', 60);
            $table->string('subtitle', 40)->nullable();     // Group Head / Sister Concern
            $table->string('color', 7)->default('#00924c');
            $table->string('logo_path')->nullable();
            $table->string('image_path')->nullable();
            $table->string('tagline', 120)->nullable();
            $table->string('text', 400);
            $table->json('services')->nullable();
            $table->boolean('is_group_head')->default(false); // orbit er majhkhane
            $table->unsignedSmallInteger('sort_order')->default(0);
            $table->boolean('is_active')->default(true);
            $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
            $table->foreignId('updated_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('sister_concerns');
    }
};
