@extends('layouts.site', ['seo' => ['title' => 'Page not found - '.setting('brand_name'), 'noindex' => true], 'bodyClass' => 'page-404'])

@section('content')
    <section class="e404" style="background-image:url('{{ bg_url('images/wp/2026/06/moher.webp', 1600) }}')">
        <div class="e404__box">
            <p class="eyebrow">Error 404</p>
            <h1 class="e404__title">This page has wandered off the Wild Atlantic Way</h1>
            <p class="e404__text">The page you were looking for doesn’t exist or has moved. Try one of these instead:</p>
            <ul class="e404__links">
                <li><a href="{{ u('/') }}">Home</a></li>
                <li><a href="{{ u('/self-drive') }}">Self Drive Tours</a></li>
                <li><a href="{{ u('/private-escorted') }}">Chauffeur Driven Tours</a></li>
                <li><a href="{{ u('/coach-tours') }}">Coach Tours</a></li>
                <li><a href="{{ u('/all-tours') }}">All Tours</a></li>
                <li><a href="{{ u('/contact-us') }}">Contact Us</a></li>
            </ul>
            <button type="button" class="btn" @click="$store.modal.open('quote')">Get a Free Quote</button>
        </div>
    </section>
@endsection
