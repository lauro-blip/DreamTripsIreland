<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

/**
 * Moves "Zero Obligation" / "100% Free" / "24hr Response" from the hero's icon list into the quiz box
 * (hero.quiz_points) on the existing home page, keeping any edits made in the admin.
 */
return new class extends Migration
{
    public function up(): void
    {
        $page = DB::table('pages')->where('slug', 'home')->first();
        if (! $page) {
            return;
        }
        $content = json_decode($page->content ?? '{}', true) ?: [];
        if (! isset($content['hero']) || isset($content['hero']['quiz_points'])) {
            return;
        }
        $micro = $content['hero']['micro'] ?? [];
        $move = ['Zero Obligation', '100% Free', '24hr Response'];
        $content['hero']['quiz_points'] = array_values(array_filter($micro, fn ($m) => in_array($m['text'] ?? '', $move, true)))
            ?: [['icon' => 'padlock-1', 'text' => 'Zero Obligation'], ['icon' => 'shield', 'text' => '100% Free'], ['icon' => 'hours-support', 'text' => '24hr Response']];
        $content['hero']['micro'] = array_values(array_filter($micro, fn ($m) => ! in_array($m['text'] ?? '', $move, true)));
        if (! $content['hero']['micro']) {
            unset($content['hero']['micro']); // nothing left under the quiz
        }

        DB::table('pages')->where('id', $page->id)->update(['content' => json_encode($content, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES)]);
    }

    public function down(): void
    {
        $page = DB::table('pages')->where('slug', 'home')->first();
        $content = json_decode($page->content ?? '{}', true) ?: [];
        if (! isset($content['hero']['quiz_points'])) {
            return;
        }
        $content['hero']['micro'] = array_merge($content['hero']['quiz_points'], $content['hero']['micro'] ?? []);
        unset($content['hero']['quiz_points']);
        DB::table('pages')->where('id', $page->id)->update(['content' => json_encode($content, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES)]);
    }
};
