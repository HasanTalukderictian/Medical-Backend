<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/** Hospital details page er field (about, highlights, treatments, facilities, gallery, reviews) */
return new class extends Migration
{
    public function up(): void
    {
        Schema::table('hospitals', function (Blueprint $table) {
            $table->text('about')->nullable()->after('description');           // paragraph gula faka line diye alada
            $table->json('highlights')->nullable()->after('about');            // ["JCI accredited since 2005", ...]
            $table->json('treatments')->nullable()->after('highlights');       // [{"name":"Bypass surgery","stay":"7-10 days"}]
            $table->json('facilities')->nullable()->after('treatments');       // ["International patient lounge", ...]
            $table->json('gallery')->nullable()->after('image');               // storage path er list
            $table->unsignedInteger('reviews')->nullable()->after('rating');   // "(2,400 reviews)"
        });
    }

    public function down(): void
    {
        Schema::table('hospitals', function (Blueprint $table) {
            $table->dropColumn(['about', 'highlights', 'treatments', 'facilities', 'gallery', 'reviews']);
        });
    }
};
