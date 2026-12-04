<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

/** Inner-page intro sections: two-line titles (second line accented) and a photo that suits the page (client request 2026-12-04). */
return new class extends Migration
{
    /** slug => [old title => [new title, new image or null to keep]] */
    public static function changes(): array
    {
        return [
            'self-drive' => ['Self Drive Package Ideas' => ["Self-Drive Ireland\nPackage Ideas", null]],
            'private-escorted' => ['Chauffeur-Driven Package Ideas' => ["Chauffeur-Driven\nPackage Ideas", null]],
            'coach-tours' => [
                'Coach Tour Package Ideas' => ["Coach Tour\nPackage Ideas", 'images/wp/2026/06/coach.webp'],
                'Enjoy Our Coach Tours With Round-The-Clock Back Up' => ["Enjoy Our Coach Tours\nWith Round-the-Clock Back Up", 'images/wp/2026/05/day-1-dublin-2-69dca34b2b209.webp'],
            ],
            'coach-tours-small-group' => ['Small Group Coach Tours of Ireland' => ["Small Group\nCoach Tours of Ireland", 'images/wp/2026/06/Small-Group-Escorted.webp']],
            'coach-tours-large-group' => ['Large Group Coach Tours of Ireland' => ["Large Group\nCoach Tours of Ireland", 'images/wp/2026/06/hero-group-tour.webp']],
            'new-coach-tours' => ["Dream Trips Ireland\nCoach Tour Packages" => ["Dream Trips Ireland\nCoach Tour Packages", 'images/wp/2026/06/coach1-scaled-1.webp']],
            'small-group-tours' => ['Premium Small Group Escapes & Escorted Journeys' => ["Premium Small Group\nEscapes & Escorted Journeys", null]],
            'group-tours' => [
                'Ireland Group Tours Designed By Local Experts' => ["Ireland Group Tours\nDesigned by Local Experts", 'images/wp/2026/05/giants-causeway-6a01c9211263e-scaled-2.webp'],
                'Our Most Popular Ireland Group Journeys' => ["Our Most Popular\nIreland Group Journeys", null],
                'What Makes Our Group Tours So Easy' => ["What Makes Our\nGroup Tours So Easy", null],
                'With Dream Trips Ireland' => ["Travel With\nDream Trips Ireland", null],
            ],
            'the-ultimate-ireland-group-trip-limited-spots-available' => ['Get Our Exclusive Group Deals' => ["Get Our\nExclusive Group Deals", null]],
            'tours-for-seniors' => ['GET OUR EXCLUSIVE SENIOR TRAVEL DEALS' => ["Get Our Exclusive\nSenior Travel Deals", null]],
            'tours-for-women' => ['Tours for Women in Ireland' => ["Tours for Women\nin Ireland", 'images/wp/2025/05/inisheer-island-co-social-media-1-680f65b12caff.webp']],
        ];
    }

    public static function apply(string $slug, array $content): array
    {
        foreach ($content['blocks'] ?? [] as $i => $b) {
            $to = self::changes()[$slug][$b['title'] ?? ''] ?? null;
            if ($b['type'] !== 'lp_intro' || ! empty($b['hidden']) || ! $to) {
                continue;
            }
            $content['blocks'][$i]['title'] = $to[0];
            if ($to[1]) {
                $content['blocks'][$i]['image'] = $to[1];
                unset($content['blocks'][$i]['image_fit']);
            }
        }

        return $content;
    }

    public function up(): void
    {
        foreach (DB::table('pages')->whereIn('slug', array_keys(self::changes()))->get() as $page) {
            $content = self::apply($page->slug, json_decode($page->content ?? '{}', true) ?: []);
            DB::table('pages')->where('id', $page->id)->update(['content' => json_encode($content, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES)]);
        }
    }

    public function down(): void
    {
        // previous content is in git history
    }
};
