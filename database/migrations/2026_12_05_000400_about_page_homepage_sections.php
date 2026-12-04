<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

/**
 * About Us uses the homepage section layouts (client request 2026-12-04). Section content is copied from the homepage so it
 * can then be edited on its own; the story paragraphs stay the About page's. Replaced blocks are hidden, not deleted.
 */
return new class extends Migration
{
    public static function convert(array $about, array $home): array
    {
        $blocks = collect($about['blocks'] ?? []);
        $first = fn (string $type) => $blocks->firstWhere('type', $type);
        $story = $first('story');
        if (! $story || $first('home_why_book') || empty($home['why_book'])) {
            return $about;
        }
        $copy = fn (string $key) => ['type' => 'home_'.$key] + ($home[$key] ?? []);

        $intro = array_merge($copy('why_book'), [
            'eyebrow' => 'Our Story',
            'title' => 'Irish Journeys,',
            'title_highlight' => 'Planned by Locals',
            'paragraphs' => $story['paragraphs'],
            'image' => $story['image'],
            'image_alt' => 'Irish coastline',
        ]);
        $new = array_values(array_filter([
            $first('lp_hero'),
            $first('reviews'),
            $intro,
            $copy('why_choose'),
            $copy('lifetime'),
            $copy('steps'),
            $copy('testimonials'),
            $first('guide'),
        ]));
        $old = $blocks->filter(fn ($b) => in_array($b['type'], ['story', 'why_box', 'testimonials', 'band'], true))
            ->map(fn ($b) => ['hidden' => true] + $b)->values()->all();
        $about['blocks'] = array_merge($new, $old);

        return $about;
    }

    public function up(): void
    {
        $about = DB::table('pages')->where('slug', 'about-us')->first();
        $home = DB::table('pages')->where('slug', 'home')->first();
        if ($about && $home) {
            $content = self::convert(json_decode($about->content, true) ?: [], json_decode($home->content, true) ?: []);
            DB::table('pages')->where('id', $about->id)->update(['content' => json_encode($content, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES)]);
        }
    }

    public function down(): void
    {
        // previous content is in git history
    }
};
