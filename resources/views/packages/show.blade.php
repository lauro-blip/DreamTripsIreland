{{-- Package detail — mirrors the live /package/<slug>/ template (navy page, white rounded panels, Inter). --}}
@extends('layouts.site', ['seo' => $seo, 'bodyClass' => 'page-package'])

@php
    $p = $package;
    $hero = $p->hero_image ?: $p->card_image;
@endphp

@push('preload')
    {!! preload_bg($hero) !!}
@endpush
@push('schema')
    <script type="application/ld+json">{!! json_encode(\App\Support\Schema::trip($p), JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) !!}</script>
    @if ($p->faqs->isNotEmpty())
        <script type="application/ld+json">{!! json_encode(\App\Support\Schema::faq($p->faqs), JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) !!}</script>
    @endif
@endpush

@section('content')
@php
    $price = $p->formatPrice($p->price);
    $expect = $p->what_to_expect ?: ['Local Irish Guides', '5 Star Rated on Google', 'Guaranteed Departures', 'Expertly Designed Itineraries'];
    $modalContext = \Illuminate\Support\Js::from(['id' => $p->id, 'name' => $p->title]);
    $hasMore = $p->description && $p->description !== $p->short_description;
    $inclusions = $p->inclusions_detail ?: $p->cardInclusions();
    $tabs = array_filter([
        'includes' => $inclusions ? 'Package Inclusions' : null,
        'itinerary' => 'Itinerary',
        'highlights' => $p->highlights ? 'Highlights' : null,
        'overnights' => $p->overnights ? 'Overnights' : null,
        'map' => $p->map_image ? 'Map' : null,
        'gallery' => $p->images->isNotEmpty() ? 'Gallery' : null,
        'faq' => $p->faqs->isNotEmpty() ? 'FAQ' : null,
        'enquire' => 'Enquire',
    ]);
@endphp
<div class="pkx">
    <section class="pkx-hero" style="{{ bg_vars($hero) }}">
        <div class="pkx-wrap pkx-hero__grid">
            <div class="pkx-hero__copy">
            <h1 class="pkx-hero__title">{{ $p->title }}</h1>
            <p class="pkx-hero__rating" aria-label="Rated {{ setting('google_rating') }} out of 5 on Google">
                <span class="pk-stars" aria-hidden="true">@for ($i = 0; $i < 5; $i++)<x-icon name="star" />@endfor</span>
                <strong>{{ setting('google_rating') }}</strong> Google Customer Reviews
            </p>
            </div>
            {{-- Homepage quiz; the lead is saved against this package --}}
            <div class="pkx-hero__side">
            <h2 class="quiz-flag"><span class="quiz-flag__text">Plan This Trip</span></h2>
            <div class="lph__card pkx-hero__quiz">
                <div class="lph__quiz">@include('home.hero-quiz', ['quizPackage' => $p])</div>
            </div>
            </div>
        </div>
    </section>

    <nav class="pkx-tabs" aria-label="On this page">
        <ul class="pkx-wrap">@foreach ($tabs as $id => $label)<li><a href="#{{ $id }}">{{ $label }}</a></li>@endforeach</ul>
    </nav>

    <div class="pkx-wrap pkx-layout">
        <aside class="pkx-book" aria-label="Price and booking">
            <div class="pkx-book__price">
                <span class="pkx-book__from">From</span>
                <strong>{{ $price }}</strong>
                @if ($p->hasValidDiscount())<s>{{ $p->formatPrice($p->original_price) }}</s>@endif
            </div>
            <h2 class="pkx-book__head">What to expect</h2>
            <ul class="pkx-ticks">@foreach ($expect as $item)<li><x-icon name="check-circle" />{{ $item }}</li>@endforeach</ul>
            <a href="#enquire" class="btn pkx-book__btn">Check Availability</a>
            <button type="button" class="pkx-book__ask" @click="$store.modal.open('question', {{ $modalContext }})">Ask a question</button>
            @if ($p->people_booked || $p->scarcity || $p->reviews_text)
                <ul class="pkx-proof">
                    @if ($p->people_booked)<li>{{ $p->people_booked }}</li>@endif
                    @if ($p->scarcity)<li>{{ $p->scarcity }}</li>@endif
                    @if ($p->reviews_text)<li>@if ($p->review_link)<a href="{{ $p->review_link }}" target="_blank" rel="noopener">{{ $p->reviews_text }}</a>@else{{ $p->reviews_text }}@endif</li>@endif
                </ul>
            @endif
        </aside>

        <div class="pkx-main">
            @if ($inclusions)
                <section class="pkx-card" id="includes" aria-labelledby="pkx-includes">
                    <h2 class="pkx-h2" id="pkx-includes">{{ accent('Package Inclusions') }}</h2>
                    <ul class="pkx-ticks {{ $p->inclusions_detail ? '' : 'pkx-ticks--cols' }}">@foreach ($inclusions as $inc)<li><x-icon name="check-circle" />{{ $inc }}</li>@endforeach</ul>
                </section>
            @endif

            {{-- Overview text and picture, followed by the day-by-day plan once days are entered in the package editor --}}
            <section class="pkx-card" id="itinerary" aria-labelledby="pkx-itinerary">
                <h2 class="pkx-h2" id="pkx-itinerary">{{ accent('Detailed Itinerary') }}</h2>
                @if ($p->short_description)<p class="pkx-lead">{{ $p->short_description }}</p>@endif
                @if ($hasMore)<div class="pkx-text prose-dti">{!! $p->description !!}</div>@endif
                @if ($p->itinerary_image)
                    <x-img :src="$p->itinerary_image" :alt="$p->image_alt ?: $p->title" sizes="(max-width: 1024px) 100vw, 760px" class="pkx-photo" />
                @endif
                @if ($p->itineraryDays->isNotEmpty())
                    <ol class="pkx-days">
                        @foreach ($p->itineraryDays as $d)
                            <li>
                                <details @if ($loop->first || $d->is_show_first) open @endif>
                                    <summary><span class="pkx-days__num">Day {{ $d->day_label ?: $d->day_number }}</span><h3>{{ $d->title }}</h3></summary>
                                    <div class="pkx-days__body">
                                        @if ($d->content_title)<h4>{{ $d->content_title }}</h4>@endif
                                        @if ($d->description)<div>{!! $d->contentHtml() !!}</div>@endif
                                        @if ($d->image_one || $d->image_two)<div class="pkx-days__imgs">@foreach (array_filter([$d->image_one, $d->image_two]) as $dayImg)<x-img :src="$dayImg" :alt="$d->title" sizes="(max-width: 1024px) 100vw, 360px" class="pkx-days__img" />@endforeach</div>@endif
                                        @if ($d->overnight)<p class="pkx-days__night">Overnight: {{ $d->overnight }}</p>@endif
                                    </div>
                                </details>
                            </li>
                        @endforeach
                    </ol>
                @endif
            </section>

            @if ($p->highlights)
                <section class="pkx-card" id="highlights" aria-labelledby="pkx-highlights">
                    <h2 class="pkx-h2" id="pkx-highlights">{{ accent('Tour Highlights') }}</h2>
                    <ul class="pkx-ticks pkx-ticks--cols">@foreach ($p->highlights as $h)<li><x-icon name="check-circle" />{{ $h }}</li>@endforeach</ul>
                </section>
            @endif

            @if ($p->overnights)
                <section class="pkx-card" id="overnights" aria-labelledby="pkx-overnights">
                    <h2 class="pkx-h2" id="pkx-overnights">{{ accent('Your Overnights') }}</h2>
                    <ul class="pkx-nights">
                        @foreach ($p->overnights as $o)
                            <li><strong>{{ $o['place'] }}</strong>@if (! empty($o['nights']))<span>{{ $o['nights'] }} {{ \Illuminate\Support\Str::plural('night', (int) $o['nights']) }}</span>@endif</li>
                        @endforeach
                    </ul>
                </section>
            @endif

            @if ($p->map_image)
                <section class="pkx-card" id="map" aria-labelledby="pkx-map">
                    <h2 class="pkx-h2" id="pkx-map">{{ accent('Route Map') }}</h2>
                    <x-img :src="$p->map_image" alt="Route map for {{ $p->title }}" sizes="(max-width: 1024px) 100vw, 760px" class="pkx-map" />
                </section>
            @endif

            @if ($p->images->isNotEmpty())
                <section class="pkx-card" id="gallery" aria-labelledby="pkx-gallery">
                    <h2 class="pkx-h2" id="pkx-gallery">{{ accent('Photo Gallery') }}</h2>
                    <div class="pkx-gallery">@foreach ($p->images as $img)<x-img :src="$img->path" :alt="$img->alt ?: $p->title" sizes="(max-width: 767px) 50vw, 250px" />@endforeach</div>
                </section>
            @endif

            @if ($p->faqs->isNotEmpty())
                <section class="pkx-card" id="faq" aria-labelledby="pkx-faq">
                    <h2 class="pkx-h2" id="pkx-faq">{{ accent('Frequently Asked Questions') }}</h2>
                    <x-faq-list :faqs="$p->faqs" />
                </section>
            @endif

            {{-- Enquiry form (package id + name submitted with the enquiry) --}}
            <section class="pkx-card" id="enquire" aria-labelledby="pkx-enquire">
                <h2 class="pkx-h2" id="pkx-enquire">{{ accent('Enquire About This Tour') }}</h2>
                <p class="pkx-text">Check availability and start your booking…</p>
                <x-enquiry-form form="package" :package="$p" />
            </section>
        </div>
    </div>
</div>

{{-- Reviews and travel guide: the homepage sections --}}
@php $home = \App\Models\Page::bySlug('home'); @endphp
@if ($testimonials->isNotEmpty() && $home?->c('testimonials'))
    @include('home.testimonials', ['blk' => $home->c('testimonials')])
@endif
@include('blocks.info.home_blog', ['b' => ['title' => $home?->c('blog.title') ?? 'Explore Our Travel Guide']])
@endsection
