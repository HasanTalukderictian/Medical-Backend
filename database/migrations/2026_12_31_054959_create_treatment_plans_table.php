<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('treatment_plans', function (Blueprint $table) {
            $table->id();
            $table->string('ref')->unique();
            $table->string('needs');
            $table->string('country')->nullable();
            $table->string('hospital')->nullable();
            $table->string('doctor')->nullable();
            $table->unsignedBigInteger('est_min')->nullable();
            $table->unsignedBigInteger('est_max')->nullable();
            $table->string('patient_name');
            $table->string('phone');
            $table->string('email')->nullable();
            $table->unsignedSmallInteger('age')->nullable();
            $table->string('travel')->nullable();
            $table->string('contact_by')->default('WhatsApp');
            $table->text('message')->nullable();
            $table->json('reports')->nullable();
            $table->string('status')->default('new');
            $table->text('admin_note')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('treatment_plans');
    }
};
