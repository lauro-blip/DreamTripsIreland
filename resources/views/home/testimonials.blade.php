@php $t = $page->c('testimonials'); @endphp
<section class="reviews sec-pad-x" style="--reviews-bg:url('{{ bg_url($t['image'], 1600) }}')" aria-labelledby="reviews-title">
    <div class="wrap-wide reviews__inner">
        <h2 class="h-caps reviews__title" id="reviews-title">{{ $t['title'] }}</h2>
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
                <template x-for="i in pages"><button type="button" tabindex="-1" :class="{ 'is-active': index === i - 1 }" @click="go(i - 1)"></button></template>
            </div>
        </div>
    </div>
</section>
