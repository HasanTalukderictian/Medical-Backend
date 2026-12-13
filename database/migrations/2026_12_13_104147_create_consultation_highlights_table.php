<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/** Hero er nicher choto box gula (icon + title + text) */
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('consultation_highlights', function (Blueprint $table) {
            $table->id();
            $table->string('icon', 30)->nullable();
            $table->string('title', 60);
            $table->string('text', 250)->nullable();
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
        Schema::dropIfExists('consultation_highlights');
    }
};
