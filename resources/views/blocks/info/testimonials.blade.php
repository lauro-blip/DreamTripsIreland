@php
    $list = \App\Models\Testimonial::visible($b['placement'] ?? 'home')->get();
    $layout = $b['layout'] ?? 'grid';
@endphp
@if ($list->isNotEmpty())
<section class="itt {{ $layout === 'carousel' ? 'itt--carousel' : '' }}" aria-labelledby="itt-{{ $i }}">
    <h2 class="itt__title" id="itt-{{ $i }}">{{ accent($b['title'] ?? 'Our Testimonials') }}</h2>
    @if ($layout === 'carousel')
        {{-- reference: Google-review slider, 3 cards visible, text clamped with "Read more" --}}
        @if (! empty($b['badge']))
            <a href="{{ $b['badge_url'] ?? '#' }}" class="itt__badge" @if (! empty($b['badge_url'])) target="_blank" rel="noopener" @endif>
                <x-img :src="$b['badge']" alt="Google rating {{ setting('google_rating') }} out of 5" sizes="240px" />
            </a>
        @endif
        <div class="carousel itt__carousel" x-data="carousel({ autoplay: 0 })">
            <button type="button" class="itt__arrow itt__arrow--prev" @click="prev()" aria-label="Previous reviews"><x-icon name="chevron-left" /></button>
            <ul class="carousel__track itt__track" x-ref="track">
                @foreach ($list as $r)
                    <li class="carousel__slide">
                        <figure class="itt__slide" x-data="{ more: false }">
                            <span class="itt__ava">
                                @if ($r->avatar)<x-img :src="$r->avatar" alt="" sizes="64px" />@else<span class="itt__initial" aria-hidden="true">{{ mb_substr($r->name, 0, 1) }}</span>@endif
                                @if ($r->source === 'google')<x-icon name="google" class="itt__g" />@endif
                            </span>
                            <figcaption><span class="itt__name">{{ $r->name }}</span>@if ($r->date_label)<span class="itt__date">{{ $r->date_label }}</span>@endif</figcaption>
                            <span class="itt__stars" role="img" aria-label="{{ $r->rating }} out of 5 stars">@for ($s = 0; $s < $r->rating; $s++)<x-icon name="star" />@endfor</span>
                            <blockquote class="itt__quote" :class="{ 'is-open': more }">{!! nl2br(e($r->body)) !!}</blockquote>
                            <button type="button" class="itt__more" @click="more = !more" x-text="more ? 'Hide' : 'Read more'" :aria-expanded="more">Read more</button>
                        </figure>
                    </li>
                @endforeach
            </ul>
            <button type="button" class="itt__arrow itt__arrow--next" @click="next()" aria-label="Next reviews"><x-icon name="chevron-right" /></button>
        </div>
    @else
        <div class="itt__grid {{ $layout === 'masonry' ? 'itt__grid--masonry' : '' }}">
            @foreach ($list as $r)
                <figure class="itt__card">
                    @if ($r->avatar)<x-img :src="$r->avatar" alt="" sizes="48px" class="itt__avatar" />@endif
                    <figcaption class="itt__name">{{ $r->name }}</figcaption>
                    <span class="stars" role="img" aria-label="{{ $r->rating }} out of 5 stars">@for ($s = 0; $s < $r->rating; $s++)<x-icon name="star" />@endfor</span>
                    @if ($r->date_label)<p class="itt__date">{{ $r->date_label }}</p>@endif
                    <blockquote class="itt__text">{!! nl2br(e($r->body)) !!}</blockquote>
                </figure>
            @endforeach
        </div>
    @endif
</section>
@endif
