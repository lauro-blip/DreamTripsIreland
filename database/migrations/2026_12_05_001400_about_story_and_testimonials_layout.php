<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

/**
 * Client request 2026-12-04: shorter About story with a sharp photo, and the Testimonials page
 * rebuilt from the homepage sections (old sections hidden, not deleted).
 */
return new class extends Migration
{
    public static function convert(string $slug, array $content, array $home): array
    {
        $blocks = $content['blocks'] ?? [];

        if ($slug === 'about-us') {
            foreach ($blocks as &$b) {
                if ($b['type'] === 'home_why_book') {
                    $b['paragraphs'] = [
                        'Dream Trips Ireland began with one frustrating travel experience and a simple idea: visitors deserve to see the real Ireland, with its heritage and hidden gems, not just the postcard stops.',
                        'What started with small group tours is still personal today. From the Wild Atlantic Way to the streets of Dublin, we plan each trip around your interests and pace, pairing well-known landmarks with places you might never find on your own.',
                    ];
                    $b['image'] = 'images/wp/2026/05/giants-causeway-6a01d3f727380-1.webp';
                    $b['image_alt'] = "Basalt columns at the Giant's Causeway";
                }
            }
            unset($b);
        }

        if ($slug === 'testimonial' && ! in_array('lp_cta', array_column($blocks, 'type'), true)) {
            $copy = fn (string $key) => ['type' => 'home_'.$key] + ($home[$key] ?? []);
            $new = [];
            foreach ($blocks as $b) {
                if ($b['type'] === 'testimonials') {
                    array_push($new, ['placement' => 'testimonials'] + $copy('testimonials'), $copy('why_choose'), $copy('steps'), ['hidden' => true] + $b);
                } elseif ($b['type'] === 'rich') {
                    array_push($new, [
                        'type' => 'lp_cta',
                        'title' => "Ready to Start\nYour Irish Story?",
                        'text' => 'Tell us your dates, interests and budget, and we will shape a trip around you.',
                        'primary' => 'Get Free Quote',
                        'secondary' => 'Ask a Question',
                    ], ['hidden' => true] + $b);
                } else {
                    $new[] = $b;
                }
            }
            $blocks = $new;
        }
        $content['blocks'] = $blocks;

        return $content;
    }

    public function up(): void
    {
        $home = json_decode(DB::table('pages')->where('slug', 'home')->value('content') ?? '[]', true) ?: [];
        if (! $home) {
            return;
        }
        foreach (DB::table('pages')->whereIn('slug', ['about-us', 'testimonial'])->get() as $page) {
            $content = self::convert($page->slug, json_decode($page->content ?? '{}', true) ?: [], $home);
            DB::table('pages')->where('id', $page->id)->update(['content' => json_encode($content, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES)]);
        }
    }

    public function down(): void
    {
        // content change only; earlier versions stay in the hidden blocks
    }
};
