@php
    $slugs = $b['posts'] ?? [];
    $list = \App\Models\Post::published()->whereIn('slug', $slugs)->get()->sortBy(fn ($p) => array_search($p->slug, $slugs))->values();
@endphp
@if ($list->isNotEmpty())
<section class="stpo" aria-label="Travel guides">
    <div class="st-wrap stpo__grid">
        @foreach ($list as $post)
            <article class="stpo__card">
                <a href="{{ $post->url() }}" tabindex="-1" aria-hidden="true">@if ($post->featured_image)<x-img :src="$post->featured_image" alt="" sizes="(max-width: 767px) 100vw, 380px" class="stpo__img" />@endif</a>
                <div class="stpo__body">
                    <h3 class="stpo__title"><a href="{{ $post->url() }}">{{ $post->title }}</a></h3>
                    <hr>
                    <a href="{{ $post->url() }}" class="stpo__more">Read More<span class="sr-only-focusable"> about {{ $post->title }}</span></a>
                </div>
            </article>
        @endforeach
    </div>
</section>
@endif
