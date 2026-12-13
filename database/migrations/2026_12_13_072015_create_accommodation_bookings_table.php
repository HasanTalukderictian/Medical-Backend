<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/** Website er "Accommodation request" form theke asha request */
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('accommodation_bookings', function (Blueprint $table) {
            $table->id();
            $table->string('name', 80);
            $table->string('phone', 30);
            $table->string('city', 100);
            $table->string('stay_type', 60)->nullable();
            $table->date('check_in');
            $table->date('check_out');
            $table->unsignedTinyInteger('guests')->default(1);
            $table->text('notes')->nullable();
            $table->string('status', 20)->default('new');   // new | contacted | booked | closed
            $table->text('admin_note')->nullable();
            $table->string('ip', 45)->nullable();
            $table->foreignId('handled_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();
            $table->index(['status', 'created_at']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('accommodation_bookings');
    }
};
