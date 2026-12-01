{{-- Older-template hero: dark band ("About Us") or photo ("Discover the best value"), with the quiz card in a red frame. --}}
@php $isPhoto = ($b['variant'] ?? 'photo') === 'photo'; @endphp
<section class="ih {{ $isPhoto ? 'ih--photo' : 'ih--dark' }}" @if ($isPhoto) style="background-image:url('{{ bg_url($b['image'] ?? 'images/wp/2026/06/moher.webp', 1600) }}')" @endif aria-labelledby="ih-{{ $i }}">
    <div class="ih__inner">
        <h1 class="ih__title" id="ih-{{ $i }}">{{ $b['title'] }}@if (! empty($b['title_highlight']))<br><span>{{ $b['title_highlight'] }}</span>@endif</h1>
        @if (! empty($b['quiz']))
            <p class="ih__sub">Explore 100s Of Deals Today</p>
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
