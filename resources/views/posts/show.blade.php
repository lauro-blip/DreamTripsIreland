@extends('layouts.site', ['seo' => $seo, 'bodyClass' => 'page-post'])

@push('schema')
    <script type="application/ld+json">{!! json_encode(\App\Support\Schema::article($post), JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) !!}</script>
@endpush

@section('content')
    <article class="post">
        <header class="post__head" @if ($post->featured_image) style="background-image:url('{{ bg_url($post->featured_image, 1600) }}')" @endif>
            <div class="post__head-inner">
                <p class="post__meta">{{ $post->categories->pluck('name')->implode(', ') }} · <time datetime="{{ $post->published_at?->toDateString() }}">{{ $post->published_at?->format('F j, Y') }}</time></p>
                <h1 class="post__title">{{ $post->title }}</h1>
            </div>
        </header>
        <div class="textpage prose-dti">{!! $post->body !!}</div>
        <div class="post__cta">
            <p>Ready to plan your own Irish adventure?</p>
            <button type="button" class="btn" @click="$store.modal.open('quote')">Get a Free Quote</button>
        </div>
    </article>
    @if ($related->isNotEmpty())
        <section class="guide sec-pad-x" aria-labelledby="related-title">
            <div class="wrap-wide">
                <h2 class="h-caps guide__title" id="related-title">More Travel Guides</h2>
                <ul class="blog__grid">@foreach ($related as $r)<li><x-post-card :post="$r" /></li>@endforeach</ul>
            </div>
        </section>
    @endif
@endsection
