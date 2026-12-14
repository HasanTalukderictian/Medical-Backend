<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/** Website er "Air ambulance request" form theke asha request */
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('air_ambulance_requests', function (Blueprint $table) {
            $table->id();
            $table->string('ref_code', 20)->unique();          // AA-7KQ2XM (patient ke dekhano hoy)
            $table->string('name', 80);
            $table->string('phone', 30);
            $table->string('from_location', 120);
            $table->string('to_location', 120);
            $table->foreignId('service_id')->nullable()->constrained('air_ambulance_services')->nullOnDelete();
            $table->string('service', 50)->nullable();         // service er naam (service muchle o thake)
            $table->string('urgency', 20)->default('emergency'); // emergency | 48h | planned
            $table->text('notes')->nullable();                 // patient condition
            $table->string('status', 20)->default('new');      // new | contacted | completed | cancelled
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
        Schema::dropIfExists('air_ambulance_requests');
    }
};
