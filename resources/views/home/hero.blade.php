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
        @if (! empty($h['eyebrow']))<p class="eyebrow eyebrow--mark hero__eyebrow">{{ $h['eyebrow'] }}</p>@endif
        <{{ ! empty($pageH1) ? 'p' : 'h1' }} class="hero__title" id="hero-title">{{ $h['title'] }}<br><span>{{ $h['title_highlight'] }}</span></{{ ! empty($pageH1) ? 'p' : 'h1' }}>
        @if ($quizHead)<p class="quiz-flag"><span class="quiz-flag__text">{{ $quizHead }}</span></p>@endif
        @include('home.hero-quiz', ['quizHead' => null, 'quizPoints' => $quizPoints])

        @if ($h['micro'])
            <ul class="hero__micro">
                @foreach ($h['micro'] as $m)
                    <li><x-ico :name="$m['icon']" />{{ $m['text'] }}</li>
                @endforeach
            </ul>
        @endif
    </div>

    @include('home.trustbar')
</section>
