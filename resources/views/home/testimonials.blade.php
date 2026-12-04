@php $t = $blk ?? $page->c('testimonials'); @endphp
<section class="reviews sec-pad-x" style="--reviews-bg:url('{{ bg_url($t['image'], 1600) }}')" aria-labelledby="reviews-title">
    <div class="wrap-wide reviews__inner">
        @if (! empty($t['eyebrow']))<p class="eyebrow eyebrow--mark">{{ $t['eyebrow'] }}</p>@endif
        <h2 class="h-caps reviews__title" id="reviews-title">{{ accent($t['title']) }}</h2>
        <div class="reviews__summary">
            <span class="stars" aria-hidden="true">@for ($i = 0; $i < 5; $i++)<x-icon name="star" />@endfor</span>
            <p>{{ $t['summary'] }}</p>
        </div>
        <div class="carousel reviews__carousel" x-data="carousel({ autoplay: 6000 })">
            <ul class="carousel__track reviews__track" x-ref="track">
                @foreach ($testimonials as $r)
                    <li class="carousel__slide">
                        <x-review-card :review="$r" />
                    </li>
                @endforeach
            </ul>
            <div class="carousel__dots reviews__dots" aria-hidden="true">
                <button type="button" class="pg-arrow pg-arrow--prev" tabindex="-1" @click="prev()"><svg viewBox="0 0 24 24" width="16" height="16" aria-hidden="true"><path d="M20 11H7.8l5.6-5.6L12 4l-8 8 8 8 1.4-1.4L7.8 13H20z" fill="currentColor"/></svg></button>
                <template x-for="i in pages"><button type="button" tabindex="-1" :class="{ 'is-active': index === i - 1 }" @click="go(i - 1)"></button></template>
                <button type="button" class="pg-arrow pg-arrow--next" tabindex="-1" @click="next()"><svg viewBox="0 0 24 24" width="16" height="16" aria-hidden="true"><path d="M4 11h12.2l-5.6-5.6L12 4l8 8-8 8-1.4-1.4 5.6-5.6H4z" fill="currentColor"/></svg></button>
            </div>
        </div>
    </div>
</section>
