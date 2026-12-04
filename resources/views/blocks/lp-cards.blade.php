{{--
    Generic card grid for landing pages. `variant`:
      cards  (default) image on top, optional icon image, title, text and up to two buttons (travel styles)
      tiles  full-image tiles with the title (and text / a button) on top of the photo (destinations, gallery)
      info   rows of icon image + text, with an optional highlighted note underneath (important information)
    Card buttons: quote_button / question_button (+ quote_modal / question_modal popup keys). A block-level `button` + `modal` sits under the grid.
--}}
@php $variant = $b['variant'] ?? 'cards'; @endphp
<section class="lpk lpk--{{ $variant }} sec-pad-x" @if (! empty($b['title'])) aria-labelledby="lpk-{{ $i }}" @else aria-label="{{ $b['label'] ?? 'Destinations' }}" @endif>
    <div class="wrap-wide">
        @if (! empty($b['title']))<h2 class="lp-h2" id="lpk-{{ $i }}">{{ accent($b['title']) }}</h2>@endif
        @if (! empty($b['text']))<p class="lp-lead">{{ $b['text'] }}</p>@endif

        @if ($variant === 'info')
            <ul class="lpk__info">
                @foreach ($b['cards'] as $c)
                    <li>@if (! empty($c['icon_image']))<x-img :src="$c['icon_image']" alt="" sizes="52px" class="lpk__info-img" />@endif<span>{{ $c['text'] }}</span></li>
                @endforeach
            </ul>
            @if (! empty($b['note']))<p class="lpk__note">{{ $b['note'] }}</p>@endif
        @elseif ($variant === 'tiles')
            <div class="lpk__grid lpk__grid--tiles lpk__grid--{{ count($b['cards']) > 4 ? 'many' : 'four' }}">
                @foreach ($b['cards'] as $c)
                    <figure class="lpk__tile">
                        <x-img :src="$c['image']" :alt="$c['title']" sizes="(max-width: 767px) 50vw, 330px" class="lpk__tile-img" />
                        <figcaption class="lpk__tile-cap">
                            <span class="lpk__tile-title">{{ $c['title'] }}</span>
                            @if (! empty($c['text']))<span class="lpk__tile-text">{{ $c['text'] }}</span>@endif
                            @if (! empty($b['tile_button']))
                                <button type="button" class="lpk__tile-btn" @click="$store.modal.open('{{ $b['tile_modal'] ?? 'question' }}')">{{ $b['tile_button'] }}</button>
                            @endif
                        </figcaption>
                    </figure>
                @endforeach
            </div>
        @else
            <div class="lpk__grid lpk__grid--cards">
                @foreach ($b['cards'] as $c)
                    <article class="lpk__card">
                        @if (! empty($c['image']))
                            <div class="lpk__media">
                                <x-img :src="$c['image']" :alt="$c['title']" sizes="(max-width: 767px) 100vw, 420px" class="img-cover" />
                                @if (! empty($c['icon_image']))<x-img :src="$c['icon_image']" alt="" sizes="60px" class="lpk__icon" />@endif
                            </div>
                        @endif
                        <div class="lpk__body">
                            <h3 class="lpk__title">{{ $c['title'] }}</h3>
                            @if (! empty($c['text']))<p class="lpk__text">{{ $c['text'] }}</p>@endif
                            <div class="lpk__btns">
                                @if (! empty($c['quote_button']))<button type="button" class="btn btn-card" @click="$store.modal.open('{{ $c['quote_modal'] ?? 'quote' }}')">{{ $c['quote_button'] }}</button>@endif
                                @if (! empty($c['question_button']))<button type="button" class="btn btn-card btn-card--outline" @click="$store.modal.open('{{ $c['question_modal'] ?? 'question' }}')">{{ $c['question_button'] }}</button>@endif
                            </div>
                        </div>
                    </article>
                @endforeach
            </div>
        @endif

        @if (! empty($b['button']))
            <div class="text-center lpk__foot"><button type="button" class="btn btn-wide lpw__btn" @click="$store.modal.open('{{ $b['modal'] ?? 'quote' }}')">{{ $b['button'] }}</button></div>
        @endif
    </div>
</section>
