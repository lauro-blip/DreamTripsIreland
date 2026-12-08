{{-- Category package row: heading + counters + hairline + 3-up carousel of package cards. --}}
@props(['row', 'packages'])
<section class="pkgrow pkgrow--{{ $row['bg'] }} sec-pad-x" aria-labelledby="pkgrow-{{ $row['category'] }}">
    <div class="wrap-wide pkgrow__inner">
        <div class="pkgrow__head">
            <div class="pkgrow__intro">
                <p class="eyebrow">{{ $row['eyebrow'] }}</p>
                <h2 class="pkgrow__title" id="pkgrow-{{ $row['category'] }}">{{ accent($row['title']) }}</h2>
                <p class="pkgrow__text">{{ $row['text'] }}</p>
            </div>
            <dl class="pkgrow__stats">
                @foreach ($row['stats'] as $s)
                    <div class="stat" @if (is_numeric($s['value'])) x-data="counter({{ (int) $s['value'] }})" x-intersect.once="start()" @endif>
                        <dd class="stat__num"><span @if (is_numeric($s['value'])) x-text="value" @endif>{{ $s['value'] }}</span>{{ $s['suffix'] }}</dd>
                        <dt class="stat__label">{{ $s['label'] }}</dt>
                    </div>
                @endforeach
            </dl>
        </div>
        <hr class="pkgrow__rule">
        @if ($packages->isNotEmpty())
            <div class="carousel pkgrow__carousel" x-data="carousel({ autoplay: 5000 })" role="region" aria-roledescription="carousel" aria-label="{{ $row['title'] }}">
                <button type="button" class="carousel__arrow carousel__arrow--prev" @click="prev()" aria-label="Previous packages"><x-icon name="chevron-left" /></button>
                <ul class="carousel__track" x-ref="track">
                    @foreach ($packages as $pkg)
                        <li class="carousel__slide"><x-package-card :package="$pkg" :modal="$row['modal']" /></li>
                    @endforeach
                </ul>
                <button type="button" class="carousel__arrow carousel__arrow--next" @click="next()" aria-label="Next packages"><x-icon name="chevron-right" /></button>
                <div class="carousel__dashes" aria-hidden="true">
                    <button type="button" class="pg-arrow pg-arrow--prev" tabindex="-1" @click="prev()"><svg viewBox="0 0 24 24" width="16" height="16" aria-hidden="true"><path d="M20 11H7.8l5.6-5.6L12 4l-8 8 8 8 1.4-1.4L7.8 13H20z" fill="currentColor"/></svg></button>
                    <template x-for="i in pages"><button type="button" tabindex="-1" :class="{ 'is-active': index === i - 1 }" @click="go(i - 1)"></button></template>
                    <button type="button" class="pg-arrow pg-arrow--next" tabindex="-1" @click="next()"><svg viewBox="0 0 24 24" width="16" height="16" aria-hidden="true"><path d="M4 11h12.2l-5.6-5.6L12 4l8 8-8 8-1.4-1.4 5.6-5.6H4z" fill="currentColor"/></svg></button>
                </div>
            </div>
        @endif
    </div>
</section>
