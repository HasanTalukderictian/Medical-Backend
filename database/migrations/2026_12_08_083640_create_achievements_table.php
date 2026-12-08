<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Home page "Our Achievements" er number card gula (10+ Countries, 75+ Hospitals ...).
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('achievements', function (Blueprint $table) {
            $table->id();
            $table->string('label', 60);                       // "Countries"
            $table->string('slug', 80)->unique();
            $table->string('icon', 30)->default('globe');
            $table->unsignedInteger('value');                  // 10
            $table->string('suffix', 5)->nullable();           // "+" (na dile kichu dekhay na)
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
        Schema::dropIfExists('achievements');
    }
};
