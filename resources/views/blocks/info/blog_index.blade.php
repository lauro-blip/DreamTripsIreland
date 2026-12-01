{{-- /blogs/ body on the reference: one featured post, a list of four, and two "category" posts. --}}
@php
    $slugs = collect([$b['featured']['post']])->merge(collect($b['list'])->pluck('post'))->merge(collect($b['categories'])->pluck('post'))->unique()->all();
    $posts = \App\Models\Post::published()->whereIn('slug', $slugs)->get()->keyBy('slug');
    $f = $b['featured'];
    $fp = $posts[$f['post']] ?? null;
@endphp
<section class="bidx" aria-label="Featured travel guides">
    <div class="bidx__top">
        @if ($fp)
            <article class="bidx__feat">
                <a href="{{ $fp->url() }}" class="bidx__feat-img" tabindex="-1" aria-hidden="true"><x-img :src="$f['image']" alt="" sizes="(max-width: 767px) 100vw, 682px" /></a>
                <h2 class="bidx__h"><a href="{{ $fp->url() }}">{{ $fp->title }}</a></h2>
                <p class="bidx__p">{{ $f['text'] }}</p>
            </article>
        @endif
        <ul class="bidx__list">
            @foreach ($b['list'] as $it)
                @php $p = $posts[$it['post']] ?? null; @endphp
                @continue(! $p)
                <li>
                    <a href="{{ $p->url() }}" tabindex="-1" aria-hidden="true"><x-img :src="$it['image']" alt="" sizes="194px" class="bidx__thumb" /></a>
                    <h2 class="bidx__h"><a href="{{ $p->url() }}">{{ $p->title }}</a></h2>
                </li>
            @endforeach
        </ul>
    </div>
    <div class="bidx__cats">
        @foreach ($b['categories'] as $it)
            @php $p = $posts[$it['post']] ?? null; @endphp
            @continue(! $p)
            <article class="bidx__cat">
                <h2 class="bidx__h {{ ! empty($it['highlight']) ? 'is-green' : '' }}"><a href="{{ $p->url() }}">{{ $p->title }}</a></h2>
                <a href="{{ $p->url() }}" tabindex="-1" aria-hidden="true"><x-img :src="$it['image']" alt="" sizes="(max-width: 767px) 100vw, 535px" class="bidx__cat-img" /></a>
                <p class="bidx__p">{{ $it['text'] }}</p>
                <a href="{{ $p->url() }}" class="bidx__more">Read More<span class="sr-only-focusable"> about {{ $p->title }}</span></a>
            </article>
        @endforeach
    </div>
</section>
