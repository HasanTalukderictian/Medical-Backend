<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/** Website er "Book your appointment" form theke asha booking */
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('doctor_appointments', function (Blueprint $table) {
            $table->id();
            $table->string('ref_code', 20)->unique();          // DA-7KQ2XM (patient ke dekhano hoy)
            $table->string('type', 20);                        // in-person | online
            $table->string('specialty', 60);
            $table->string('country', 60)->nullable();         // shudhu in-person e
            $table->date('preferred_date');
            $table->string('name', 80);
            $table->unsignedTinyInteger('age')->nullable();
            $table->string('phone', 30);
            $table->string('email', 120)->nullable();
            $table->text('notes')->nullable();                 // health concern
            $table->string('status', 20)->default('new');      // new | confirmed | completed | cancelled
            $table->text('admin_note')->nullable();
            $table->string('ip', 45)->nullable();
            $table->foreignId('handled_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();
            $table->index(['status', 'created_at']);
            $table->index('preferred_date');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('doctor_appointments');
    }
};
