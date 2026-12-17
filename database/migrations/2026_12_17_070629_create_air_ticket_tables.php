<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/** Air Ticket page: lekha (ekta row) + popular route + step + website theke asha flight request */
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('air_ticket_settings', function (Blueprint $table) {
            $table->id();
            $table->string('hero_badge', 60)->nullable();
            $table->string('hero_title', 80)->nullable();
            $table->string('hero_highlight', 40)->nullable();
            $table->string('hero_text', 400)->nullable();
            $table->string('float_title', 40)->nullable();
            $table->string('float_text', 60)->nullable();
            $table->string('hero_image')->nullable();          // storage/app/public/air-ticket/...
            $table->json('hero_points')->nullable();
            $table->string('form_title', 60)->nullable();
            $table->json('city_groups')->nullable();           // [{ "country": "India", "cities": ["Delhi"] }]
            $table->string('default_from', 60)->nullable();
            $table->unsignedTinyInteger('max_travelers')->default(6);
            $table->string('routes_label', 40)->nullable();
            $table->string('routes_title', 100)->nullable();
            $table->string('routes_text', 200)->nullable();
            $table->string('steps_label', 40)->nullable();
            $table->string('steps_title', 100)->nullable();
            $table->string('cta_title', 100)->nullable();
            $table->string('cta_text', 200)->nullable();
            $table->foreignId('updated_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();
        });

        Schema::create('air_ticket_routes', function (Blueprint $table) {
            $table->id();
            $table->string('city', 60);
            $table->string('country', 60)->nullable();
            $table->boolean('is_active')->default(true);
            $table->unsignedInteger('sort_order')->default(0);
            $table->timestamps();
            $table->index(['is_active', 'sort_order']);
        });

        Schema::create('air_ticket_steps', function (Blueprint $table) {
            $table->id();
            $table->string('title', 60);
            $table->string('text', 200)->nullable();
            $table->boolean('is_active')->default(true);
            $table->unsignedInteger('sort_order')->default(0);
            $table->timestamps();
            $table->index(['is_active', 'sort_order']);
        });

        Schema::create('air_ticket_requests', function (Blueprint $table) {
            $table->id();
            $table->string('trip', 10)->default('round');      // round | oneway
            $table->string('from_city', 60);
            $table->string('to_city', 60);
            $table->date('depart_date');
            $table->date('return_date')->nullable();
            $table->unsignedTinyInteger('travelers')->default(1);
            $table->boolean('assist')->default(false);          // wheelchair / special assistance
            $table->string('name', 80);
            $table->string('phone', 30);
            $table->string('status', 20)->default('new');       // new | contacted | quoted | booked | cancelled
            $table->text('admin_note')->nullable();
            $table->string('ip', 45)->nullable();
            $table->timestamps();
            $table->index(['status', 'created_at']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('air_ticket_requests');
        Schema::dropIfExists('air_ticket_steps');
        Schema::dropIfExists('air_ticket_routes');
        Schema::dropIfExists('air_ticket_settings');
    }
};
