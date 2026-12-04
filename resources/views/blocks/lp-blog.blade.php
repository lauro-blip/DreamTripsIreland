{{-- Travel-guide teasers: optional featured cards (own image, title, text, link) followed by posts picked by slug. --}}
@php
    $slugs = $b['posts'] ?? [];
    $posts = $slugs ? \App\Models\Post::published()->whereIn('slug', $slugs)->with('categories')->get()->sortBy(fn ($p) => array_search($p->slug, $slugs))->values() : collect();
@endphp
<section class="lpb sec-pad-x" @if (! empty($b['title'])) aria-labelledby="lpb-{{ $i }}" @else aria-label="Travel guides" @endif>
    <div class="wrap-wide">
        @if (! empty($b['title']))<h2 class="lp-h2" id="lpb-{{ $i }}">{{ accent($b['title']) }}</h2>@endif
        @if (! empty($b['text']))<p class="lp-lead">{{ $b['text'] }}</p>@endif
        @if (! empty($b['cards']))
            <div class="lpb__feat lpb__feat--{{ count($b['cards']) }}">
                @foreach ($b['cards'] as $c)
                    <article class="lpb__card">
                        @if (! empty($c['image']))<x-img :src="$c['image']" :alt="$c['title']" sizes="(max-width: 767px) 100vw, 430px" class="lpb__img" />@endif
                        <div class="lpb__body">
                            <h3 class="lpb__title">{{ $c['title'] }}</h3>
                            @if (! empty($c['text']))<p class="lpb__text">{{ $c['text'] }}</p>@endif
                            @if (! empty($c['url']))<a href="{{ u($c['url']) }}" class="postcard__more">Read More<span class="sr-only"> about {{ $c['title'] }}</span> <i class="icon icon-right-arrow2" aria-hidden="true"></i></a>@endif
                        </div>
                    </article>
                @endforeach
            </div>
        @endif
        @if ($posts->isNotEmpty())
            <ul class="lpb__posts">
                @foreach ($posts as $post)<li><x-post-card :post="$post" /></li>@endforeach
            </ul>
        @endif
    </div>
</section>
