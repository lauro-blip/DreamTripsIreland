<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

/**
 * About Us (client request 2026-12-04): the safety/guides/offers strip and review summary make way for the homepage
 * trust bar, and the travel guide cards for the homepage "Explore Our Travel Guide" carousel.
 */
return new class extends Migration
{
    public static function convert(array $about, array $home): array
    {
        $blocks = [];
        foreach ($about['blocks'] ?? [] as $b) {
            if ($b['type'] === 'lp_hero') {
                unset($b['icons']);
                $blocks[] = $b;
                $blocks[] = ['type' => 'home_trust'] + ($home['trust'] ?? []);
            } elseif ($b['type'] === 'guide') {
                $blocks[] = ['type' => 'home_blog'] + ($home['blog'] ?? []);
            } elseif ($b['type'] !== 'reviews') {
                $blocks[] = $b;
            }
        }
        $about['blocks'] = $blocks;

        return $about;
    }

    public function up(): void
    {
        $about = DB::table('pages')->where('slug', 'about-us')->first();
        $home = DB::table('pages')->where('slug', 'home')->first();
        if ($about && $home && ! str_contains($about->content, '"home_trust"')) {
            $content = self::convert(json_decode($about->content, true) ?: [], json_decode($home->content, true) ?: []);
            DB::table('pages')->where('id', $about->id)->update(['content' => json_encode($content, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES)]);
        }
    }

    public function down(): void
    {
        // previous content is in git history
    }
};
