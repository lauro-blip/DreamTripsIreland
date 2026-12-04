@php $x = $page->c('experience'); @endphp
<section class="experience sec-pad-x" aria-labelledby="exp-title">
    <div class="wrap-wide experience__inner">
        @if (! empty($x['eyebrow']))<p class="eyebrow eyebrow--mark">{{ $x['eyebrow'] }}</p>@endif
        <h2 class="h-caps experience__title" id="exp-title">{{ accent($x['title']) }}</h2>
        <p class="lead experience__text">{{ $x['text'] }}</p>
        <div class="experience__carousel" x-data="carousel()">
        <div class="experience__grid" x-ref="track">
            @foreach ($x['cards'] as $c)
                <article class="xcard reveal" data-delay="{{ $loop->index * 150 }}">
                    <div class="xcard__media" style="background-image:url('{{ bg_url($c['image'], 480) }}')">
                        <div class="xcard__head">
                            <span class="xcard__icon"><x-ico :name="$c['icon']" /></span>
                            <div>
                                <h3 class="xcard__title">{{ $c['title'] }}</h3>
                                <p class="xcard__tag">{{ $c['tagline'] }}</p>
                            </div>
                        </div>
                    </div>
                    <div class="xcard__body">
                        <p class="xcard__text">{{ $c['text'] }}</p>
                        <a href="{{ u($c['url']) }}" class="link-arrow">More Info<span class="sr-only"> about {{ $c['title'] }}</span> <i class="icon icon-right-arrow2" aria-hidden="true"></i></a>
                        <div class="xcard__btns">
                            <button type="button" class="btn btn-card" @click="$store.modal.open('{{ $c['quote_modal'] }}')">Get A Quote</button>
                            <button type="button" class="btn btn-outline-gold" @click="$store.modal.open('{{ $c['question_modal'] }}')">Ask Us A Question</button>
                        </div>
                    </div>
                </article>
            @endforeach
        </div>
        <div class="carousel__dots experience__dots" aria-hidden="true">
            <button type="button" class="pg-arrow pg-arrow--prev" tabindex="-1" @click="prev()"><svg viewBox="0 0 24 24" width="16" height="16" aria-hidden="true"><path d="M20 11H7.8l5.6-5.6L12 4l-8 8 8 8 1.4-1.4L7.8 13H20z" fill="currentColor"/></svg></button>
            <template x-for="i in pages"><button type="button" tabindex="-1" :class="{ 'is-active': index === i - 1 }" @click="go(i - 1)"></button></template>
            <button type="button" class="pg-arrow pg-arrow--next" tabindex="-1" @click="next()"><svg viewBox="0 0 24 24" width="16" height="16" aria-hidden="true"><path d="M4 11h12.2l-5.6-5.6L12 4l8 8-8 8-1.4-1.4 5.6-5.6H4z" fill="currentColor"/></svg></button>
        </div>
        </div>
    </div>
</section>
