<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/** Website er contact form theke asha message */
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('contact_messages', function (Blueprint $table) {
            $table->id();
            $table->string('ref_code', 20)->unique();      // CON-7KQ2XM
            $table->string('name', 80);
            $table->string('phone', 30);
            $table->string('email', 120)->nullable();
            $table->string('subject', 60)->nullable();
            $table->text('message');
            $table->string('status', 20)->default('new');  // new | replied | closed
            $table->text('admin_note')->nullable();
            $table->string('ip', 45)->nullable();
            $table->foreignId('handled_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();
            $table->index(['status', 'created_at']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('contact_messages');
    }
};
