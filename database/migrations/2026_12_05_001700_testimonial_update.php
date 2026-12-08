<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

/**
 * Client document "Testimonial Update" (2026-12-04): Kortnie Kent's review replaces Lisa Rochell-Kirk's,
 * and the gap in Julian Mchalffey's review is removed. The old review is unpublished, not deleted.
 */
return new class extends Migration
{
    public function up(): void
    {
        $julian = DB::table('testimonials')->where('name', 'Julian Mchalffey')->first();
        if ($julian) {
            DB::table('testimonials')->where('id', $julian->id)
                ->update(['body' => preg_replace('/Our Dream Trip!?\s+We decide/u', 'Our Dream Trip! We decide', $julian->body)]);
        }

        $old = DB::table('testimonials')->where('name', 'LISA ROCHELL-KIRK')->first();
        if (! $old || DB::table('testimonials')->where('name', 'Kortnie Kent')->exists()) {
            return;
        }
        DB::table('testimonials')->insert([
            'name' => 'Kortnie Kent',
            'date_label' => '5 months ago',
            'rating' => 5,
            'body' => '“I’ll keep this short, because no one wants to read a novel of a review. We are very inexperienced world travelers, and without Christy, Colin, and the team at Dream Trips Ireland, our dream of visiting Ireland may never have happened. Ireland is a place I have longed to visit my entire life, and they helped make that dream feel possible from the very beginning.”',
            'avatar' => 'images/wp/2026/12/kortnie-kent.webp',
            'source' => 'google',
            'is_verified' => true,
            'is_published' => true,
            'show_on' => $old->show_on,
            'sort_order' => $old->sort_order,
            'created_at' => now(),
            'updated_at' => now(),
        ]);
        DB::table('testimonials')->where('id', $old->id)->update(['is_published' => false]);
    }

    public function down(): void
    {
    }
};
