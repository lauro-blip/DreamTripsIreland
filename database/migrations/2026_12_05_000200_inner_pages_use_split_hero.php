<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

/**
 * Inner pages whose hero differed from Self Drive now use the same split hero (copy on the left, quiz card on the right;
 * client request 2026-12-04). Only the first block is converted, from its own stored text and images, so admin edits are kept.
 */
return new class extends Migration
{
    public const SLUGS = [
        'about-us', 'blogs', 'contact-us', 'faqs', 'group-payment', 'testimonial', 'travel-agents',
        'solo-tours', 'the-ultimate-ireland-group-trip-limited-spots-available',
        'coach-tours-small-group', 'coach-tours-large-group', 'new-coach-tours',
    ];

    public static function convert(array $content): array
    {
        $b = $content['blocks'][0] ?? null;
        if (! $b || ! in_array($b['type'], ['hero', 'st_hero', 'home_hero'], true)) {
            return $content;
        }
        $new = [
            'type' => 'lp_hero', 'badge' => $b['badge'] ?? '', 'title' => $b['title'] ?? '', 'title_highlight' => $b['title_highlight'] ?? '',
            'text' => '', 'bullets' => [], 'card_title' => 'Explore 100s of Deals Today', 'card_note' => '',
            'image' => ($b['image'] ?? '') ?: 'images/wp/2026/06/moher.webp',
        ];
        if ($b['type'] === 'st_hero') {
            // split a long title at the dash, or before the brand name, so the second part takes the highlight colour
            foreach ([' – ', ' With '] as $sep) {
                if (str_contains($new['title'], $sep)) {
                    [$first, $rest] = explode($sep, $new['title'], 2);
                    $new['title'] = $first.($sep === ' With ' ? ' With' : '');
                    $new['title_highlight'] = $rest;
                    break;
                }
            }
            $name = $b['quote']['name'] ?? '';
            $sub = $b['subtitle'] ?? '';
            $new['text'] = ($name !== '' && str_contains($sub, $name)) ? '' : $sub; // a subtitle that only repeats the reviewer is dropped
            $new['quote'] = $b['quote'] ?? [];
            $new['countdown'] = (bool) ($b['countdown'] ?? false);
            $new['deadline'] = $b['deadline'] ?? null;
            $new['card_title'] = ($b['survey_title'] ?? '') ?: $new['card_title'];
            $new['card_note'] = $b['survey_subtitle'] ?? '';
        }
        if ($b['type'] === 'home_hero') {
            $new['card_title'] = ($b['subtitle'] ?? '') ?: $new['card_title'];
            unset($content['header']); // solid menu bar, as on Self Drive
        }
        if (! empty($b['icons'])) {
            $new['icons'] = $b['icons'];
        }
        $content['blocks'][0] = $new;

        return $content;
    }

    public function up(): void
    {
        foreach (DB::table('pages')->whereIn('slug', self::SLUGS)->get() as $page) {
            $content = json_decode($page->content ?? '{}', true) ?: [];
            DB::table('pages')->where('id', $page->id)->update(['content' => json_encode(self::convert($content), JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES)]);
        }
    }

    public function down(): void
    {
        // previous content is in git history
    }
};
