<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

/** "Seamless Booking & Easy Payments" on two lines (client request 2026-12-04). */
return new class extends Migration
{
    public function up(): void
    {
        foreach (DB::table('pages')->get(['id', 'content']) as $page) {
            $content = json_decode($page->content ?? '{}', true) ?: [];
            $changed = false;
            foreach ($content['blocks'] ?? [] as $i => $block) {
                if (($block['title'] ?? null) === 'Seamless Booking & Easy Payments') {
                    $content['blocks'][$i]['title'] = "Seamless Booking &\nEasy Payments";
                    $changed = true;
                }
            }
            if ($changed) {
                DB::table('pages')->where('id', $page->id)->update(['content' => json_encode($content, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES)]);
            }
        }
    }

    public function down(): void
    {
    }
};
