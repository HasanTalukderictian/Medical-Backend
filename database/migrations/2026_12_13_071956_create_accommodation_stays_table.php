<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/** "Stay Options" card (Hotel Room, Family Suite ...) */
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('accommodation_stays', function (Blueprint $table) {
            $table->id();
            $table->string('icon', 30)->nullable();
            $table->string('title', 60);
            $table->string('text', 250)->nullable();
            $table->json('features')->nullable();   // ["Very close to hospital", ...]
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
        Schema::dropIfExists('accommodation_stays');
    }
};
