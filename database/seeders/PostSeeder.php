<?php

namespace Database\Seeders;

use App\Models\Post;
use App\Models\PostCategory;
use App\Support\Media;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

/** Blog articles (BLOG + Travel Style categories) imported via the WordPress REST API. */
class PostSeeder extends Seeder
{
    private const TRAVEL_STYLE = ['Tours for Senior', 'Tours for Women', 'Solo Tours'];

    public function run(): void
    {
        $rows = json_decode(file_get_contents(database_path('seeders/data/posts.json')), true);

        foreach ($rows as $r) {
            $post = Post::updateOrCreate(['slug' => $r['slug']], [
                'title' => html_entity_decode($r['title'], ENT_QUOTES | ENT_HTML5),
                'excerpt' => Str::of(html_entity_decode($r['excerpt'], ENT_QUOTES | ENT_HTML5))->replace(['[…]', '[&hellip;]'], '…')->trim()->value(),
                'body' => $this->localise($r['content_html']),
                'featured_image' => Media::fromWp($r['featured_image']),
                'image_alt' => $r['featured_alt'] ?: html_entity_decode($r['title'], ENT_QUOTES | ENT_HTML5),
                'published_at' => $r['date'],
                'is_published' => true,
                'seo_title' => $r['seo_title'] ? html_entity_decode($r['seo_title'], ENT_QUOTES | ENT_HTML5) : null,
                'meta_description' => $r['meta_description'],
            ]);

            $names = $r['categories'];
            if (array_intersect($names, self::TRAVEL_STYLE)) {
                $names[] = 'Travel Style';
            }
            $ids = collect($names)->unique()->map(fn ($n) => PostCategory::firstOrCreate(['slug' => Str::slug($n)], ['name' => $n])->id);
            $post->categories()->sync($ids->all());
        }
    }

    /** Point images at the local WebP copies, drop WordPress srcset/size attributes and empty image tags. */
    private function localise(string $html): string
    {
        $html = preg_replace('/\s(srcset|sizes|loading|decoding|data-[a-z\-]+)="[^"]*"/i', '', $html);
        $html = preg_replace_callback('/<img[^>]+src="([^"]+)"[^>]*>/i', function ($m) {
            $local = Media::fromWp($m[1]);
            if (! $local || ! is_file(public_path($local))) {
                return '';  // image was already missing on the live site
            }

            return str_replace($m[1], '/'.$local, $m[0]);
        }, $html);
        $html = preg_replace('#https?://dreamtripsireland\.com/#', '/', $html);

        return trim($html);
    }
}
