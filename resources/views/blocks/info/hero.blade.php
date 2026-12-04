{{-- Older-template hero: dark band ("About Us") or photo ("Discover the best value"), with the quiz card in a red frame. --}}
@php
    $isPhoto = ($b['variant'] ?? 'photo') === 'photo';
    // The generic quiz headline is repeated on several pages; keep it as the visual title but give each page its own H1 (its name).
    $genericTitle = str_contains(strtolower($b['title']), 'discover the best value') && ($page->slug ?? 'home') !== 'home';
@endphp
<section class="ih {{ $isPhoto ? 'ih--photo' : 'ih--dark' }}" @if ($isPhoto) style="{{ bg_vars($b['image'] ?? 'images/wp/2026/06/moher.webp') }}" @endif aria-labelledby="ih-{{ $i }}">
    <div class="ih__inner">
        @if ($genericTitle)<h1 class="sr-only">{{ $page->title }}</h1>@endif
        <{{ $genericTitle ? 'p' : 'h1' }} class="ih__title" id="ih-{{ $i }}">{{ $b['title'] }}@if (! empty($b['title_highlight']))<br><span>{{ $b['title_highlight'] }}</span>@endif</{{ $genericTitle ? 'p' : 'h1' }}>
        @if (! empty($b['quiz']))
            <p class="quiz-flag"><span class="quiz-flag__text">Explore 100s Of Deals Today</span></p>
            <div class="ih__quiz">@include('home.hero-quiz')</div>
        @endif
    </div>
    @if (! empty($b['icons']))
        <ul class="ih__icons">
            @foreach ($b['icons'] as $ic)
                <li><x-img :src="$ic['image']" alt="" sizes="60px" /><strong>{{ $ic['title'] }}</strong><span>{{ $ic['text'] }}</span></li>
            @endforeach
        </ul>
    @endif
</section>
