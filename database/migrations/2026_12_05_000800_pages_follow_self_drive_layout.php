<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

/**
 * Seven pages follow the Self Drive layout (client request 2026-12-04): hero, stats (or trust bar where the page has no
 * figures of its own), intro, packages, call-to-action, why us, reviews, payments, [FAQ], planning section.
 * Sections outside that layout are hidden, not deleted.
 */
return new class extends Migration
{
    private const COACH = ['coach-tours-small-group' => 'Small Group Coach Tours of Ireland', 'coach-tours-large-group' => 'Large Group Coach Tours of Ireland', 'new-coach-tours' => 'Coach Tour Packages in Ireland'];

    private const GROUP = 'the-ultimate-ireland-group-trip-limited-spots-available';

    /** slug => block indexes of [intro, packages (list), cta] in the original content */
    private const PICK = [
        'small-group-tours' => ['intro' => 3, 'packages' => [5], 'cta' => 6],
        'tours-for-women' => ['intro' => 4, 'packages' => [5, 6], 'cta' => 7],
        'tours-for-seniors' => ['intro' => 3, 'packages' => [5, 6], 'cta' => 7],
    ];

    public static function slugs(): array
    {
        return array_merge(array_keys(self::COACH), array_keys(self::PICK), [self::GROUP]);
    }

    public static function convert(string $slug, array $content, array $selfDrive): array
    {
        $old = $content['blocks'] ?? [];
        $sd = collect($selfDrive['blocks'] ?? [])->keyBy('type');
        if (! $old || ! isset($sd['lp_plan']) || in_array('lp_plan', array_column($old, 'type'), true)) {
            return $content;
        }
        $plan = array_merge($sd['lp_plan'], [
            'text' => 'Tell us how you would like to see Ireland and our team will put together your free, no-obligation quote.',
        ]);
        $find = function (string $type, array $skip = []) use ($old) {
            foreach ($old as $i => $b) {
                if ($b['type'] === $type && ! in_array($i, $skip, true)) {
                    return $i;
                }
            }

            return null;
        };
        $used = [];
        $take = function (?int $i) use (&$used, $old) {
            if ($i === null || ! isset($old[$i])) {
                return null;
            }
            $used[] = $i;

            return $old[$i];
        };
        $hero = $take(0);

        if ($slug === self::GROUP) {
            $why = $take(1);
            $split = $take($find('st_split'));
            $countdown = $take($find('st_countdown'));
            $cards = [];
            foreach ($old as $i => $b) {
                if ($b['type'] === 'st_packages') {
                    $used[] = $i;
                    $cards = array_merge($cards, array_values(array_filter($b['cards'], fn ($c) => ! empty($c['package']))));
                }
            }
            $pay = $take($find('st_easy', [1]));
            $faq = $take($find('st_faq'));
            $blocks = [
                $hero,
                ['type' => 'trustbar'],
                $split ? ['type' => 'lp_intro', 'title' => $split['title'], 'paragraphs' => (array) $split['text'], 'image' => $split['image'], 'image_side' => 'left', 'button' => $split['button'], 'modal' => $split['modal']] : null,
                ['type' => 'lp_packages', 'title' => 'Best Packages for Groups of 6 or More', 'text' => 'Your 50% off organizer discount applies to all group tours', 'cards' => $cards, 'modal' => 'quote'],
                $countdown ? ['type' => 'lp_cta', 'title' => $countdown['title'], 'text' => $countdown['subtitle'], 'chips' => [$countdown['badge']], 'primary' => $countdown['button'], 'primary_modal' => 'group', 'secondary' => ''] : null,
                $why ? ['type' => 'lp_why', 'eyebrow' => 'The Dream Trips Difference', 'title' => $why['title'], 'text' => '', 'cards' => $why['cards']] : null,
                $sd['lp_testimonials'] ?? null,
                $pay ? array_merge($sd['lp_payments'], ['title' => $pay['title'], 'text' => '', 'cards' => array_map(
                    fn ($c, $k) => ['icon' => $sd['lp_payments']['cards'][$k % 4]['icon'], 'title' => $c['title'], 'text' => $c['text']],
                    $pay['cards'], array_keys($pay['cards']))]) : null,
                $faq,
                $plan,
            ];
        } else {
            $pick = self::PICK[$slug] ?? null;
            $intro = $take($pick['intro'] ?? $find('lp_intro'));
            if ($intro) {
                $intro['image_side'] = 'left';
                $intro += ['button' => 'Get Free Quote', 'modal' => 'quote'];
            }
            if (isset(self::COACH[$slug])) {
                $hero = array_merge($hero, ['title' => 'Discover the Best', 'title_highlight' => self::COACH[$slug], 'card_note' => 'No credit card. No spam. Just expert route planning.']);
                if (! empty($intro['paragraphs'][0])) {
                    $hero['text'] = $intro['paragraphs'][0];
                    $intro['paragraphs'] = array_slice($intro['paragraphs'], 1);
                }
            }
            $stats = $take($find('lp_stats')) ?? $take($find('trustbar')) ?? ['type' => 'trustbar'];
            $packages = array_map($take, $pick['packages'] ?? [$find('lp_packages')]);
            $blocks = array_merge(
                [$hero, $stats, $intro],
                $packages,
                [$take($pick['cta'] ?? $find('lp_cta')), $take($find('lp_why')), $take($find('lp_testimonials')), $take($find('lp_payments')), $take($find('st_faq')), $plan]
            );
        }

        $hidden = [];
        foreach ($old as $i => $b) {
            if (! in_array($i, $used, true)) {
                $hidden[] = ['hidden' => true] + $b;
            }
        }
        $content['blocks'] = array_merge(array_values(array_filter($blocks)), $hidden);

        return $content;
    }

    public function up(): void
    {
        $sd = json_decode(DB::table('pages')->where('slug', 'self-drive')->value('content') ?? '[]', true) ?: [];
        foreach (DB::table('pages')->whereIn('slug', self::slugs())->get() as $page) {
            $content = self::convert($page->slug, json_decode($page->content ?? '{}', true) ?: [], $sd);
            DB::table('pages')->where('id', $page->id)->update([
                'content' => json_encode($content, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES),
                'template' => 'landing',
            ]);
        }
    }

    public function down(): void
    {
        // previous content is in git history
    }
};
