    {{-- Trust bar: 4 columns on desktop, swipe carousel on mobile --}}
    <div class="trustbar" x-data="carousel({ autoplay: 4000 })">
        <div class="trustbar__inner">
            <ul class="trustbar__track" x-ref="track">
                @foreach ($trust as $t)
                    <li class="trust {{ ! $t['desktop'] ? 'trust--mobile-only' : '' }} {{ ! $t['mobile'] ? 'trust--desktop-only' : '' }}">
                        <span class="trust__icon"><x-ico :name="$t['icon']" /></span>
                        <span>
                            <span class="trust__title">{{ $t['title'] }}</span>
                            <span class="trust__text">{{ $t['text'] }}</span>
                        </span>
                    </li>
                @endforeach
            </ul>
            <div class="trustbar__dots" aria-hidden="true">
                <button type="button" class="pg-arrow pg-arrow--prev" tabindex="-1" @click="prev()"><svg viewBox="0 0 24 24" width="16" height="16" aria-hidden="true"><path d="M20 11H7.8l5.6-5.6L12 4l-8 8 8 8 1.4-1.4L7.8 13H20z" fill="currentColor"/></svg></button>
                <template x-for="i in pages"><button type="button" :class="{ 'is-active': index === i - 1 }" @click="go(i - 1)" tabindex="-1"></button></template>
                <button type="button" class="pg-arrow pg-arrow--next" tabindex="-1" @click="next()"><svg viewBox="0 0 24 24" width="16" height="16" aria-hidden="true"><path d="M4 11h12.2l-5.6-5.6L12 4l8 8-8 8-1.4-1.4 5.6-5.6H4z" fill="currentColor"/></svg></button>
            </div>
        </div>
    </div>
