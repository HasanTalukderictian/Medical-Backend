<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/** Events page: camp, seminar, webinar, hospital visit, expo */
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('events', function (Blueprint $table) {
            $table->id();
            $table->string('title', 120);
            $table->string('type', 40);                         // Health Camp | Seminar | Webinar ...
            $table->string('mode', 20)->default('In-person');   // In-person | Online
            $table->dateTime('start_at');
            $table->dateTime('end_at');
            $table->string('location', 150);
            $table->string('city', 60)->nullable();             // "Cities covered" card (Online e lage na)
            $table->string('description', 600);
            $table->string('image')->nullable();                // storage/app/public/events/...
            $table->string('host', 80)->nullable();
            $table->string('fee', 40)->nullable();              // "Free" ba "BDT 500"
            $table->unsignedInteger('seats')->nullable();
            $table->unsignedInteger('booked')->nullable();
            $table->unsignedInteger('attended')->nullable();
            $table->string('link')->nullable();                 // Online event er Zoom / Meet link
            $table->json('agenda')->nullable();                 // ["...", "..."]
            $table->boolean('is_active')->default(true);
            $table->foreignId('updated_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();
            $table->index(['is_active', 'start_at']);
            $table->index('end_at');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('events');
    }
};
