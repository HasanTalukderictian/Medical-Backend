<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/** Partner hospital (website er Hospitals page) */
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('hospitals', function (Blueprint $table) {
            $table->id();
            $table->string('name', 150);
            $table->string('slug', 170)->unique();              // website link: /hospitals/india/apollo-hospitals
            $table->string('country', 30);                     // india | thailand | malaysia | singapore | china
            $table->string('city', 80);
            $table->string('address', 200)->nullable();
            $table->unsignedSmallInteger('beds')->nullable();
            $table->decimal('rating', 2, 1)->nullable();       // 0.0 - 5.0
            $table->unsignedSmallInteger('founded')->nullable(); // "Since 1983"
            $table->text('description')->nullable();
            $table->json('specialties')->nullable();
            $table->json('accreditations')->nullable();
            $table->string('image')->nullable();               // storage/app/public/hospitals/...
            $table->boolean('is_featured')->default(false);
            $table->boolean('is_active')->default(true);
            $table->foreignId('updated_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();
            $table->index(['is_active', 'country']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('hospitals');
    }
};
