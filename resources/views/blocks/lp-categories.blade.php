{{-- Coach Tours: sub-category cards (Small / Large / New coach tours). --}}
<section class="lpc sec-pad-x" aria-labelledby="lpc-{{ $i }}">
    <div class="wrap-wide">
        <h2 class="lp-h2" id="lpc-{{ $i }}">{{ accent($b['title']) }}</h2>
        @if (! empty($b['text']))<p class="lp-lead">{{ $b['text'] }}</p>@endif
        <div class="lpc__grid">
            @foreach ($b['cards'] as $c)
                <article class="xcard">
                    <div class="xcard__media" style="background-image:url('{{ bg_url($c['image'] ?? null, 480) }}')">
                        <div class="xcard__head">
                            <span class="xcard__icon">@if (! empty($c['icon_image']))<x-img :src="$c['icon_image']" alt="" sizes="48px" class="xcard__icon-img" />@else<x-ico :name="$c['icon'] ?: 'svg:bus'" />@endif</span>
                            <div><h3 class="xcard__title">{{ $c['title'] }}</h3><p class="xcard__tag">{{ $c['tagline'] }}</p></div>
                        </div>
                    </div>
                    <div class="xcard__body">
                        <p class="xcard__text">{{ $c['text'] }}</p>
                        @if (! empty($c['bullets']))
                            <ul class="lpc__bullets">@foreach ($c['bullets'] as $bl)<li>{{ $bl }}</li>@endforeach</ul>
                        @endif
                        @if (! empty($c['url']))<a href="{{ u($c['url']) }}" class="link-arrow">More Info<span class="sr-only"> about {{ $c['title'] }}</span> <i class="icon icon-right-arrow2" aria-hidden="true"></i></a>@endif
                        <div class="xcard__btns">
                            <button type="button" class="btn btn-card" @click="$store.modal.open('{{ $c['quote_modal'] ?? 'coach_quote' }}')">Get A Quote</button>
                            <button type="button" class="btn btn-outline-gold" @click="$store.modal.open('{{ $c['question_modal'] ?? 'coach_question' }}')">Ask Us A Question</button>
                        </div>
                    </div>
                </article>
            @endforeach
        </div>
    </div>
</section>
