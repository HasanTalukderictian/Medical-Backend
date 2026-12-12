<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Team er manush. type = "leader" (Leadership section) ba "member" (Team grid).
 * Chobi storage/app/public/team e thake, ekhane shudhu path.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('team_members', function (Blueprint $table) {
            $table->id();
            $table->string('type', 10)->default('member');    // leader | member
            $table->string('name', 80);
            $table->string('slug', 100)->unique();
            $table->string('role', 100);                      // padobi
            $table->foreignId('department_id')->nullable()->constrained('team_departments')->nullOnDelete();
            $table->string('city', 80)->nullable();
            $table->text('bio')->nullable();                  // leader
            $table->string('quote', 250)->nullable();         // leader
            $table->json('languages')->nullable();            // ["Bangla","English"]
            $table->string('email', 120)->nullable();
            $table->string('linkedin', 255)->nullable();
            $table->string('photo_path')->nullable();
            $table->unsignedSmallInteger('sort_order')->default(0);
            $table->boolean('is_active')->default(true);
            $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
            $table->foreignId('updated_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();

            $table->index(['type', 'is_active', 'sort_order']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('team_members');
    }
};
