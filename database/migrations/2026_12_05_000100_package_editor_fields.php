<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/** Extra package fields the editors asked for (badge, social proof line, review link) and richer itinerary days (sub-title, content, two images). */
return new class extends Migration
{
    public function up(): void
    {
        Schema::table('packages', function (Blueprint $t) {
            $t->string('badge', 40)->nullable()->after('discount_label');
            $t->string('people_booked', 120)->nullable()->after('badge');
            $t->string('scarcity', 160)->nullable()->after('people_booked');
            $t->string('reviews_text', 120)->nullable()->after('scarcity');
            $t->string('review_link', 255)->nullable()->after('reviews_text');
        });
        Schema::table('package_itinerary_days', function (Blueprint $t) {
            $t->string('content_title', 190)->nullable()->after('title');
            $t->string('image_one', 255)->nullable()->after('overnight');
            $t->string('image_two', 255)->nullable()->after('image_one');
            $t->boolean('is_show_first')->default(false)->after('image_two');
        });
    }

    public function down(): void
    {
        Schema::table('package_itinerary_days', fn (Blueprint $t) => $t->dropColumn(['content_title', 'image_one', 'image_two', 'is_show_first']));
        Schema::table('packages', fn (Blueprint $t) => $t->dropColumn(['badge', 'people_booked', 'scarcity', 'reviews_text', 'review_link']));
    }
};
