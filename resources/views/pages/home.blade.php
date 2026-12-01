@extends('layouts.site', ['headerVariant' => 'home', 'seo' => $seo, 'bodyClass' => 'page-home'])

@push('preload')
    {!! preload_bg($page->c('hero.image')) !!}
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
