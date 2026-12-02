@php
    $slugs = $b['posts'] ?? null;
    $guide = $slugs
        ? \App\Models\Post::published()->with('categories')->whereIn('slug', $slugs)->get()->sortBy(fn ($p) => array_search($p->slug, $slugs))->values()
        : \App\Models\Post::published()->with('categories')->limit(3)->get();
@endphp
@if ($guide->isNotEmpty())
<section class="pk-guide" aria-labelledby="guide-{{ $i }}">
    <p class="pk-guide__kicker">Your Insider’s Guide to Ireland</p>
    <h2 class="pk-guide__title" id="guide-{{ $i }}">Explore Our<br><span>Travel Guide</span></h2>
    <div class="pk-guide__grid">
        @foreach ($guide as $post)
            <article class="pk-post">
                <a href="{{ $post->url() }}" tabindex="-1" aria-hidden="true">@if ($post->featured_image)<x-img :src="$post->featured_image" alt="" sizes="(max-width: 767px) 100vw, 353px" class="pk-post__img" />@endif</a>
                <p class="pk-post__meta"><span>{{ $post->categories->first()?->name }}</span><time datetime="{{ $post->published_at?->toDateString() }}">{{ $post->published_at?->format('F j, Y') }}</time></p>
                <h3 class="pk-post__title"><a href="{{ $post->url() }}">{{ $post->title }}</a></h3>
                <hr>
                <a href="{{ $post->url() }}" class="pk-post__more">Read More<span class="sr-only"> about {{ $post->title }}</span></a>
            </article>
        @endforeach
    </div>
</section>
@endif
