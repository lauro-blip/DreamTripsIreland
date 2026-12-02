<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

/**
 * Tours for Women, Tours for Seniors and Group Tours follow the Small Group page sequence (hero, stats, why-choose, two intro bands,
 * packages, offer band, destinations, ... FAQ, reviews, gallery, payments). Their own text, images, packages and links are kept;
 * content comes from database/seeders/content/<slug>.json. This replaces the stored content of those three pages.
 */
return new class extends Migration
{
    private const SLUGS = ['tours-for-women', 'tours-for-seniors', 'group-tours'];

    public function up(): void
    {
        foreach (self::SLUGS as $slug) {
            $file = database_path('seeders/content/'.$slug.'.json');
            $page = DB::table('pages')->where('slug', $slug)->first();
            if (! $page || ! is_file($file)) {
                continue;
            }
            $data = json_decode(file_get_contents($file), true);
            DB::table('pages')->where('id', $page->id)->update([
                'template' => $data['page']['template'] ?? 'landing',
                'content' => json_encode($data['content'], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES),
            ]);
        }
    }

    public function down(): void
    {
        // previous content is in git history
    }
};
