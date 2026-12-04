{{-- "Why choose us" cards. A card can have a font/SVG icon, an icon image, or none (perks); eyebrow, intro text and button are optional. --}}
<section class="lpw sec-pad-x" aria-labelledby="lpw-{{ $i }}">
    <div class="wrap-wide">
        @if (! empty($b['eyebrow']))<p class="lpw__eyebrow">{{ $b['eyebrow'] }}</p>@endif
        <h2 class="lp-h2" id="lpw-{{ $i }}">{{ accent($b['title']) }}</h2>
        @if (! empty($b['text']))<p class="lp-lead">{{ $b['text'] }}</p>@endif
        <div class="carousel" x-data="carousel({ loop: false })">
            <div class="lpw__grid carousel__track {{ count($b['cards']) === 3 ? 'lpw__grid--3' : '' }}" x-ref="track">
                @foreach ($b['cards'] as $c)
                    <div class="wcard lpw__card">
                        @if (! empty($c['icon_image']))
                            <x-img :src="$c['icon_image']" alt="" sizes="70px" class="lpw__img" />
                        @elseif (! empty($c['icon']))
                            <span class="wcard__icon"><x-ico :name="$c['icon']" /></span>
                        @elseif (! array_key_exists('icon', $c))
                            <span class="wcard__icon"><x-ico name="shield" /></span>
                        @endif
                        <h3 class="lpw__ctitle">{{ $c['title'] }}</h3>
                        <p class="lpw__ctext">{{ $c['text'] }}</p>
                    </div>
                @endforeach
            </div>
            <div class="carousel__dashes carousel__dashes--green mobile-only" aria-hidden="true">
                <button type="button" class="pg-arrow pg-arrow--prev" tabindex="-1" @click="prev()"><svg viewBox="0 0 24 24" width="16" height="16" aria-hidden="true"><path d="M20 11H7.8l5.6-5.6L12 4l-8 8 8 8 1.4-1.4L7.8 13H20z" fill="currentColor"/></svg></button>
                <template x-for="n in pages"><button type="button" tabindex="-1" :class="{ 'is-active': index === n - 1 }" @click="go(n - 1)"></button></template>
                <button type="button" class="pg-arrow pg-arrow--next" tabindex="-1" @click="next()"><svg viewBox="0 0 24 24" width="16" height="16" aria-hidden="true"><path d="M4 11h12.2l-5.6-5.6L12 4l8 8-8 8-1.4-1.4 5.6-5.6H4z" fill="currentColor"/></svg></button>
            </div>
        </div>
        @if (! empty($b['button']))
            <div class="text-center"><button type="button" class="btn btn-wide lpw__btn" @click="$store.modal.open('{{ $b['modal'] ?? 'quote' }}')">{{ $b['button'] }}</button></div>
        @endif
    </div>
</section>
