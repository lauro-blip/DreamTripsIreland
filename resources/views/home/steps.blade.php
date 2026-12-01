@php $s = $page->c('steps'); @endphp
<section class="steps sec-pad-x" aria-labelledby="steps-title">
    <div class="wrap-wide">
        <h2 class="h-caps steps__title" id="steps-title">{!! nl2br(e($s['title'])) !!}</h2>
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
                <template x-for="i in pages"><button type="button" tabindex="-1" :class="{ 'is-active': index === i - 1 }" @click="go(i - 1)"></button></template>
            </div>
        </div>
        <div class="text-center"><button type="button" class="btn steps__btn" @click="$store.modal.open('quote')">{{ $s['button'] }}</button></div>
    </div>
</section>
