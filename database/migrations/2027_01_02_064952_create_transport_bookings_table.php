<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('transport_bookings', function (Blueprint $table) {
            $table->id();
            $table->string('ref')->unique();
            $table->string('trip')->default('airport');   // airport | hospital | discharge | other
            $table->string('patient');
            $table->string('phone');
            $table->string('city')->nullable();
            $table->string('hospital')->nullable();
            $table->string('pickup');
            $table->string('drop');
            $table->date('date')->nullable();
            $table->string('time')->nullable();
            $table->string('flight')->nullable();
            $table->string('mobility')->default('walk');   // walk | wheelchair | stretcher
            $table->string('vehicle')->default('sedan');   // sedan | suv | van | ambulance
            $table->unsignedTinyInteger('companions')->default(1);
            $table->text('notes')->nullable();
            $table->string('status')->default('new');      // new | confirmed | in_progress | done | cancelled
            $table->text('admin_note')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('transport_bookings');
    }
};
