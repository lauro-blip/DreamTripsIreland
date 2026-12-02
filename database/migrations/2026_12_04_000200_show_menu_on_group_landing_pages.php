<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

/**
 * The Small Group and Group Tours landing pages used the "minimal" header (logo only, no menu bar). They now show the
 * normal menu header like the other landing pages. Removing the `header` setting keeps every other edit made in the admin.
 */
return new class extends Migration
{
    private const SLUGS = ['small-group-tours', 'group-tours'];

    public function up(): void
    {
        foreach (self::SLUGS as $slug) {
            $page = DB::table('pages')->where('slug', $slug)->first();
            $content = $page ? (json_decode($page->content ?? '{}', true) ?: []) : [];
            if (($content['header'] ?? null) !== 'minimal') {
                continue;
            }
            unset($content['header']);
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
            $content['header'] = 'minimal';
            DB::table('pages')->where('id', $page->id)->update(['content' => json_encode($content, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES)]);
        }
    }
};
