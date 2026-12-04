<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

/**
 * Tours for Women takes the same sections as Large Group Coach Tours, with copy written for the page (client request
 * 2026-12-04). Previous sections are hidden, not deleted. No prices, discounts or figures are claimed in the new copy.
 */
return new class extends Migration
{
    public static function convert(array $women, array $ref): array
    {
        $old = collect($women['blocks'] ?? []);
        $shown = collect($ref['blocks'] ?? [])->reject(fn ($b) => ! empty($b['hidden']))->keyBy('type');
        $hero = $old->firstWhere('type', 'lp_hero');
        if (! $hero || ! isset($shown['lp_intro'], $shown['lp_plan']) || $old->contains('type', 'trustbar')) {
            return $women;
        }
        $slugs = $old->where('type', 'lp_packages')->flatMap(fn ($b) => array_column($b['cards'] ?? [], 'package'))->unique()->values()->all();
        $image = $old->where('type', 'lp_intro')->reject(fn ($b) => empty($b['image']))->first()['image'] ?? $shown['lp_intro']['image'];
        $card = fn (int $k, string $title, string $text) => array_merge($shown['lp_why']['cards'][$k], compact('title', 'text'));
        $pay = fn (int $k, string $title, string $text) => array_merge($shown['lp_payments']['cards'][$k], compact('title', 'text'));

        $new = [
            array_merge($hero, [
                'title' => 'Discover Ireland with',
                'title_highlight' => 'Tours for Women',
                'text' => 'Ireland tours made for women, whether you are traveling solo, with friends, with family or as a group. We plan the details so you can enjoy the journey together.',
                'bullets' => ['Self-drive, chauffeur or coach', 'Itineraries shaped around you', 'Support 7 days a week'],
                'card_note' => 'No credit card. No spam. Just expert route planning.',
            ]),
            $shown['trustbar'],
            array_merge($shown['lp_intro'], [
                'title' => 'Tours for Women in Ireland',
                'paragraphs' => [
                    'Explore coastlines, castles, villages and lively cities at a pace that suits you. Come for a girls’ getaway, a milestone birthday, a family trip or time just for yourself.',
                    'We help with accommodation, transport and sightseeing, so there is less to organize and more time to enjoy traditional music, local food and warm Irish welcomes.',
                ],
                'image' => $image,
                'image_fit' => 'contain',
            ]),
            array_merge($shown['lp_packages'], [
                'title' => 'Women’s Vacation Packages',
                'text' => 'Choose a self-drive, chauffeur-driven or guided coach journey, then let us tailor the details for you and your travel companions.',
                'packages' => $slugs,
                'modal' => 'quote',
            ]),
            array_merge($shown['lp_cta'], [
                'title' => 'Can’t Find the Perfect Women’s Tour?',
                'text' => 'Tell us who is coming, what you love and how you like to travel. We will plan an Ireland itinerary around you.',
            ]),
            array_merge($shown['lp_why'], [
                'title' => 'Why Women Choose Us',
                'text' => 'Thoughtful planning, comfortable travel and a team you can reach while you are away.',
                'cards' => [
                    $card(0, "Support 7 Days\na Week", 'Help is available during your trip whenever you need it.'),
                    $card(1, "Planned Around\nYou", 'Routes and pace shaped around your interests, whether you travel alone or together.'),
                    $card(2, "Comfort &\nPeace of Mind", 'Travel with your arrangements organized before you arrive.'),
                    $card(3, "Local Irish\nKnowledge", 'Insider suggestions for places, food and music you might otherwise miss.'),
                ],
            ]),
            array_merge($shown['lp_testimonials'], ['title' => 'What Our Travelers Say']),
            array_merge($shown['lp_payments'], [
                'text' => 'Booking is straightforward, whether you are paying for yourself or organizing a group of friends.',
                'cards' => [
                    $pay(0, 'No More Payment Headaches', 'Complete your booking online with a simple process.'),
                    $pay(1, "Secure &\nConvenient", 'Pay safely for complete peace of mind.'),
                    $pay(2, 'Pay Separately', 'Travelling as a group? Each woman can pay her own share.'),
                    $pay(3, 'Flexible Payment Options', 'Ask us which payment options suit your booking.'),
                ],
            ]),
            $shown['lp_plan'],
        ];
        $hidden = $old->reject(fn ($b) => $b['type'] === 'lp_hero')->map(fn ($b) => ['hidden' => true] + $b)->values()->all();
        $women['blocks'] = array_merge($new, $hidden);

        return $women;
    }

    public function up(): void
    {
        $read = fn (string $slug) => json_decode(DB::table('pages')->where('slug', $slug)->value('content') ?? '[]', true) ?: [];
        $content = self::convert($read('tours-for-women'), $read('coach-tours-large-group'));
        if ($content) {
            DB::table('pages')->where('slug', 'tours-for-women')->update(['content' => json_encode($content, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES)]);
        }
    }

    public function down(): void
    {
        // previous content is in git history
    }
};
