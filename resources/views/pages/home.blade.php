@extends('layouts.site', ['headerVariant' => 'home', 'seo' => $seo, 'bodyClass' => 'page-home'])

@push('preload')
    <link rel="preload" as="image" href="{{ bg_url($page->c('hero.image'), 1600) }}" imagesrcset="{{ \App\Support\Media::srcset($page->c('hero.image')) }}" imagesizes="100vw" fetchpriority="high">
@endpush

@push('schema')
    <script type="application/ld+json">{!! json_encode(\App\Support\Schema::faq($faqs), JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) !!}</script>
@endpush

@section('content')
    @include('home.hero')
    @include('home.why-book')
    @include('home.experience')
    @include('home.featured')
    @include('home.why-choose')
    @include('home.lifetime')
    @include('home.easy')
    @include('home.faq')
    @include('home.testimonials')
    @include('home.steps')
    @include('home.discover')
    @include('home.payments')
    @include('home.featured-in')
    @include('home.blog')
@endsection
