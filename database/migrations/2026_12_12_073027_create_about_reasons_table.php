<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * "Why Choose Us" card gula.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('about_reasons', function (Blueprint $table) {
            $table->id();
            $table->string('icon', 20)->default('shield');
            $table->string('title', 60);
            $table->string('text', 220);
            $table->unsignedSmallInteger('sort_order')->default(0);
            $table->boolean('is_active')->default(true);
            $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
            $table->foreignId('updated_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('about_reasons');
    }
};
