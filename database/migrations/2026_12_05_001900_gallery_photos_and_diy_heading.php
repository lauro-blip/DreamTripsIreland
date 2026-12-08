<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

/** New "Discover the Best of Ireland" photos and "Hours of Planning" heading (client documents, 2026-12-04). */
return new class extends Migration
{
    private const PHOTOS = [
        'Cliffs of Moher' => 'cliffs-of-moher',
        'Wild Atlantic Way' => 'wild-atlantic-way',
        "Giant's Causeway" => 'giants-causeway',
        'Ring of Kerry' => 'ring-of-kerry',
        'Loughcrew Cairns' => 'loughcrew-cairns',
    ];

    public function up(): void
    {
        foreach (DB::table('pages')->get(['id', 'content']) as $page) {
            $content = json_decode($page->content ?? '', true);
            if (! is_array($content)) {
                continue;
            }
            $new = $this->walk($content);
            if ($new !== $content) {
                DB::table('pages')->where('id', $page->id)->update(['content' => json_encode($new, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES)]);
            }
        }
    }

    public function down(): void
    {
    }

    private function walk(array $node): array
    {
        $title = $node['title'] ?? null;

        // only the homepage gallery tiles name a region; other pages' tiles leave it empty
        if (! empty($node['region']) && isset($node['image'], self::PHOTOS[$title])) {
            $node['image'] = 'images/wp/2026/12/gallery-'.self::PHOTOS[$title].'.webp';
        }
        if ($title === 'Expert Planning' && str_starts_with((string) ($node['text'] ?? ''), 'Hours spent')) {
            $node['title'] = 'Hours of Planning';
        }
        foreach ($node as $key => $child) {
            if (is_array($child)) {
                $node[$key] = $this->walk($child);
            }
        }

        return $node;
    }
};
