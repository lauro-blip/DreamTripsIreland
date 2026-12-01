@once @push('preload')<link rel="preload" as="image" href="{{ bg_url($b['image'], 1600) }}" fetchpriority="high">@endpush @endonce
<section class="sth" style="background-image:url('{{ bg_url($b['image'], 1600) }}')" aria-labelledby="sth-{{ $i }}">
    <div class="sth__inner">
        <div class="sth__left">
            @if (! empty($b['countdown']))
                <x-countdown :deadline="$b['deadline'] ?? null" class="sth__countdown" />
            @endif
            <div class="sth__titlebox">
                <h1 class="sth__title" id="sth-{{ $i }}">{{ $b['title'] }}</h1>
                @if (! empty($b['subtitle']))<p class="sth__sub">{{ $b['subtitle'] }}</p>@endif
            </div>
            @if (! empty($b['quote']['text']))
                <figure class="sth__quote">
                    @if (! empty($b['quote']['avatar']))<x-img :src="$b['quote']['avatar']" alt="" sizes="104px" class="sth__avatar" />@endif
                    <div>
                        <blockquote>{{ $b['quote']['text'] }}</blockquote>
                        <figcaption>- {{ $b['quote']['name'] }}</figcaption>
                    </div>
                </figure>
            @endif
        </div>
        <div class="sth__right">
            <div class="sth__survey">
                <h2 class="sth__survey-title">{{ $b['survey_title'] }}</h2>
                @if (! empty($b['survey_subtitle']))<p class="sth__survey-sub">{{ $b['survey_subtitle'] }}</p>@endif
                <div class="sth__quiz">@include('home.hero-quiz')</div>
            </div>
            <div class="sth__rating">
                <strong>Excellent</strong>
                <span class="stars" aria-hidden="true">@for ($s = 0; $s < 5; $s++)<x-icon name="star" />@endfor</span>
                <span class="sth__rating-count">{{ setting('google_review_count') }} reviews on</span>
                <x-icon name="google" class="sth__g" />
            </div>
        </div>
    </div>
</section>
