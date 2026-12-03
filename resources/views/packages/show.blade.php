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
<div class="pkgpage">
    {{-- Hero --}}
    <section class="pk-hero" style="{{ bg_vars($hero) }}">
        <h1 class="pk-hero__title">{{ $p->title }}</h1>
        <i class="icon icon-map-marker1 pk-hero__pin" aria-hidden="true"></i>
        <div class="pk-hero__badge">
            <span class="pk-hero__rating" aria-label="Rated {{ setting('google_rating') }} out of 5">{{ setting('google_rating') }}
                <span class="pk-stars" aria-hidden="true">@for ($i = 0; $i < 5; $i++)<x-icon name="star" />@endfor</span>
            </span>
            <span class="pk-hero__g">Google</span>
            <span class="pk-hero__cr">Customer Reviews</span>
        </div>
    </section>

    {{-- Package includes / special offer --}}
    <section class="pk-panel pk-panel--includes" aria-labelledby="pk-includes">
        <h2 class="pk-panel__title" id="pk-includes">Package Includes</h2>
        <div class="pk-offer">
            <p class="pk-offer__head">
                <x-img src="images/wp/2024/09/Group-1-1.webp" alt="" sizes="26px" />
                <span>Special Offer</span>
                <x-img src="images/wp/2024/09/Group-140.webp" alt="" sizes="26px" />
            </p>
            <div class="pk-offer__body">
                <div>
                    <h3 class="pk-offer__expect"><x-img src="images/wp/2024/09/Group-138.webp" alt="" sizes="40px" /> What to expect</h3>
                    <ul class="pk-offer__list">
                        @foreach ($p->what_to_expect ?: ['Local Irish Guides', '5 Star Rated on Google', 'Guaranteed Departures', 'Expertly Designed Itineraries'] as $item)
                            <li>{{ $item }}</li>
                        @endforeach
                    </ul>
                </div>
                <div class="pk-offer__price-col">
                    <div class="pk-rosette">
                        @if ($p->hasValidDiscount())<s class="pk-rosette__was">{{ $p->formatPrice($p->original_price) }}</s>@endif
                        <span class="pk-rosette__from">From</span>
                        <span class="pk-rosette__now">{{ str_replace('$', '$ ', $p->formatPrice($p->price)) }}</span>
                    </div>
                    <a href="#enquire" class="pk-btn-green">Check Availability</a>
                    @if ($p->people_booked || $p->scarcity || $p->reviews_text)
                        <ul class="pk-proof">
                            @if ($p->people_booked)<li>{{ $p->people_booked }}</li>@endif
                            @if ($p->scarcity)<li>{{ $p->scarcity }}</li>@endif
                            @if ($p->reviews_text)<li>@if ($p->review_link)<a href="{{ $p->review_link }}" target="_blank" rel="noopener">{{ $p->reviews_text }}</a>@else{{ $p->reviews_text }}@endif</li>@endif
                        </ul>
                    @endif
                </div>
            </div>
        </div>
    </section>

    {{-- Detailed itinerary --}}
    <section class="pk-panel" aria-labelledby="pk-itinerary">
        <h2 class="pk-panel__title pk-panel__title--40" id="pk-itinerary">Detailed Itinerary</h2>
        @if ($p->short_description)<p class="pk-desc">{{ $p->short_description }}</p>@endif
        @if ($p->description && $p->description !== $p->short_description)<div class="pk-desc prose-dti">{!! $p->description !!}</div>@endif
        @if ($p->itinerary_image)
            <x-img :src="$p->itinerary_image" :alt="$p->image_alt ?: $p->title" sizes="(max-width: 1100px) 100vw, 1020px" class="pk-itin-img" />
        @endif
        <div class="pk-from"><span class="pk-from__label">From</span><span class="pk-from__price">{{ str_replace('$', '$ ', $p->formatPrice($p->price)) }}</span></div>
        @if ($p->itineraryDays->isNotEmpty())
            <ol class="pk-days">
                @foreach ($p->itineraryDays as $d)
                    <li><h3>Day {{ $d->day_number }}: {{ $d->title }}</h3>@if ($d->content_title)<h4 class="pk-days__sub">{{ $d->content_title }}</h4>@endif @if ($d->description)<div class="pk-days__body">{!! $d->contentHtml() !!}</div>@endif @foreach (array_filter([$d->image_one, $d->image_two]) as $dayImg)<x-img :src="$dayImg" :alt="$d->title" sizes="(max-width: 1100px) 100vw, 500px" class="pk-days__img" />@endforeach @if ($d->overnight)<p class="pk-days__night">Overnight: {{ $d->overnight }}</p>@endif</li>
                @endforeach
            </ol>
        @endif
        <hr class="pk-rule">
    </section>

    {{-- Highlights / overnights / map accordion --}}
    @if ($p->highlights || $p->overnights || $p->map_image || $p->images->isNotEmpty())
        <section class="pk-panel" aria-label="Tour details">
            <div class="pk-acc" x-data="{ open: 'highlights' }">
                @foreach (array_filter(['highlights' => $p->highlights ? 'Tour Highlights' : null, 'overnights' => $p->overnights ? 'Overnights' : null, 'map' => $p->map_image ? 'Map' : null, 'gallery' => $p->images->isNotEmpty() ? 'Gallery' : null]) as $key => $label)
                    <div class="pk-acc__item" :class="{ 'is-open': open === '{{ $key }}' }">
                        <h3><button type="button" class="pk-acc__btn" @click="open = open === '{{ $key }}' ? null : '{{ $key }}'" :aria-expanded="open === '{{ $key }}'" aria-controls="pk-acc-{{ $key }}">
                            {{ $label }}
                            <i class="icon" :class="open === '{{ $key }}' ? 'icon-up-arrow' : 'icon-down-arrow1'" aria-hidden="true"></i>
                        </button></h3>
                        <div class="pk-acc__body" id="pk-acc-{{ $key }}" x-show="open === '{{ $key }}'" x-collapse @if ($key !== 'highlights') x-cloak @endif>
                            @if ($key === 'highlights')
                                <ul>@foreach ($p->highlights as $h)<li>{{ $h }}</li>@endforeach</ul>
                            @elseif ($key === 'overnights')
                                <ul>@foreach ($p->overnights as $o)<li>{{ $o['place'] }}@if (! empty($o['nights'])) | {{ $o['nights'] }} {{ \Illuminate\Support\Str::plural('night', (int) $o['nights']) }}@endif</li>@endforeach</ul>
                            @elseif ($key === 'map')
                                <x-img :src="$p->map_image" alt="Route map for {{ $p->title }}" sizes="(max-width: 1100px) 100vw, 1000px" />
                            @else
                                <div class="pk-gallery">@foreach ($p->images as $img)<x-img :src="$img->path" :alt="$img->alt ?: $p->title" sizes="(max-width: 767px) 50vw, 330px" />@endforeach</div>
                            @endif
                        </div>
                    </div>
                @endforeach
            </div>
        </section>
    @endif

    @if ($p->faqs->isNotEmpty())
        <section class="pk-panel" aria-labelledby="pk-faq">
            <h2 class="pk-panel__title pk-panel__title--40" id="pk-faq">Frequently Asked Questions</h2>
            <x-faq-list :faqs="$p->faqs" />
        </section>
    @endif

    {{-- Enquiry form (package id + name submitted with the enquiry) --}}
    <section class="pk-panel" id="enquire" aria-labelledby="pk-enquire">
        <h2 class="pk-panel__title pk-panel__title--40" id="pk-enquire">Enquire Now!</h2>
        <p class="pk-enquire__sub">Check availability and start your booking…</p>
        <div class="pk-form"><x-enquiry-form form="package" :package="$p" /></div>
    </section>
</div>

{{-- What our customers are saying (verified reviews only) --}}
@if ($testimonials->isNotEmpty())
<section class="pk-reviews" aria-labelledby="pk-reviews">
    <h2 class="pk-reviews__title" id="pk-reviews">What Our Customers Are Saying</h2>
    <div class="g-badge" aria-label="Google rating {{ setting('google_rating') }} from {{ setting('google_review_count') }} reviews">
        <x-icon name="google" class="g-badge__g" />
        <span>
            <span class="g-badge__label">Google Rating</span>
            <span class="g-badge__score">{{ setting('google_rating') }} <span class="pk-stars" aria-hidden="true">@for ($i = 0; $i < 5; $i++)<x-icon name="star" />@endfor</span></span>
            <span class="g-badge__count">{{ setting('google_review_count') }} Reviews</span>
        </span>
    </div>
    <div class="carousel pk-reviews__carousel" x-data="carousel({ autoplay: 5000 })">
        <ul class="carousel__track pk-reviews__track" x-ref="track">
            @foreach ($testimonials as $r)
                <li class="carousel__slide">
                    <figure class="pk-rcard">
                        @if ($r->avatar)<x-img :src="$r->avatar" alt="" sizes="55px" class="pk-rcard__avatar" />@endif
                        <figcaption class="pk-rcard__name">{{ $r->name }}</figcaption>
                        <span class="pk-stars pk-rcard__stars" role="img" aria-label="{{ $r->rating }} out of 5 stars">@for ($i = 0; $i < $r->rating; $i++)<x-icon name="star" />@endfor</span>
                        <p class="pk-rcard__date">{{ $r->date_label }}</p>
                        <blockquote class="pk-rcard__text">{{ \Illuminate\Support\Str::limit($r->body, 220) }}</blockquote>
                    </figure>
                </li>
            @endforeach
        </ul>
    </div>
</section>
@endif

{{-- Travel guide --}}
@php $guide = \App\Models\Post::published()->with('categories')->limit(3)->get(); @endphp
@if ($guide->isNotEmpty())
<section class="pk-guide" aria-labelledby="pk-guide">
    <p class="pk-guide__kicker">Your Insider’s Guide to Ireland</p>
    <h2 class="pk-guide__title" id="pk-guide">Explore Our<br><span>Travel Guide</span></h2>
    <div class="pk-guide__grid">
        @foreach ($guide as $post)
            <article class="pk-post">
                <a href="{{ $post->url() }}" tabindex="-1" aria-hidden="true">@if ($post->featured_image)<x-img :src="$post->featured_image" alt="" sizes="(max-width: 767px) 100vw, 353px" class="pk-post__img" />@endif</a>
                <p class="pk-post__meta"><span>{{ $post->categories->first()?->name }}</span><time datetime="{{ $post->published_at?->toDateString() }}">{{ $post->published_at?->format('F j, Y') }}</time></p>
                <h3 class="pk-post__title"><a href="{{ $post->url() }}">{{ $post->title }}</a></h3>
                <hr>
                <a href="{{ $post->url() }}" class="pk-post__more">Read More<span class="sr-only"> about {{ $post->title }}</span></a>
            </article>
        @endforeach
    </div>
</section>
@endif

{{-- Review summary (the reference shows a reviews widget here; filled with verified reviews only) --}}
@if ($testimonials->isNotEmpty())
<section class="pk-summary" aria-label="Review summary">
    <div class="pk-summary__score">
        <strong>Excellent</strong>
        <span class="pk-stars" aria-hidden="true">@for ($i = 0; $i < 5; $i++)<x-icon name="star" />@endfor</span>
        <p>Based on {{ setting('google_review_count') }} reviews</p>
    </div>
    <div class="pk-summary__cards">
        @foreach ($testimonials->take(3) as $r)
            <figure class="pk-scard">
                <span class="pk-scard__date">{{ $r->date_label }}</span>
                <blockquote class="pk-scard__text">{{ \Illuminate\Support\Str::limit($r->body, 160) }}</blockquote>
                <hr>
                <figcaption class="pk-scard__name">{{ $r->name }}</figcaption>
            </figure>
        @endforeach
    </div>
</section>
@endif

{{-- Feature band --}}
<section class="pk-band" aria-label="Why travel with us">
    <ul class="pk-band__grid">
        @foreach ([['Frame-289413', 'Customer Support'], ['Frame-289413-1', 'Customizable Itineraries'], ['Frame-289413-2', 'Safety First Approaches'], ['Frame-289413-3', 'Experienced Local Guides']] as [$img, $label])
            <li><x-img :src="'images/wp/2024/09/'.$img.'.webp'" alt="" sizes="91px" /><span>{{ $label }}</span></li>
        @endforeach
    </ul>
</section>
@endsection
