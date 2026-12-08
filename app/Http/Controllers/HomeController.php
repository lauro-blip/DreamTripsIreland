<?php

namespace App\Http\Controllers;

use App\Models\Faq;
use App\Models\Package;
use App\Models\Page;
use App\Models\Post;
use App\Models\Testimonial;
use Illuminate\View\View;

class HomeController extends Controller
{
    public function __invoke(): View
    {
        return $this->render(Page::bySlug('home'));
    }

    /** $editing marks sections for the admin live preview (Admin > Pages). */
    public function render(Page $page, bool $editing = false): View
    {
        $packageRows = collect($page->c('featured.rows', []))->mapWithKeys(fn ($row) => [
            $row['category'] => Package::published()->inCategory($row['category'])
                ->where('is_featured', true)->with('category')->ordered()->limit(12)->get(),
        ]);

        return view('pages.home', [
            'editing' => $editing,
            'page' => $page,
            'pageLayout' => $page->layout,
            'packageRows' => $packageRows,
            'faqs' => Faq::for('home')->get(),
            'testimonials' => Testimonial::visible('home')->get(),
            'posts' => Post::published()->with('categories')->whereHas('categories', fn ($q) => $q->where('slug', 'travel-style'))->limit(6)->get(),
            'seo' => [
                'title' => $page->seo_title ?: setting('default_seo_title'),
                'description' => $page->meta_description ?: setting('default_meta_description'),
                'canonical' => url('/').'/',
                'image' => $page->og_image ?: setting('default_og_image'),
            ],
        ]);
    }
}
