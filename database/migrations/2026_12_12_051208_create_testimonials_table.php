<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Home page "Testimonials" er review gula.
 * Chobi storage/app/public/testimonials e thake, ekhane shudhu path.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('testimonials', function (Blueprint $table) {
            $table->id();
            $table->string('name', 80);                       // "Maleena Gomez"
            $table->string('slug', 100)->unique();
            $table->string('location', 80)->nullable();       // "Dhaka, Bangladesh"
            $table->string('tag', 50)->nullable();            // "Check-up & surgery"
            $table->unsignedTinyInteger('rating')->default(5); // 1 - 5
            $table->text('text');                             // review er lekha
            $table->string('image_path')->nullable();         // na thakle naam er prothom akkhor dekhay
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
        Schema::dropIfExists('testimonials');
    }
};
