<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

/**
 * Tours for Women and Tours for Seniors move from the "style" template to the landing layout used by the Small Group page.
 * The page content (database/seeders/content/<slug>.json) was converted block by block: every text, image, package and link is
 * kept, only the section types change. This replaces the stored content of those two pages with the converted version.
 */
return new class extends Migration
{
    private const SLUGS = ['tours-for-women', 'tours-for-seniors'];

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
        // The previous style-template content is in git history (commit before this migration); re-seed from there if needed.
    }
};
