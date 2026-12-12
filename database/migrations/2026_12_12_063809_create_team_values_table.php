<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Team page er "What every team member promises" card gula.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('team_values', function (Blueprint $table) {
            $table->id();
            $table->string('icon', 20)->default('heart');
            $table->string('title', 60);
            $table->string('text', 200);
            $table->unsignedSmallInteger('sort_order')->default(0);
            $table->boolean('is_active')->default(true);
            $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
            $table->foreignId('updated_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('team_values');
    }
};
