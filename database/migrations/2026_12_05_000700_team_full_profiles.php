<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

/** Team popup profiles supplied by the client (2026-12-04), word for word. */
return new class extends Migration
{
    /** name => [more, fun_fact] */
    public static function profiles(): array
    {
        return [
            'Jessica Murphy' => ['My favourite place is Killarney – the scenery is unreal, and the atmosphere in the town is hard to beat, climbing torc waterfall is a must!', 'I’ll always track down the best live music spot, no matter where you are in Ireland!'],
            'Saoirse' => ['My favourite place is Cork—amazing food, great energy, and a gateway to some of the best coastal drives.', 'I plan my days around food spots… and I rarely miss.'],
            'Colin' => ['My favourite place is Clara, Offaly—it’s where I’m from, so it’ll always mean a lot to me.', 'Clara is also the hometown of Shane Lowry—so there must be something in the water.'],
            'Kyron' => ['My favourite place is Limerick—it’s a city full of character, with great history, a lively atmosphere, and easy access to some of Ireland’s best experiences.', 'I’m big on timing a trip just right—so you hit the best spots without the crowds.'],
            'Yasmina' => ['It’s lovely having a little piece of my life on both sides of the Atlantic.', 'I bring a little Parisian flair to life in Ireland!'],
            'Brian' => ['My favourite place is Galway – I was born and raised there, so it’ll always feel like home. The lively streets, traditional music and west coast charm make it hard to beat!', 'I’m a Galway man through and through!'],
            'Thaila' => ['My favourite place is Westport – it has a lovely buzz, stunning scenery and Croagh Patrick right on its doorstep.', 'Westport has a way of turning “just one more night” into a full-blown holiday!'],
            'Luke' => ['My favourite place is Donegal – from the dramatic cliffs to the gorgeous beaches, it’s hard to beat for a proper escape.', 'In Donegal, “just one more photo” can easily turn into a whole afternoon!'],
            'Lisa' => ['I’m from Kilkenny, a city full of character, medieval charm and great craic.', 'Kilkenny is known as the Marble City—but the welcome is anything but chilly!!'],
        ];
    }

    public static function fill(array $content): array
    {
        foreach ($content['blocks'] ?? [] as $i => $b) {
            if ($b['type'] !== 'team') {
                continue;
            }
            foreach ($b['members'] as $j => $m) {
                if ($p = self::profiles()[$m['name']] ?? null) {
                    $content['blocks'][$i]['members'][$j] += ['more' => $p[0], 'fun_fact' => $p[1]];
                }
            }
        }

        return $content;
    }

    public function up(): void
    {
        if ($page = DB::table('pages')->where('slug', 'travel-agents')->first()) {
            $content = self::fill(json_decode($page->content, true) ?: []);
            DB::table('pages')->where('id', $page->id)->update(['content' => json_encode($content, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES)]);
        }
    }

    public function down(): void
    {
        // previous content is in git history
    }
};
