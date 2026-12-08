<?php

namespace App\Http\Controllers;

use App\Models\Faq;
use App\Models\Package;
use App\Models\Page;
use App\Models\Post;
use App\Models\TourCategory;
use App\Models\Testimonial;
use Illuminate\Http\Response;
use Illuminate\View\View;

/**
 * Renders every non-home page from the `pages` table by template, and falls back to
 * blog posts (the original site served posts at /post-slug/).
 */
class PageController extends Controller
{
    public function show(string $slug): View|Response
    {
        $page = Page::query()->where('slug', $slug)->where('is_published', true)->first();

        if (! $page) {
            $post = Post::published()->where('slug', $slug)->first();
            if ($post) {
                return app(PostController::class)->show($post);
            }
            abort(404);
        }

        return $this->render($page);
    }

    /** Renders a page with its template. $editing marks sections for the admin live preview (Admin > Pages). */
    public function render(Page $page, bool $editing = false): View
    {
        $data = [
            'editing' => $editing,
            'page' => $page,
            'pageLayout' => $page->layout,
            'seo' => [
                'title' => $page->seo_title ?: $page->title.' - '.setting('brand_name'),
                'description' => $page->meta_description ?: setting('default_meta_description'),
                'canonical' => u('/'.$page->slug),
                'image' => $page->og_image ?: setting('default_og_image'),
                'noindex' => $page->noindex,
            ],
            'breadcrumbs' => [['Home', '/'], [$page->title, '/'.$page->slug.'/']],
        ];

        if ($page->slug === 'thank-you') {
            $data['seo']['noindex'] = true;
            $data['submitted'] = session('enquiry_submitted');
        }

        switch ($page->template) {
            case 'category':
                $category = TourCategory::where('slug', $page->c('category'))->firstOrFail();
                $data += [
                    'category' => $category,
                    'packages' => Package::published()->inCategory($category)->with('category')->ordered()->get(),
                    'testimonials' => Testimonial::visible('home')->get(),
                ];
                break;
            case 'style':
                $data += [
                    'packages' => Package::published()->whereIn('slug', (array) $page->c('package_slugs', []))->with('category')->get()
                        ->sortBy(fn ($p) => array_search($p->slug, (array) $page->c('package_slugs', [])))->values(),
                    'testimonials' => Testimonial::visible('home')->get(),
                    'posts' => Post::published()->with('categories')->limit(6)->get(),
                ];
                break;
            case 'faqs':
                $data['faqs'] = Faq::for('general')->get()->whenEmpty(fn () => Faq::for('home')->get());
                break;
            case 'testimonials':
                $data['testimonials'] = Testimonial::visible()->get();
                break;
            case 'thank-you':
                $data['seo']['noindex'] = true;
                $data['submitted'] = session('enquiry_submitted');
                break;
        }

        $view = 'pages.'.$page->template;

        return view(view()->exists($view) ? $view : 'pages.text', $data);
    }
}
