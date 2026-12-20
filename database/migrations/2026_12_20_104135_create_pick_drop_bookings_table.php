<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/** Website er Pick & Drop "Book your ride" form er booking */
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('pick_drop_bookings', function (Blueprint $table) {
            $table->id();
            $table->string('ref_code', 20)->nullable()->unique();  // PD-00001
            $table->string('trip', 10)->default('pickup');          // pickup | drop | round
            $table->string('name', 80);
            $table->string('phone', 30);
            $table->string('city', 60);                              // "Chennai (MAA)"
            $table->string('flight', 20)->nullable();
            $table->date('travel_date');
            $table->string('travel_time', 5);                        // 14:30
            $table->string('place', 160)->nullable();                // hospital / hotel
            $table->unsignedTinyInteger('passengers')->default(1);
            $table->string('vehicle', 40);
            $table->boolean('wheelchair')->default(false);

            // Admin
            $table->string('status', 20)->default('new');            // new | confirmed | assigned | completed | cancelled
            $table->string('driver_name', 80)->nullable();
            $table->string('driver_phone', 30)->nullable();
            $table->decimal('fare', 10, 2)->nullable();               // USD
            $table->text('admin_note')->nullable();
            $table->foreignId('handled_by')->nullable()->constrained('users')->nullOnDelete();

            $table->string('ip', 45)->nullable();
            $table->timestamps();

            $table->index(['status', 'created_at']);
            $table->index('travel_date');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('pick_drop_bookings');
    }
};
