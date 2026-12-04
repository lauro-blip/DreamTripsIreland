{{-- "Travel styles" — Self Drive / Coach / Chauffeur cards. Review counts from the reference are omitted (unverified). --}}
<section class="stst" aria-labelledby="stst-{{ $i }}">
    <div class="st-wrap">
        <h2 class="st-h2" id="stst-{{ $i }}">{{ accent($b['title']) }}</h2>
        @if (! empty($b['text']))<p class="st-lead">{{ $b['text'] }}</p>@endif
        <div class="stst__grid">
            @foreach ($b['cards'] as $c)
                <article class="stcard">
                    <div class="stcard__media">
                        @if (! empty($c['image']))<x-img :src="$c['image']" :alt="$c['title']" sizes="(max-width: 767px) 100vw, 400px" class="img-cover" />@endif
                        @if (! empty($c['icon_image']))<x-img :src="$c['icon_image']" alt="" sizes="60px" class="stcard__icon" />@endif
                    </div>
                    <div class="stcard__body">
                        <h3 class="stcard__title">{{ $c['title'] }}</h3>
                        <p class="stcard__tag"><i class="icon icon-calendar" aria-hidden="true"></i> Custom Built Itinerary</p>
                        <span class="stars stcard__stars" aria-hidden="true">@for ($s = 0; $s < 5; $s++)<x-icon name="star" />@endfor</span>
                        <p class="stcard__text">{{ $c['text'] }}</p>
                        <div class="stcard__btns">
                            <button type="button" class="st-btn-green" @click="$store.modal.open('{{ $c['modal'] ?? 'quote' }}')">Get a Quote</button>
                            <button type="button" class="st-btn-outline" @click="$store.modal.open('question')">Ask a Travel Expert</button>
                        </div>
                    </div>
                </article>
            @endforeach
        </div>
    </div>
</section>
