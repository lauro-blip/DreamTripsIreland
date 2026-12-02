{{-- Split hero: copy + bullets on the left, quiz card on the right. --}}
@once
    @push('preload'){!! preload_bg($b['image']) !!}@endpush
@endonce
<section class="lph" aria-labelledby="lph-title-{{ $i }}">
    <div class="lph__bg" style="{{ bg_vars($b['image']) }}"></div>
    <div class="lph__inner">
        <div class="lph__copy">
            @if (! empty($b['review_badge']))
                <p class="lph__badge lph__badge--reviews"><span class="stars" aria-hidden="true">@for ($s = 0; $s < 5; $s++)<x-icon name="star" />@endfor</span>{{ setting('review_summary') }}</p>
            @elseif (! empty($b['badge']))
                <p class="lph__badge"><i class="icon icon-star-1" aria-hidden="true"></i>{{ $b['badge'] }}</p>
            @endif
            <h1 class="lph__title" id="lph-title-{{ $i }}">{{ $b['title'] }} <span>{{ $b['title_highlight'] ?? '' }}</span></h1>
            @if (! empty($b['text']))<p class="lph__text">{{ $b['text'] }}</p>@endif
            @if (! empty($b['quote']['text']))
                <figure class="lph__quote">
                    @if (! empty($b['quote']['avatar']))<x-img :src="$b['quote']['avatar']" alt="" sizes="96px" class="lph__avatar" />@endif
                    <div>
                        <blockquote>{{ $b['quote']['text'] }}</blockquote>
                        <figcaption>- {{ $b['quote']['name'] }}</figcaption>
                    </div>
                </figure>
            @endif
            @if (! empty($b['bullets']))
                <ul class="lph__bullets">
                    @foreach ($b['bullets'] as $bullet)
                        <li><x-icon name="check-circle" />{{ $bullet }}</li>
                    @endforeach
                </ul>
            @endif
        </div>
        <div class="lph__card">
            <div class="lph__card-head">
                <h2 class="lph__card-title">{{ $b['card_title'] }}</h2>
                <p class="lph__card-review"><span class="stars" aria-hidden="true">@for ($s = 0; $s < 5; $s++)<x-icon name="star" />@endfor</span>{{ setting('review_summary') }}</p>
            </div>
            <div class="lph__quiz">@include('home.hero-quiz')</div>
            <div class="lph__card-foot">
                <ul>
                    <li><i class="icon icon-padlock-1" aria-hidden="true"></i>Zero Obligation</li>
                    <li><i class="icon icon-shield" aria-hidden="true"></i>100% Free</li>
                    <li><i class="icon icon-hours-support" aria-hidden="true"></i>24hr Response</li>
                </ul>
                @if (! empty($b['card_note']))<p>{{ $b['card_note'] }}</p>@endif
            </div>
        </div>
    </div>
</section>
