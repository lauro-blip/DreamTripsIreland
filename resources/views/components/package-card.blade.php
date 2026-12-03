{{-- Package card (homepage carousels + listing grids). Data comes from the packages table. --}}
@props(['package', 'modal' => 'quote', 'override' => []])
@php
    $p = $package;
    $cardTitle = $override['title'] ?? $p->title;                       // landing pages can show their own card title
    $inclusions = $override['features'] ?? $p->cardInclusions();         // ... inclusions
    $blurb = $override['description'] ?? null;                           // ... and a short description
@endphp
<article class="pcard">
    <div class="pcard__media" style="background-image:url('{{ bg_url($p->card_image, 480) }}')" role="img" aria-label="{{ $p->image_alt ?: $cardTitle }}">
        @if ($p->badge)<span class="pcard__badge">{{ $p->badge }}</span>@endif
        @if ($p->rating)
            <span class="pcard__stars" role="img" aria-label="{{ $p->rating }} star rated">
                @for ($i = 0; $i < $p->rating; $i++)<i class="icon icon-star-1" aria-hidden="true"></i>@endfor
            </span>
        @endif
    </div>
    <div class="pcard__body">
        @if ($p->durationLabel())<p class="pcard__eyebrow">{{ $p->durationLabel() }}</p>@endif
        <h3 class="pcard__title"><a href="{{ $p->url() }}">{{ $cardTitle }}</a></h3>
        @if ($blurb)<p class="pcard__desc">{{ $blurb }}</p>@endif
        @if ($blurb)
            {{-- the page's own description replaces the route / short description --}}
        @elseif ($p->routePlaces())
            <p class="pcard__route"><span>Route</span> {{ implode(' › ', $p->routePlaces()) }}</p>
        @elseif ($p->short_description)
            <p class="pcard__route">{{ $p->short_description }}</p>
        @endif
        <div class="pcard__price">
            @if ($p->hasValidDiscount())
                <s class="pcard__was"><span class="sr-only-focusable">Was </span>From {{ $p->formatPrice($p->original_price) }}</s>
            @endif
            <p class="pcard__now"><span>From </span>{{ $p->formatPrice($p->price) }}</p>
            @if ($p->hasValidDiscount() && $p->discount_label)
                <span class="pcard__off">{{ $p->discount_label }}</span>
            @endif
        </div>
        <hr class="pcard__rule">
        <p class="pcard__inc-title">Package Inclusions:</p>
        <ul class="pcard__inc">
            @foreach ($inclusions as $inc)
                <li>{{ $inc }}</li>
            @endforeach
        </ul>
        <div class="pcard__btns">
            <button type="button" class="btn btn-card-bold" @click="$store.modal.open('{{ $modal }}', { id: {{ $p->id }}, name: @js($p->title) })">Get A Quote</button>
            <a href="{{ $p->url() }}" class="btn btn-card btn-outline-white">More Info<span class="sr-only"> about {{ $cardTitle }}</span></a>
        </div>
    </div>
</article>
