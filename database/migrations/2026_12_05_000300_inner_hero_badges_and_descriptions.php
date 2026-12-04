<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

/**
 * Badge, one-line description and three short points for the inner-page heroes that had none (client request 2026-12-04).
 * Only empty fields are filled, so anything already written in the admin is kept. Wording reuses claims already on the site
 * (listed in docs/reference/CONTENT_TO_CONFIRM.md for sign-off).
 */
return new class extends Migration
{
    private const BADGE = 'Ireland’s Top-Rated Tour Experts';

    private const SUPPORT = 'Support 7 days a week';

    public static function copy(): array
    {
        $coach = ['Expert local guide', 'Coach transport & luggage service', self::SUPPORT];

        return [
            'about-us' => ['An Irish travel team planning tailor-made trips across Ireland.', ['Irish-owned since 2010', '100% customizable itineraries', self::SUPPORT]],
            'blogs' => ['Ideas and tips to help you plan your trip to Ireland.', ['Destination ideas', 'Travel planning tips', 'Itinerary inspiration']],
            'contact-us' => ['Talk to our Ireland experts about your trip.', ['Call or email us', 'Free, no-obligation quote', self::SUPPORT]],
            'faqs' => ['Quick answers about booking and planning your Ireland tour.', ['Booking and payment questions', 'Customizing your itinerary', 'Still unsure? Ask our team']],
            'group-payment' => ['Make a payment toward your group trip.', ['Pay toward your group booking', 'Questions? Our team can help', self::SUPPORT]],
            'testimonial' => ['See what travelers say about their trips with us.', ['Stories from past travelers', 'Self-drive, chauffeur and coach trips', 'Start planning your own']],
            'travel-agents' => ['Meet the people who plan your Ireland trip.', ['Irish-owned since 2010', 'Local insider knowledge', self::SUPPORT]],
            'solo-tours' => ['Your Journey. Your Way.', ['Tailor-made solo itineraries', 'From quiet escapes to culture', self::SUPPORT]],
            'the-ultimate-ireland-group-trip-limited-spots-available' => ['Explore Ireland with friends, family or your own group.', ['Planned for you, start to finish', 'Offers for group organizers', self::SUPPORT]],
            'coach-tours-small-group' => ['Guided coach tours of Ireland in a smaller group.', $coach],
            'coach-tours-large-group' => ['Guided coach tours of Ireland for larger groups.', $coach],
            'new-coach-tours' => ['Guided coach tours of Ireland’s highlights.', $coach],
        ];
    }

    public static function fill(string $slug, array $content): array
    {
        $b = $content['blocks'][0] ?? null;
        if (! $b || $b['type'] !== 'lp_hero' || ! isset(self::copy()[$slug])) {
            return $content;
        }
        [$text, $bullets] = self::copy()[$slug];
        if (empty($b['badge']) && empty($b['review_badge'])) {
            $b['badge'] = self::BADGE;
        }
        if (empty($b['text'])) {
            $b['text'] = $text;
        }
        if (empty($b['bullets'])) {
            $b['bullets'] = $bullets;
        }
        $content['blocks'][0] = $b;

        return $content;
    }

    public function up(): void
    {
        foreach (DB::table('pages')->whereIn('slug', array_keys(self::copy()))->get() as $page) {
            $content = json_decode($page->content ?? '{}', true) ?: [];
            DB::table('pages')->where('id', $page->id)->update(['content' => json_encode(self::fill($page->slug, $content), JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES)]);
        }
    }

    public function down(): void
    {
        // previous content is in git history
    }
};
