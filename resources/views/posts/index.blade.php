@extends('layouts.site', ['seo' => $seo, 'bodyClass' => 'page-blog'])

@section('content')
    <section class="ithx-hero"><h1>{{ $activeCategory ? $activeCategory->name : 'Explore Our Travel Guide' }}</h1></section>
    <section class="guide sec-pad-x">
        <div class="wrap-wide">
            <nav class="tours__chips blog__cats" aria-label="Blog categories">
                <a href="{{ u('/blog-archive') }}" class="tours__chip {{ ! $activeCategory ? 'is-active' : '' }}">All</a>
                @foreach ($categories as $cat)
                    <a href="{{ u('/category/'.$cat->slug) }}" class="tours__chip {{ $activeCategory?->id === $cat->id ? 'is-active' : '' }}">{{ $cat->name }}</a>
                @endforeach
            </nav>
            <ul class="blog__grid">
                @foreach ($posts as $post)
                    <li><x-post-card :post="$post" /></li>
                @endforeach
            </ul>
            <div class="blog__pager">{{ $posts->links() }}</div>
        </div>
    </section>
@endsection
