<?php

namespace App\Http\Controllers;

use App\Models\Destination;
use App\Models\Package;
use App\Models\TourCategory;
use App\Models\Testimonial;
use Illuminate\Http\Request;
use Illuminate\View\View;

class PackageController extends Controller
{
    /** Package listing with category + destination filters (/tours/?category=self-drive&destination=ireland). */
    public function index(Request $request): View
    {
        $categories = TourCategory::active()->whereNull('parent_id')->with('children')->orderBy('sort_order')->get();
        $destinations = Destination::where('is_active', true)->orderBy('sort_order')->get();

        $query = Package::published()->with('category')->ordered();
        $category = $request->filled('category') ? TourCategory::where('slug', $request->string('category'))->first() : null;
        if ($category) {
            $query->inCategory($category);
        }
        $destination = $request->filled('destination') ? $destinations->firstWhere('slug', $request->string('destination')) : null;
        if ($destination) {
            $query->where('destination_id', $destination->id);
        }

        return view('packages.index', [
            'packages' => $query->get(),
            'categories' => $categories,
            'destinations' => $destinations,
            'activeCategory' => $category,
            'activeDestination' => $destination,
            'seo' => [
                'title' => ($category ? $category->name.' ' : '').'Tours & Vacation Packages in Ireland | '.setting('brand_name'),
                'description' => 'Browse '.($category ? strtolower($category->name).' ' : '').'Ireland tour packages from '.setting('brand_name').' — fully customizable itineraries with expert local support.',
                'canonical' => u('/tours'),
                'noindex' => $request->hasAny(['category', 'destination']) && ! $category && ! $destination,
            ],
            'breadcrumbs' => [['Home', '/'], ['Tours', '/tours/']],
        ]);
    }

    public function show(string $slug): View
    {
        $package = Package::published()->where('slug', $slug)->with(['category', 'itineraryDays', 'images', 'faqs'])->firstOrFail();
        $catSlug = $package->category?->parent?->slug ?? $package->category?->slug;

        return view('packages.show', [
            'package' => $package,
            'modalKey' => match ($catSlug) {
                'self-drive' => 'self_drive_quote',
                'chauffeur-driven' => 'chauffeur_quote',
                'coach-tours' => 'coach_quote',
                default => 'quote',
            },
            'testimonials' => Testimonial::visible('package')->get()->whenEmpty(fn () => Testimonial::visible('home')->get()),
            'related' => Package::published()->where('id', '!=', $package->id)->where('tour_category_id', $package->tour_category_id)->ordered()->limit(3)->get(),
            'seo' => [
                'title' => $package->seo_title ?: $package->title.' - '.setting('brand_name'),
                'description' => $package->meta_description ?: ($package->short_description ? \Illuminate\Support\Str::limit($package->short_description, 155) : setting('default_meta_description')),
                'canonical' => $package->url(),
                'image' => $package->og_image ?: ($package->hero_image ?: $package->card_image),
                'type' => 'product',
            ],
            'breadcrumbs' => array_values(array_filter([
                ['Home', '/'],
                $package->category ? [$package->category->name, $package->category->landing_path ?: '/tours/'] : null,
                [$package->title, '/package/'.$package->slug.'/'],
            ])),
        ]);
    }
}
