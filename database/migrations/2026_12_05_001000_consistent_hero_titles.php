<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

/** Every inner-page hero title is two lines: white lead, then the accented subject (client request 2026-12-04). */
return new class extends Migration
{
    public static function titles(): array
    {
        $value = fn (string $subject) => ['Discover the Best Value', $subject];

        return [
            'self-drive' => $value('Self-Drive Tours in Ireland'),
            'private-escorted' => $value('Chauffeur Tours in Ireland'),
            'coach-tours' => $value('Coach Tours in Ireland'),
            'coach-tours-small-group' => $value('Small Group Coach Tours'),
            'coach-tours-large-group' => $value('Large Group Coach Tours'),
            'new-coach-tours' => $value('New Coach Tours in Ireland'),
            'small-group-tours' => $value('Small Group Tours in Ireland'),
            'group-tours' => $value('Group Tours in Ireland'),
            'the-ultimate-ireland-group-trip-limited-spots-available' => $value('Group Trips in Ireland'),
            'tours-for-women' => $value('Women’s Tours in Ireland'),
            'tours-for-seniors' => $value('Senior Tours in Ireland'),
            'solo-tours' => $value('Solo Tours in Ireland'),
            'about-us' => ['Get to Know', 'Dream Trips Ireland'],
            'travel-agents' => ['Meet the Team', 'Behind Your Trip'],
            'testimonial' => ['Real Stories', 'From Our Travelers'],
            'faqs' => ['Your Questions', 'Answered Here'],
            'contact-us' => ['Get in Touch', 'With Our Ireland Experts'],
            'blogs' => ['Explore Our', 'Ireland Travel Guide'],
            'group-payment' => ['Pay for Your', 'Group Trip Online'],
        ];
    }

    public static function fill(string $slug, array $content): array
    {
        foreach ($content['blocks'] ?? [] as $i => $b) {
            if ($b['type'] === 'lp_hero' && isset(self::titles()[$slug])) {
                [$content['blocks'][$i]['title'], $content['blocks'][$i]['title_highlight']] = self::titles()[$slug];
                break;
            }
        }

        return $content;
    }

    public function up(): void
    {
        foreach (DB::table('pages')->whereIn('slug', array_keys(self::titles()))->get() as $page) {
            $content = self::fill($page->slug, json_decode($page->content ?? '{}', true) ?: []);
            DB::table('pages')->where('id', $page->id)->update(['content' => json_encode($content, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES)]);
        }
    }

    public function down(): void
    {
        // previous content is in git history
    }
};
