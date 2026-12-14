<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/** Website er "Request a medicine" form theke asha request (prescription file shoho) */
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('medicine_requests', function (Blueprint $table) {
            $table->id();
            $table->string('ref_code', 20)->unique();          // MED-7KQ2XM (patient ke dekhano hoy)
            $table->string('name', 80);
            $table->string('phone', 30);
            $table->string('email', 120)->nullable();
            $table->string('district', 40);
            $table->string('doctor', 120)->nullable();
            $table->string('urgency', 20)->default('regular'); // regular | urgent
            $table->json('medicines');                         // [{name, qty}]
            $table->json('prescriptions');                     // [{path, name, size, mime}] (private disk)
            $table->text('notes')->nullable();
            $table->string('status', 20)->default('new');      // new | quoted | ordered | delivered | cancelled
            $table->text('admin_note')->nullable();
            $table->string('ip', 45)->nullable();
            $table->foreignId('handled_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();
            $table->index(['status', 'created_at']);
            $table->index('urgency');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('medicine_requests');
    }
};
