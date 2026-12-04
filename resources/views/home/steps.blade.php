@php $s = $blk ?? $page->c('steps'); @endphp
<section class="steps sec-pad-x" aria-labelledby="steps-title">
    <div class="wrap-wide">
        <h2 class="h-caps steps__title" id="steps-title">{{ accent($s['title']) }}</h2>
        <p class="lead steps__text">{{ $s['text'] }}</p>
        <div class="carousel steps__carousel" x-data="carousel()">
            <ol class="carousel__track steps__track" x-ref="track">
                @foreach ($s['items'] as $it)
                    <li class="carousel__slide">
                        <div class="scard reveal" data-delay="{{ 300 + $loop->index * 150 }}">
                            <span class="scard__num" aria-hidden="true">{{ $it['number'] }}</span>
                            <span class="scard__icon"><x-ico :name="$it['icon']" /></span>
                            <h3 class="scard__title"><span class="sr-only-focusable">Step {{ $loop->iteration }}: </span>{{ $it['title'] }}</h3>
                            <p class="scard__text">{{ $it['text'] }}</p>
                        </div>
                    </li>
                @endforeach
            </ol>
            <div class="carousel__dots steps__dots" aria-hidden="true">
                <button type="button" class="pg-arrow pg-arrow--prev" tabindex="-1" @click="prev()"><svg viewBox="0 0 24 24" width="16" height="16" aria-hidden="true"><path d="M20 11H7.8l5.6-5.6L12 4l-8 8 8 8 1.4-1.4L7.8 13H20z" fill="currentColor"/></svg></button>
                <template x-for="i in pages"><button type="button" tabindex="-1" :class="{ 'is-active': index === i - 1 }" @click="go(i - 1)"></button></template>
                <button type="button" class="pg-arrow pg-arrow--next" tabindex="-1" @click="next()"><svg viewBox="0 0 24 24" width="16" height="16" aria-hidden="true"><path d="M4 11h12.2l-5.6-5.6L12 4l8 8-8 8-1.4-1.4 5.6-5.6H4z" fill="currentColor"/></svg></button>
            </div>
        </div>
        <div class="text-center"><button type="button" class="btn steps__btn" @click="$store.modal.open('quote')">{{ $s['button'] }}</button></div>
    </div>
</section>
