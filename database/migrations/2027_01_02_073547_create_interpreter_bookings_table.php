<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('interpreter_bookings', function (Blueprint $table) {
            $table->id();
            $table->string('ref')->unique();
            $table->string('name');
            $table->string('phone');
            $table->string('from_lang')->nullable();
            $table->string('to_lang')->nullable();
            $table->string('mode')->default('person');   // person | video | phone
            $table->string('city')->nullable();
            $table->string('hospital')->nullable();
            $table->date('date')->nullable();
            $table->string('duration')->nullable();
            $table->boolean('female')->default(false);
            $table->text('notes')->nullable();
            $table->string('status')->default('new');     // new | confirmed | in_progress | done | cancelled
            $table->text('admin_note')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('interpreter_bookings');
    }
};
