<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

/** Small labels above homepage headings (client request 2026-12-04). Editable in Admin > Pages; blank hides them. */
return new class extends Migration
{
    private const LABELS = [
        'experience' => 'Travel your way', 'featured' => 'Handpicked itineraries',
        'testimonials' => 'Traveler stories', 'faq' => 'Good to know', 'blog' => 'Plan your trip',
    ];

    public function up(): void
    {
        $page = DB::table('pages')->where('slug', 'home')->first();
        if (! $page) {
            return;
        }
        $content = json_decode($page->content ?? '{}', true) ?: [];
        foreach (self::LABELS as $key => $label) {
            if (isset($content[$key]) && ! array_key_exists('eyebrow', $content[$key])) {
                $content[$key] = ['eyebrow' => $label] + $content[$key];
            }
        }
        DB::table('pages')->where('id', $page->id)->update(['content' => json_encode($content, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES)]);
    }

    public function down(): void
    {
    }
};
