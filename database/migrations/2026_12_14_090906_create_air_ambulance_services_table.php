<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/** "Our Services" er card (icon + title + text + choto point) */
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('air_ambulance_services', function (Blueprint $table) {
            $table->id();
            $table->string('icon', 20)->default('plane');
            $table->string('title', 50);
            $table->string('text', 250)->nullable();
            $table->json('features')->nullable();
            $table->unsignedInteger('sort_order')->default(0);
            $table->boolean('is_active')->default(true);
            $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
            $table->foreignId('updated_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();
            $table->index(['is_active', 'sort_order']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('air_ambulance_services');
    }
};
