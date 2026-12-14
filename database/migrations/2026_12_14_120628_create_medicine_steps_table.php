<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/** "How it works" er step (icon + title + text) */
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('medicine_steps', function (Blueprint $table) {
            $table->id();
            $table->string('icon', 20)->default('upload');
            $table->string('title', 50);
            $table->string('text', 200)->nullable();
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
        Schema::dropIfExists('medicine_steps');
    }
};
