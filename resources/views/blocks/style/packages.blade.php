{{--
    Travel-style package cards. Prices come from the packages table (single source of truth).
    The reference's "N people booked today / Deal ends today / Only N hours left" badges are not shown:
    they are only displayed when an admin enters a truthful urgency_note on the package (CONFIRM).
--}}
@php
    $slugs = collect($b['cards'])->pluck('package')->filter()->values()->all();
    $pk = \App\Models\Package::published()->whereIn('slug', $slugs)->get()->keyBy('slug');
@endphp
<section class="stpk" aria-labelledby="stpk-{{ $i }}">
    <div class="st-wrap">
        <h2 class="st-h2 {{ strlen($b['title']) > 80 ? 'st-h2--small' : '' }}" id="stpk-{{ $i }}">{{ $b['title'] }}</h2>
        @if (! empty($b['text']))<p class="st-lead">{{ $b['text'] }}</p>@endif
        <div class="stpk__grid">
            @foreach ($b['cards'] as $c)
                @php $p = $pk[$c['package'] ?? ''] ?? null; @endphp
                @continue(! $p)
                <article class="spcard">
                    <div class="spcard__media">
                        <x-img :src="$p->card_image" :alt="$p->title" sizes="(max-width: 767px) 100vw, 400px" class="img-cover" />
                        @if ($p->hasValidDiscount())
                            <span class="spcard__off">{{ $p->formatPrice($p->original_price - $p->price) }}<br>OFF</span>
                        @endif
                    </div>
                    <div class="spcard__body">
                        <div class="spcard__head">
                            <div>
                                <h3 class="spcard__title"><a href="{{ $p->url() }}">{{ $c['title'] }}</a></h3>
                                <span class="stars spcard__stars" aria-hidden="true">@for ($s = 0; $s < 5; $s++)<x-icon name="star" />@endfor</span>
                            </div>
                            <div class="spcard__price">
                                @if ($p->hasValidDiscount())<s>From {{ $p->formatPrice($p->original_price) }}</s>@endif
                                <strong>From<br>{{ $p->formatPrice($p->price) }}</strong>
                            </div>
                        </div>
                        <ul class="spcard__features">@foreach ($c['features'] as $f)<li>{{ $f }}</li>@endforeach</ul>
                        @if (! empty($c['description']))<p class="spcard__text">{{ $c['description'] }}</p>@endif
                        <div class="stcard__btns">
                            <button type="button" class="st-btn-green" @click="$store.modal.open('quote', { id: {{ $p->id }}, name: @js($p->title) })">Get a Quote</button>
                            <button type="button" class="st-btn-outline" @click="$store.modal.open('question', { id: {{ $p->id }}, name: @js($p->title) })">Ask a Travel Expert</button>
                        </div>
                    </div>
                </article>
            @endforeach
        </div>
        @if (! empty($b['note']))<p class="stpk__note"><i class="icon icon-bulb" aria-hidden="true"></i> {{ $b['note'] }}</p>@endif
    </div>
</section>
