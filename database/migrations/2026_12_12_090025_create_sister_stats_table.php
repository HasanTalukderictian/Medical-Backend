<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Sister Concern page er number gula (10+ Years, 50K+ customers ...).
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('sister_stats', function (Blueprint $table) {
            $table->id();
            $table->unsignedInteger('value')->default(0);
            $table->string('suffix', 5)->nullable();
            $table->string('label', 40);
            $table->boolean('auto_count')->default(false); // true = company er shonkha nije gune
            $table->unsignedSmallInteger('sort_order')->default(0);
            $table->boolean('is_active')->default(true);
            $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
            $table->foreignId('updated_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('sister_stats');
    }
};
