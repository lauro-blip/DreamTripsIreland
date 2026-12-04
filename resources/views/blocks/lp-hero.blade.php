{{-- Single-column hero with the homepage quiz; compact so the quiz stays above the fold (client request 2026-12-04). --}}
@once
    @push('preload'){!! preload_bg($b['image']) !!}@endpush
@endonce
@php
    // The generic headline is repeated on several pages: keep it as the visual title but give each page its own H1 (its name).
    $generic = str_contains(strtolower($b['title'].' '.($b['title_highlight'] ?? '')), 'discover the best value');
    $titleTag = $generic ? 'p' : 'h1';
@endphp
<section class="hero lph lph--center" aria-labelledby="lph-title-{{ $i }}">
    <div class="hero__bg" style="{{ bg_vars($b['image']) }}"></div>
    <div class="hero__content">
        <p class="review-pill"><span class="stars" aria-hidden="true">@for ($s = 0; $s < 5; $s++)<x-icon name="star" />@endfor</span><span class="review-pill__text">{{ setting('review_summary') }}</span></p>
        @if ($generic)<h1 class="sr-only">{{ $page->title }}</h1>@endif
        <{{ $titleTag }} class="lph__title" id="lph-title-{{ $i }}">@if (! empty($b['title_highlight'])){{ $b['title'] }} <span>{{ $b['title_highlight'] }}</span>@else{{ accent($b['title']) }}@endif</{{ $titleTag }}>
        @if (! empty($b['text']))<p class="lph__text">{{ $b['text'] }}</p>@endif
        @if (! empty($b['card_title']))<p class="quiz-flag"><span class="quiz-flag__text">{{ $b['card_title'] }}</span></p>@endif
        @include('home.hero-quiz', ['quizHead' => null, 'quizPoints' => [['icon' => 'padlock-1', 'text' => 'Zero Obligation'], ['icon' => 'shield', 'text' => '100% Free'], ['icon' => 'hours-support', 'text' => '24hr Response']]])
    </div>
</section>
@if (! empty($b['icons']))
    {{-- the three reassurance points the older About Us hero carried --}}
    <div class="ih ih--dark lph-icons">
        <ul class="ih__icons">
            @foreach ($b['icons'] as $ic)
                <li><x-img :src="$ic['image']" alt="" sizes="60px" /><strong>{{ $ic['title'] }}</strong><span>{{ $ic['text'] }}</span></li>
            @endforeach
        </ul>
    </div>
@endif
