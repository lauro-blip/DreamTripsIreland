{{-- Text pages (Terms and Conditions, Privacy Policy, ...): same split hero, trust bar and travel guide as the other inner pages. --}}
@extends('layouts.site', ['seo' => $seo, 'bodyClass' => 'page-text', 'headerVariant' => 'home'])

@php
    $home = \App\Models\Page::bySlug('home');
    $hero = [
        'badge' => 'Ireland’s Top-Rated Tour Experts',
        'title' => ['terms-and-conditions' => 'Our Booking', 'privacy-policy' => 'Your Data and Our'][$page->slug] ?? '',
        'title_highlight' => $page->title,
        'text' => ['terms-and-conditions' => 'The terms that apply to booking with us.', 'privacy-policy' => 'How we collect and use your information.'][$page->slug] ?? '',
        'bullets' => [],
        'card_title' => 'Explore 100s of Deals Today',
        'card_note' => '',
        'image' => 'images/wp/2026/06/moher.webp',
    ];
@endphp

@section('content')
    @include('blocks.lp-hero', ['b' => $hero, 'i' => 0])
    @include('home.trustbar', ['trust' => $home?->c('trust.items', []) ?? []])
    <article class="textpage">
        <div class="prose-dti">{!! $page->body !!}</div>
    </article>
    @include('blocks.info.home_blog', ['b' => ['title' => $home?->c('blog.title') ?? 'Explore Our Travel Guide']])
@endsection
