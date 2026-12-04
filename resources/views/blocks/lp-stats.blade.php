{{-- Stat strip under the hero. CONFIRM: figures are unverified (docs/reference/CONTENT_TO_CONFIRM.md). --}}
{{-- phones: one figure per slide, like the trust bar --}}
<section class="lps" aria-label="Key facts" x-data="carousel({ autoplay: 4000 })">
    <ul class="lps__grid" x-ref="track">
        @foreach ($b['items'] as $it)
            <li class="lps__item">
                <span class="lps__icon"><x-ico :name="$it['icon']" /></span>
                <span><strong class="lps__value">{{ $it['value'] }}</strong><span class="lps__label">{{ $it['label'] }}</span></span>
            </li>
        @endforeach
    </ul>
    <div class="trustbar__dots lps__dots" aria-hidden="true">
        <button type="button" class="pg-arrow pg-arrow--prev" tabindex="-1" @click="prev()"><svg viewBox="0 0 24 24" width="16" height="16" aria-hidden="true"><path d="M20 11H7.8l5.6-5.6L12 4l-8 8 8 8 1.4-1.4L7.8 13H20z" fill="currentColor"/></svg></button>
        <template x-for="n in pages"><button type="button" tabindex="-1" :class="{ 'is-active': index === n - 1 }" @click="go(n - 1)"></button></template>
        <button type="button" class="pg-arrow pg-arrow--next" tabindex="-1" @click="next()"><svg viewBox="0 0 24 24" width="16" height="16" aria-hidden="true"><path d="M4 11h12.2l-5.6-5.6L12 4l8 8-8 8-1.4-1.4 5.6-5.6H4z" fill="currentColor"/></svg></button>
    </div>
</section>
