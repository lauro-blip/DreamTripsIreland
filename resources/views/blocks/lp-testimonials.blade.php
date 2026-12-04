{{-- Testimonials on landing pages. The reference shows placeholder reviews here; only verified reviews are rendered. --}}
@php $reviews = $testimonials ?? \App\Models\Testimonial::visible('landing')->get(); @endphp
@if ($reviews->isNotEmpty())
<section class="reviews reviews--inter sec-pad-x" style="--reviews-bg:url('{{ bg_url($b['image'] ?? 'images/wp/2026/02/hero-clifss2.webp', 1600) }}')" aria-labelledby="lpr-{{ $i }}">
    <div class="wrap-wide reviews__inner">
        <h2 class="reviews__title lp-h2 lp-h2--white" id="lpr-{{ $i }}">{{ accent($b['title']) }}</h2>
        <div class="reviews__summary">
            <span class="stars" aria-hidden="true">@for ($s = 0; $s < 5; $s++)<x-icon name="star" />@endfor</span>
            <p>{{ setting('review_summary') }}</p>
        </div>
        <div class="carousel reviews__carousel" x-data="carousel({ autoplay: 6000 })">
            <ul class="carousel__track reviews__track" x-ref="track">
                @foreach ($reviews as $r)
                    <li class="carousel__slide"><x-review-card :review="$r" /></li>
                @endforeach
            </ul>
            <div class="carousel__dots reviews__dots" aria-hidden="true">
                <button type="button" class="pg-arrow pg-arrow--prev" tabindex="-1" @click="prev()"><svg viewBox="0 0 24 24" width="16" height="16" aria-hidden="true"><path d="M20 11H7.8l5.6-5.6L12 4l-8 8 8 8 1.4-1.4L7.8 13H20z" fill="currentColor"/></svg></button>
                <template x-for="n in pages"><button type="button" tabindex="-1" :class="{ 'is-active': index === n - 1 }" @click="go(n - 1)"></button></template>
                <button type="button" class="pg-arrow pg-arrow--next" tabindex="-1" @click="next()"><svg viewBox="0 0 24 24" width="16" height="16" aria-hidden="true"><path d="M4 11h12.2l-5.6-5.6L12 4l8 8-8 8-1.4-1.4 5.6-5.6H4z" fill="currentColor"/></svg></button>
            </div>
        </div>
    </div>
</section>
@endif
