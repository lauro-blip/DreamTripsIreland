<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

/**
 * Tours for Seniors and the Group Trip page (client request 2026-12-04): the offer band becomes a voucher, and "Why choose"
 * is the homepage "The Dream Trips Difference" section. The previous why block is hidden, not deleted.
 */
return new class extends Migration
{
    public const VOUCHERS = [
        'tours-for-seniors' => ['voucher_kicker' => 'Save up to', 'voucher_value' => '$1,000', 'voucher_label' => 'Senior tours'],
        'the-ultimate-ireland-group-trip-limited-spots-available' => ['voucher_kicker' => 'Organizers get', 'voucher_value' => '50% OFF', 'voucher_label' => 'Groups of 6 or more'],
    ];

    public static function apply(string $slug, array $content, array $home): array
    {
        $blocks = $content['blocks'] ?? [];
        if (! isset(self::VOUCHERS[$slug], $home['why_choose']) || in_array('home_why_choose', array_column($blocks, 'type'), true)) {
            return $content;
        }
        $out = [];
        $hidden = [];
        foreach ($blocks as $b) {
            if (empty($b['hidden']) && $b['type'] === 'lp_cta') {
                $b = array_merge($b, ['voucher' => true], self::VOUCHERS[$slug]);
            }
            if (empty($b['hidden']) && $b['type'] === 'lp_why') {
                $hidden[] = ['hidden' => true] + $b;
                $b = ['type' => 'home_why_choose'] + $home['why_choose'];
            }
            $out[] = $b;
        }
        $content['blocks'] = array_merge($out, $hidden);

        return $content;
    }

    public function up(): void
    {
        $home = json_decode(DB::table('pages')->where('slug', 'home')->value('content') ?? '[]', true) ?: [];
        foreach (DB::table('pages')->whereIn('slug', array_keys(self::VOUCHERS))->get() as $page) {
            $content = self::apply($page->slug, json_decode($page->content ?? '{}', true) ?: [], $home);
            DB::table('pages')->where('id', $page->id)->update(['content' => json_encode($content, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES)]);
        }
    }

    public function down(): void
    {
        // previous content is in git history
    }
};
