<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/** Page er nicher tick deya card ("Quick Response", "Free Guidance" ...) */
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('contact_perks', function (Blueprint $table) {
            $table->id();
            $table->string('title', 60);
            $table->string('text', 160)->nullable();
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
        Schema::dropIfExists('contact_perks');
    }
};
