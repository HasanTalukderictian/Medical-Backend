<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('local_guide_bookings', function (Blueprint $table) {
            $table->id();
            $table->string('ref')->unique();
            $table->string('name');
            $table->string('phone');
            $table->string('city')->nullable();
            $table->string('language')->nullable();
            $table->string('plan')->nullable();
            $table->date('date')->nullable();
            $table->string('days')->nullable();
            $table->string('hospital')->nullable();
            $table->boolean('female')->default(false);
            $table->string('guide')->nullable();       // requested guide name
            $table->text('notes')->nullable();
            $table->string('status')->default('new');   // new | confirmed | in_progress | done | cancelled
            $table->text('admin_note')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('local_guide_bookings');
    }
};
