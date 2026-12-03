@php
    // reused by landing pages: pass $hero (array) to override the homepage content
    $h = $hero ?? $page->c('hero');
    // "Zero Obligation" / "100% Free" / "24hr Response" sit at the bottom of the quiz box; anything left in `micro` stays under it in the hero.
    $quizPoints = $h['quiz_points'] ?? [['icon' => 'padlock-1', 'text' => 'Zero Obligation'], ['icon' => 'shield', 'text' => '100% Free'], ['icon' => 'hours-support', 'text' => '24hr Response']];
    $inQuiz = array_column($quizPoints, 'text');
    $h['micro'] = array_values(array_filter($h['micro'] ?? [], fn ($m) => ! in_array($m['text'], $inQuiz, true)));
    // the subtitle ("Explore 100s of Deals Today") is the quiz box heading
    $quizHead = $h['subtitle'] ?? null;
    $h['review_pill'] = $h['review_pill'] ?? setting('review_summary');
    $trust = $trust ?? (\App\Models\Page::bySlug('home')->c('trust.items', []));
@endphp
<section class="hero" aria-labelledby="hero-title">
    <div class="hero__bg" style="{{ bg_vars($h['image']) }}"></div>
    <div class="hero__content">
        <div class="review-pill">
            <span class="stars" aria-hidden="true">@for ($i = 0; $i < 5; $i++)<x-icon name="star" />@endfor</span>
            <p class="review-pill__text">{{ $h['review_pill'] }}</p>
        </div>
        {{-- sub-pages that reuse the generic headline get their own H1 (the page name) and keep the headline as a styled paragraph --}}
        @if (! empty($pageH1))<h1 class="sr-only">{{ $pageH1 }}</h1>@endif
        <{{ ! empty($pageH1) ? 'p' : 'h1' }} class="hero__title" id="hero-title">{{ $h['title'] }}<br><span>{{ $h['title_highlight'] }}</span></{{ ! empty($pageH1) ? 'p' : 'h1' }}>
        @include('home.hero-quiz', ['quizHead' => $quizHead, 'quizPoints' => $quizPoints])

        @if ($h['micro'])
            <ul class="hero__micro">
                @foreach ($h['micro'] as $m)
                    <li><x-ico :name="$m['icon']" />{{ $m['text'] }}</li>
                @endforeach
            </ul>
        @endif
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
                <button type="button" class="pg-arrow pg-arrow--prev" tabindex="-1" @click="prev()"><svg viewBox="0 0 24 24" width="16" height="16" aria-hidden="true"><path d="M20 11H7.8l5.6-5.6L12 4l-8 8 8 8 1.4-1.4L7.8 13H20z" fill="currentColor"/></svg></button>
                <template x-for="i in pages"><button type="button" :class="{ 'is-active': index === i - 1 }" @click="go(i - 1)" tabindex="-1"></button></template>
                <button type="button" class="pg-arrow pg-arrow--next" tabindex="-1" @click="next()"><svg viewBox="0 0 24 24" width="16" height="16" aria-hidden="true"><path d="M4 11h12.2l-5.6-5.6L12 4l8 8-8 8-1.4-1.4 5.6-5.6H4z" fill="currentColor"/></svg></button>
            </div>
        </div>
    </div>
</section>
