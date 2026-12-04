<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

/**
 * Same treatment as About Us for the other inner pages (client request 2026-12-04): homepage trust bar under the hero,
 * homepage travel guide carousel, and the icon strips / review summaries hidden (not deleted).
 */
return new class extends Migration
{
    /** slug => whether the travel guide carousel is shown (not on the blog index or the payment page) */
    public const SLUGS = ['testimonial' => true, 'travel-agents' => true, 'faqs' => true, 'contact-us' => true, 'blogs' => false, 'group-payment' => false];

    public static function convert(string $slug, array $content, array $home): array
    {
        if (in_array('home_trust', array_column($content['blocks'] ?? [], 'type'), true)) {
            return $content;
        }
        $copy = fn (string $key) => ['type' => 'home_'.$key] + ($home[$key] ?? []);
        $blocks = [];
        $guided = false;
        foreach ($content['blocks'] ?? [] as $b) {
            $type = $b['type'];
            if ($type === 'lp_hero') {
                unset($b['icons']);
                array_push($blocks, $b, $copy('trust'));
            } elseif ($type === 'guide') {
                array_push($blocks, $copy('blog'), ['hidden' => true] + $b);
                $guided = true;
            } elseif ($type === 'testimonials' && $slug === 'travel-agents') {
                array_push($blocks, $copy('testimonials'), ['hidden' => true] + $b);
            } elseif (in_array($type, ['icon_row', 'band', 'reviews'], true)) {
                $blocks[] = ['hidden' => true] + $b;
            } else {
                $blocks[] = $b;
            }
        }
        if (self::SLUGS[$slug] && ! $guided) {
            $blocks[] = $copy('blog');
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
        foreach (DB::table('pages')->whereIn('slug', array_keys(self::SLUGS))->get() as $page) {
            $content = self::convert($page->slug, json_decode($page->content ?? '{}', true) ?: [], $home);
            DB::table('pages')->where('id', $page->id)->update(['content' => json_encode($content, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES)]);
        }
    }

    public function down(): void
    {
        // previous content is in git history
    }
};
