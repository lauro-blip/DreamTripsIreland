<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

/**
 * The three coach sub-pages (Small Group, Large Group, New Coach Tours) reuse the homepage hero, so they now use the homepage
 * header too: the menu sits transparent over the hero instead of a solid bar above it. Sets `header: home` in the page content and
 * keeps every other edit made in the admin.
 */
return new class extends Migration
{
    private const SLUGS = ['coach-tours-small-group', 'coach-tours-large-group', 'new-coach-tours'];

    public function up(): void
    {
        foreach (self::SLUGS as $slug) {
            $page = DB::table('pages')->where('slug', $slug)->first();
            if (! $page) {
                continue;
            }
            $content = json_decode($page->content ?? '{}', true) ?: [];
            $content['header'] = 'home';
            DB::table('pages')->where('id', $page->id)->update(['content' => json_encode($content, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES)]);
        }
    }

    public function down(): void
    {
        foreach (self::SLUGS as $slug) {
            $page = DB::table('pages')->where('slug', $slug)->first();
            if (! $page) {
                continue;
            }
            $content = json_decode($page->content ?? '{}', true) ?: [];
            unset($content['header']);
            DB::table('pages')->where('id', $page->id)->update(['content' => json_encode($content, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES)]);
        }
    }
};
