@php
    $nav = config('navigation');
    $promo = \App\Models\Package::published()->where('is_featured', true)->ordered()->first()
        ?? \App\Models\Package::published()->where('slug', 'haunted-ireland')->first();
@endphp
<div id="mobile-menu" class="mmenu" x-show="$store.mmenu.open" x-cloak role="dialog" aria-modal="true" aria-label="Menu"
     @keydown.escape.window="$store.mmenu.open = false" x-trap.noscroll="$store.mmenu.open">
    <div class="mmenu__backdrop" @click="$store.mmenu.open = false" x-show="$store.mmenu.open" x-transition.opacity></div>
    <div class="mmenu__panel" x-show="$store.mmenu.open" x-transition:enter="transition duration-300" x-transition:enter-start="-translate-x-full" x-transition:enter-end="translate-x-0">
        <div class="mmenu__head">
            <a href="{{ u('/') }}"><x-img src="images/wp/2023/10/dtitransparent-686fbae91b8b3-1.webp" alt="{{ setting('brand_name') }}" sizes="110px" /></a>
            <button type="button" class="mmenu__close" @click="$store.mmenu.open = false" aria-label="Close menu">✕</button>
        </div>

        @if ($promo)
            <div class="mmenu__promo">
                <x-img :src="$promo->card_image" :alt="$promo->title" sizes="154px" />
                <div class="mmenu__promo-body">
                    <a href="{{ $promo->url() }}" class="mmenu__promo-title">{{ $promo->title }}</a>
                    <span class="mmenu__promo-price">From {{ $promo->formatPrice($promo->price) }}</span>
                    <a href="{{ $promo->url() }}" class="mmenu__promo-more">More Info...</a>
                </div>
            </div>
        @endif

        <div class="mmenu__contacts">
            <a href="mailto:{{ setting('email') }}"><i class="icon icon-envelope2" aria-hidden="true"></i>{{ setting('email') }}</a>
            <a href="{{ phone_href() }}"><i class="icon icon-phone-handset" aria-hidden="true"></i>{{ setting('phone') }}</a>
        </div>
        <p class="mmenu__tagline">{{ $nav['mobile_tagline'] }}</p>
        <div class="mmenu__btns">
            <button type="button" style="background:var(--color-orange-alt)" @click="$store.mmenu.open = false; $store.modal.open('quote')">Get Instant Quote</button>
            <button type="button" style="background:var(--color-green-700)" @click="$store.mmenu.open = false; $store.modal.open('question')">Ask Us A Question</button>
        </div>

        <ul class="mmenu__links">
            <li><a href="{{ u('/self-drive/') }}">Self Drive</a></li>
            <li><a href="{{ u('/private-escorted/') }}">Chauffeur Driven</a></li>
            <li x-data="{ o: false }">
                <button type="button" @click="o = !o" :aria-expanded="o">Coach Tours <i class="icon icon-right-arrow1" aria-hidden="true" :style="o && 'transform:rotate(90deg)'"></i></button>
                <ul class="mmenu__sub" x-show="o" x-collapse>
                    <li><a href="{{ u('/coach-tours/') }}">All Coach Tours</a></li>
                    @foreach ($nav['mega']['coach']['items'] as $it)
                        <li><a href="{{ u($it['url']) }}">{{ $it['title'] }}</a></li>
                    @endforeach
                </ul>
            </li>
            <li x-data="{ o: false }">
                <button type="button" @click="o = !o" :aria-expanded="o">Travel Styles <i class="icon icon-right-arrow1" aria-hidden="true" :style="o && 'transform:rotate(90deg)'"></i></button>
                <ul class="mmenu__sub" x-show="o" x-collapse>
                    @foreach ($nav['mega']['styles']['items'] as $it)
                        <li><a href="{{ u($it['url']) }}">{{ $it['title'] }}</a></li>
                    @endforeach
                </ul>
            </li>
            <li x-data="{ o: false }">
                <button type="button" @click="o = !o" :aria-expanded="o">About Us <i class="icon icon-right-arrow1" aria-hidden="true" :style="o && 'transform:rotate(90deg)'"></i></button>
                <ul class="mmenu__sub" x-show="o" x-collapse>
                    @foreach ($nav['mega']['about']['items'] as $it)
                        <li><a href="{{ u($it['url']) }}">{{ $it['title'] }}</a></li>
                    @endforeach
                    <li><a href="{{ u('/contact-us/') }}">Contact Us</a></li>
                </ul>
            </li>
        </ul>

        <div class="mmenu__consultant">
            <h3>{{ $nav['mobile_consultant_title'] }}</h3>
            <p>{{ $nav['mobile_consultant_text'] }}</p>
        </div>
    </div>
</div>
