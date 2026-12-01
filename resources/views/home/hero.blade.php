@php
    // reused by landing pages: pass $hero (array) to override the homepage content
    $h = $hero ?? $page->c('hero');
    $h['micro'] = $h['micro'] ?? [['icon' => 'padlock-1', 'text' => 'Zero Obligation'], ['icon' => 'shield', 'text' => '100% Free'], ['icon' => 'hours-support', 'text' => '24hr Response']];
    $h['review_pill'] = $h['review_pill'] ?? setting('review_summary');
    $trust = $trust ?? (\App\Models\Page::bySlug('home')->c('trust.items', []));
@endphp
<section class="hero" aria-labelledby="hero-title">
    <div class="hero__bg" style="background-image:url('{{ bg_url($h['image'], 1600) }}')"></div>
    <div class="hero__content">
        <div class="review-pill">
            <span class="stars" aria-hidden="true">@for ($i = 0; $i < 5; $i++)<x-icon name="star" />@endfor</span>
            <p class="review-pill__text">{{ $h['review_pill'] }}</p>
        </div>
        <h1 class="hero__title" id="hero-title">{{ $h['title'] }}<br><span>{{ $h['title_highlight'] }}</span></h1>
        <p class="hero__sub">{{ $h['subtitle'] }}</p>

        @include('home.hero-quiz')

        <ul class="hero__micro">
            @foreach ($h['micro'] as $m)
                <li><x-ico :name="$m['icon']" />{{ $m['text'] }}</li>
            @endforeach
        </ul>
    </div>

    {{-- Trust bar: 4 columns on desktop, swipe carousel on mobile --}}
    <div class="trustbar" x-data="carousel({ autoplay: 4000 })">
        <div class="trustbar__inner">
            <ul class="trustbar__track" x-ref="track">
                @foreach ($trust as $t)
                    <li class="trust {{ ! $t['desktop'] ? 'trust--mobile-only' : '' }} {{ ! $t['mobile'] ? 'trust--desktop-only' : '' }}">
                        <span class="trust__icon"><x-ico :name="$t['icon']" /></span>
                        <span>
                            <span class="trust__title">{{ $t['title'] }}</span>
                            <span class="trust__text">{{ $t['text'] }}</span>
                        </span>
                    </li>
                @endforeach
            </ul>
            <div class="trustbar__dots" aria-hidden="true">
                <template x-for="i in pages"><button type="button" :class="{ 'is-active': index === i - 1 }" @click="go(i - 1)" tabindex="-1"></button></template>
            </div>
        </div>
    </div>
</section>
