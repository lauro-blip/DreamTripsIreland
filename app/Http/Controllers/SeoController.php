<?php

namespace App\Http\Controllers;

use App\Models\Package;
use App\Models\Page;
use App\Models\Post;
use Illuminate\Http\Response;

class SeoController extends Controller
{
    public function sitemap(): Response
    {
        $urls = collect([['loc' => u('/'), 'lastmod' => Page::where('slug', 'home')->value('updated_at')]]);

        Page::where('is_published', true)->where('noindex', false)->where('slug', '!=', 'home')->get(['slug', 'updated_at'])
            ->each(fn ($p) => $urls->push(['loc' => u('/'.$p->slug), 'lastmod' => $p->updated_at]));
        $urls->push(['loc' => u('/tours'), 'lastmod' => Package::max('updated_at')]);
        $urls->push(['loc' => u('/blogs'), 'lastmod' => Post::max('updated_at')]);
        Package::published()->get(['slug', 'updated_at'])->each(fn ($p) => $urls->push(['loc' => $p->url(), 'lastmod' => $p->updated_at]));
        Post::published()->get(['slug', 'updated_at'])->each(fn ($p) => $urls->push(['loc' => $p->url(), 'lastmod' => $p->updated_at]));

        $xml = '<?xml version="1.0" encoding="UTF-8"?>'."\n".'<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">'."\n";
        foreach ($urls as $u) {
            $xml .= '  <url><loc>'.e($u['loc']).'</loc>'.($u['lastmod'] ? '<lastmod>'.\Illuminate\Support\Carbon::parse($u['lastmod'])->toAtomString().'</lastmod>' : '')."</url>\n";
        }
        $xml .= '</urlset>';

        return response($xml, 200, ['Content-Type' => 'application/xml; charset=UTF-8']);
    }

    public function robots(): Response
    {
        $lines = app()->environment('production')
            ? ['User-agent: *', 'Disallow: /admin/', 'Disallow: /thank-you/', 'Disallow: /enquiries', '', 'Sitemap: '.url('/sitemap.xml')]
            : ['User-agent: *', 'Disallow: /'];

        return response(implode("\n", $lines)."\n", 200, ['Content-Type' => 'text/plain']);
    }
}
