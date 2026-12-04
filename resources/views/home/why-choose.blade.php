@php $w = $blk ?? $page->c('why_choose'); @endphp
<section class="whychoose sec-pad-x" aria-labelledby="whychoose-title">
    <div class="wrap-wide">
        <p class="eyebrow text-center">{{ $w['eyebrow'] }}</p>
        <h2 class="h-caps whychoose__title" id="whychoose-title">{{ accent($w['title']) }}</h2>
        <p class="lead whychoose__text">{{ $w['text'] }}</p>
        <div class="carousel whychoose__carousel" x-data="carousel({ loop: false })">
        <div class="whychoose__grid carousel__track" x-ref="track">
            @foreach ($w['cards'] as $c)
                <div class="wcard reveal" data-delay="{{ $loop->index * 100 }}">
                    <span class="wcard__icon"><x-ico :name="$c['icon']" /></span>
                    <h3 class="wcard__title">{!! nl2br(e($c['title'])) !!}</h3>
                    <p class="wcard__text">{{ $c['text'] }}</p>
                </div>
            @endforeach
        </div>
        <div class="carousel__dashes carousel__dashes--green mobile-only" aria-hidden="true">
            <button type="button" class="pg-arrow pg-arrow--prev" tabindex="-1" @click="prev()"><svg viewBox="0 0 24 24" width="16" height="16" aria-hidden="true"><path d="M20 11H7.8l5.6-5.6L12 4l-8 8 8 8 1.4-1.4L7.8 13H20z" fill="currentColor"/></svg></button>
            <template x-for="i in pages"><button type="button" tabindex="-1" :class="{ 'is-active': index === i - 1 }" @click="go(i - 1)"></button></template>
            <button type="button" class="pg-arrow pg-arrow--next" tabindex="-1" @click="next()"><svg viewBox="0 0 24 24" width="16" height="16" aria-hidden="true"><path d="M4 11h12.2l-5.6-5.6L12 4l8 8-8 8-1.4-1.4 5.6-5.6H4z" fill="currentColor"/></svg></button>
        </div>
        </div>
        <div class="text-center"><button type="button" class="btn btn-wide" @click="$store.modal.open('quote')">{{ $w['button'] }}</button></div>
    </div>
</section>
