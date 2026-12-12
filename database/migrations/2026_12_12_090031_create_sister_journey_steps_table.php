<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * "How our companies work together" er step gula.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('sister_journey_steps', function (Blueprint $table) {
            $table->id();
            $table->string('icon', 20)->default('heart');
            $table->string('title', 60);
            $table->string('by_text', 80)->nullable();
            $table->string('text', 160);
            $table->unsignedSmallInteger('sort_order')->default(0);
            $table->boolean('is_active')->default(true);
            $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
            $table->foreignId('updated_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('sister_journey_steps');
    }
};
