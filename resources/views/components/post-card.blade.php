@props(['post'])
<article class="postcard">
    <a href="{{ $post->url() }}" class="postcard__media" tabindex="-1" aria-hidden="true">
        @if ($post->featured_image)
            <x-img :src="$post->featured_image" :alt="$post->image_alt ?: ''" sizes="(max-width: 767px) 100vw, 427px" class="img-cover" />
        @endif
    </a>
    <div class="postcard__body">
        <div class="postcard__meta">
            <span class="postcard__cats">{{ $post->categories->pluck('name')->implode(', ') }}</span>
            <time datetime="{{ $post->published_at?->toDateString() }}">{{ $post->published_at?->format('F j, Y') }}</time>
        </div>
        <h3 class="postcard__title"><a href="{{ $post->url() }}">{{ $post->title }}</a></h3>
        <a href="{{ $post->url() }}" class="postcard__more">Read More <i class="icon icon-right-arrow2" aria-hidden="true"></i><span class="sr-only-focusable"> about {{ $post->title }}</span></a>
    </div>
</article>
