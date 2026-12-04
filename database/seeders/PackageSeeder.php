<?php

namespace Database\Seeders;

use App\Models\Destination;
use App\Models\Package;
use App\Models\TourCategory;
use App\Support\Media;
use Illuminate\Database\Seeder;

/**
 * Imports the 33 packages from the live site (database/seeders/data/packages.json, produced by
 * docs/reference/tools/extract.py). Homepage order mirrors the live carousels.
 */
class PackageSeeder extends Seeder
{
    /** Live homepage carousel order per category (slug => position). */
    private const HOME_ORDER = [
        'wild-atlantic-way', 'the-full-circle', 'southern-loop', 'short-break-away', 'relaxed-pace', 'live-in-luxury',
        'the-full-circle-2', 'southern-loop-2', 'wild-atlantic-way-2', 'short-break-away-2', 'live-in-luxury-2', 'irelands-spiritual-tour',
        'full-loop-ireland', 'southern-loop-ireland', 'southern-ireland', 'best-of-ireland-south-2', 'irish-legends-tour', 'irish-heritage-and-dromoland-castle',
    ];

    public function run(): void
    {
        $rows = json_decode(file_get_contents(database_path('seeders/data/packages.json')), true);
        $cats = TourCategory::pluck('id', 'slug');
        $ireland = Destination::where('slug', 'ireland')->value('id');

        foreach ($rows as $i => $r) {
            $types = array_values(array_filter($r['tour_types']));
            $primary = $types[0] ?? null;
            $pos = array_search($r['slug'], self::HOME_ORDER, true);
            $validDiscount = $r['was_price'] && $r['price'] && $r['was_price'] > $r['price'];

            $package = Package::updateOrCreate(['slug' => $r['slug']], [
                'tour_category_id' => $cats[$primary] ?? null,
                'destination_id' => $ireland,
                'title' => $r['title'],
                'legacy_wp_id' => $r['wp_id'],
                'nights' => $r['nights'],
                'duration_days' => $r['nights'] ? $r['nights'] + 1 : null,
                'original_price' => $r['was_price'],
                'price' => $r['price'],
                'currency' => 'USD',
                // CONFIRM: inverted "was" prices on the live site are hidden until confirmed
                'show_original_price' => $validDiscount,
                'discount_label' => $validDiscount ? $r['discount_label'] : null,
                'rating' => 5,
                'short_description' => $r['short_description'],
                'description' => $r['short_description'],
                'highlights' => $r['highlights'] ?: null,
                // card bullets come from the category defaults (as on the live homepage)
                'inclusions' => null,
                'what_to_expect' => $r['what_to_expect'] ?: null,
                'overnights' => $r['overnights'] ?: null,
                'card_image' => Media::fromWp($r['card_image']),
                'hero_image' => Media::fromWp($r['hero_image']),
                'itinerary_image' => Media::fromWp($r['itinerary_image']),
                'map_image' => $this->map($r['map_image']),
                'image_alt' => $r['title'].' tour in Ireland',
                'is_published' => true,
                'is_featured' => $pos !== false,
                'sort_order' => $pos !== false ? $pos + 1 : 100 + $i,
            ]);

            $package->categories()->sync(array_values(array_filter(array_map(fn ($t) => $cats[$t] ?? null, $types))));
        }

        \App\Support\PackageDetailsImporter::run();
    }

    /** Map images were hosted on Google Cloud Storage; one pointed at a competitor's site and is dropped. */
    private function map(?string $url): ?string
    {
        if (! $url || ! str_contains($url, 'storage.googleapis.com')) {
            return null;
        }
        $rel = 'images/wp/maps/'.str_replace('/', '_', ltrim(parse_url($url, PHP_URL_PATH), '/'));
        $rel = preg_replace('/\.(jpe?g|png)$/i', '.webp', $rel);

        return is_file(public_path($rel)) ? $rel : null;
    }
}
