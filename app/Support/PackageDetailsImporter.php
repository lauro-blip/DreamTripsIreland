<?php

namespace App\Support;

use App\Http\Controllers\Admin\ResourceController;
use App\Models\Destination;
use App\Models\Package;
use App\Models\TourCategory;

/**
 * Copies package details exported from WordPress (database/seeders/data/package-details.json).
 * It only fills what is empty: edited values are never overwritten, and itinerary days are
 * added only to packages that have none.
 */
class PackageDetailsImporter
{
    public static function run(): void
    {
        if (! Package::query()->exists()) {
            return;
        }
        $rows = json_decode(file_get_contents(database_path('seeders/data/package-details.json')), true);

        foreach ($rows as $slug => $row) {
            $package = Package::where('slug', $slug)->first() ?? self::create($slug, $row);

            $fill = [
                'badge' => $row['badge'],
                'inclusions_detail' => $row['includes'] ?: null,
                'highlights' => $row['highlights'] ?: null,
                'overnights' => array_map(fn ($o) => self::overnight($o), $row['overnights']) ?: null,
                'short_description' => $row['short_description'] ?: null,
                'map_image' => self::image($row['map']),
                'card_image' => self::image($row['card_image']),
                'hero_image' => self::image($row['hero_image']),
            ];
            foreach ($fill as $field => $value) {
                if (blank($package->{$field}) && filled($value)) {
                    $package->{$field} = $value;
                }
            }
            $package->save();

            if ($package->itineraryDays()->exists()) {
                continue;
            }
            foreach ($row['days'] as $n => $day) {
                $package->itineraryDays()->create([
                    'day_number' => $n + 1,
                    'day_label' => $day['label'] !== (string) ($n + 1) ? ($day['label'] ?: null) : null,
                    'title' => $day['title'],
                    'content_title' => $day['content_title'] ?: null,
                    'description' => self::html($day['description']),
                    'image_one' => self::image($day['image_one']),
                    'image_two' => self::image($day['image_two']),
                    'is_show_first' => $day['is_show_first'],
                ]);
            }
        }
    }

    private static function create(string $slug, array $row): Package
    {
        $category = TourCategory::whereIn('slug', $row['tour_types'])->first();
        $package = Package::create([
            'slug' => $slug,
            'title' => $row['title'],
            'tour_category_id' => $category?->id,
            'destination_id' => Destination::where('slug', 'ireland')->value('id'),
            'duration_days' => count($row['days']) ?: null,
            'nights' => count($row['days']) ? count($row['days']) - 1 : null,
            'price' => $row['price'],
            'original_price' => $row['was'],
            'show_original_price' => $row['was'] > $row['price'],
            'currency' => 'USD',
            'rating' => 5,
            'image_alt' => $row['title'].' tour in Ireland',
            'is_published' => true,
            'sort_order' => (int) Package::max('sort_order') + 1,
        ]);
        if ($category) {
            $package->categories()->sync([$category->id]);
        }

        return $package;
    }

    /** "Cavan | 1 night" → place and nights; anything else is kept as written. */
    private static function overnight(string $text): array
    {
        return preg_match('/^(.*?)\s*\|\s*(\d+)\s*nights?$/i', $text, $m)
            ? ['place' => $m[1], 'nights' => $m[2]]
            : ['place' => $text, 'nights' => null];
    }

    private static function image(?string $url): ?string
    {
        if (! $url) {
            return null;
        }
        $path = str_contains($url, '/wp-content/uploads/') ? Media::fromWp($url) : null;

        return $path && is_file(public_path($path)) ? $path : null;
    }

    /** WordPress stores loose text with blank lines between paragraphs; wrap it and strip unsafe markup. */
    private static function html(string $raw): ?string
    {
        $text = preg_replace('#</?(div|span)[^>]*>#i', "\n", str_replace(["\r\n", '&nbsp;'], ["\n", ' '], $raw));
        $text = preg_replace('#<(/?)(p|ul|ol|li|h2|strong|b|em)\b[^>]*>#i', '<$1$2>', $text);
        $text = preg_replace('#(<(?:ul|ol|h2|p)>.*?</(?:ul|ol|h2|p)>)#s', "\n\n$1\n\n", $text);
        $out = '';
        foreach (preg_split('/\n\s*\n/', trim($text)) as $block) {
            $block = trim($block);
            if ($block !== '') {
                $out .= preg_match('#^<(ul|ol|h2|p)>#', $block) ? $block : '<p>'.$block.'</p>';
            }
        }

        return app(ResourceController::class)->sanitizeHtmlPublic($out) ?: null;
    }
}
