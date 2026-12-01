<?php

namespace App\Support;

use App\Models\Package;
use App\Models\Post;
use Illuminate\Support\Collection;

/** schema.org JSON-LD builders. */
class Schema
{
    public static function organization(): array
    {
        return [
            '@context' => 'https://schema.org',
            '@type' => 'TravelAgency',
            '@id' => url('/').'#organization',
            'name' => setting('brand_name'),
            'legalName' => setting('legal_company_name'),
            'url' => url('/'),
            'logo' => img_url(setting('logo')),
            'image' => img_url(setting('default_og_image')),
            'telephone' => setting('phone'),
            'email' => setting('email'),
            'address' => [
                '@type' => 'PostalAddress',
                'streetAddress' => 'Kilroys House, Patrick Street',
                'addressLocality' => 'Mullingar',
                'addressRegion' => 'Co. Westmeath',
                'postalCode' => 'N91 N6CW',
                'addressCountry' => 'IE',
            ],
            'areaServed' => ['Ireland', 'Scotland'],
        ];
    }

    /** @param array<int, array{0:string,1:string}> $items [name, url] */
    public static function breadcrumbs(array $items): array
    {
        return [
            '@context' => 'https://schema.org',
            '@type' => 'BreadcrumbList',
            'itemListElement' => collect($items)->values()->map(fn ($it, $i) => [
                '@type' => 'ListItem',
                'position' => $i + 1,
                'name' => $it[0],
                'item' => url($it[1]),
            ])->all(),
        ];
    }

    public static function faq(Collection $faqs): array
    {
        return [
            '@context' => 'https://schema.org',
            '@type' => 'FAQPage',
            'mainEntity' => $faqs->map(fn ($f) => [
                '@type' => 'Question',
                'name' => $f->question,
                'acceptedAnswer' => ['@type' => 'Answer', 'text' => strip_tags($f->answer)],
            ])->values()->all(),
        ];
    }

    public static function trip(Package $p): array
    {
        $data = [
            '@context' => 'https://schema.org',
            '@type' => 'TouristTrip',
            'name' => $p->title,
            'description' => $p->meta_description ?: $p->short_description,
            'url' => $p->url(),
            'image' => img_url($p->hero_image ?: $p->card_image),
            'touristType' => $p->category?->name,
            'provider' => ['@id' => url('/').'#organization'],
        ];
        if ($p->highlights) {
            $data['itinerary'] = [
                '@type' => 'ItemList',
                'itemListElement' => collect($p->highlights)->values()->map(fn ($h, $i) => ['@type' => 'ListItem', 'position' => $i + 1, 'name' => $h])->all(),
            ];
        }
        if ($p->price) {
            $data['offers'] = [
                '@type' => 'Offer',
                'price' => (string) (float) $p->price,
                'priceCurrency' => $p->currency,
                'availability' => 'https://schema.org/InStock',
                'url' => $p->url(),
            ];
        }

        return $data;
    }

    public static function article(Post $post): array
    {
        return [
            '@context' => 'https://schema.org',
            '@type' => 'BlogPosting',
            'headline' => $post->title,
            'datePublished' => $post->published_at?->toIso8601String(),
            'dateModified' => $post->updated_at?->toIso8601String(),
            'image' => img_url($post->featured_image),
            'mainEntityOfPage' => $post->url(),
            'publisher' => ['@id' => url('/').'#organization'],
        ];
    }
}
