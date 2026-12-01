{{-- Text pages (Terms and Conditions, Privacy Policy, ...). --}}
@extends('layouts.site', ['seo' => $seo, 'bodyClass' => 'page-text'])

@section('content')
    <section class="ithx-hero"><h1>{{ $page->title }}</h1></section>
    <article class="textpage">
        <div class="prose-dti">{!! $page->body !!}</div>
    </article>
@endsection
