@php
    $nav = \App\Support\Menus::get();
    $promo = \App\Models\Package::published()->where('is_featured', true)->ordered()->first()
        ?? \App\Models\Package::published()->where('slug', 'haunted-ireland')->first();
@endphp
<div id="mobile-menu" class="mmenu" x-data x-show="$store.mmenu.open" x-cloak role="dialog" aria-modal="true" aria-label="Menu"
     @keydown.escape.window="$store.mmenu.open = false" x-trap.noscroll="$store.mmenu.open">
    <div class="mmenu__backdrop" @click="$store.mmenu.open = false" x-show="$store.mmenu.open" x-transition.opacity></div>
    <div class="mmenu__panel" x-show="$store.mmenu.open" x-transition:enter="transition duration-300" x-transition:enter-start="-translate-x-full" x-transition:enter-end="translate-x-0">
        <div class="mmenu__head">
            <a href="{{ u('/') }}"><x-img src="images/wp/2023/10/dtitransparent-686fbae91b8b3-1.webp" alt="{{ setting('brand_name') }}" sizes="110px" /></a>
            <button type="button" class="mmenu__close" @click="$store.mmenu.open = false" aria-label="Close menu">✕</button>
        </div>

        {{-- Built from Admin > Menus (same items as the desktop menu; "Show on mobile" per item) --}}
        <ul class="mmenu__links">
            @foreach ($nav['main'] as $item)
                @continue(! empty($item['hidden']) || empty($item['mobile']))
                @if (! empty($item['mega']))
                    @php $panel = $nav['mega'][$item['mega']] ?? ['items' => []]; @endphp
                    <li x-data="{ o: false }">
                        <button type="button" @click="o = !o" :aria-expanded="o">{{ $item['label'] }} <i class="icon icon-right-arrow1 mmenu__chev" aria-hidden="true" :class="{ 'is-open': o }"></i></button>
                        <ul class="mmenu__sub" x-show="o" x-collapse>
                            @if (! empty($item['all_label']) && $item['url'])<li><a href="{{ u($item['url']) }}">{{ $item['all_label'] }}</a></li>@endif
                            @foreach ($panel['items'] as $it)
                                <li><a href="{{ u($it['url']) }}">{{ $it['title'] }}</a></li>
                            @endforeach
                            @foreach ($panel['mobile_extra'] ?? [] as $it)
                                <li><a href="{{ u($it['url']) }}">{{ $it['title'] }}</a></li>
                            @endforeach
                        </ul>
                    </li>
                @else
                    <li><a href="{{ u($item['url']) }}" @if (trim($item['url'], '/') === trim(request()->path(), '/')) aria-current="page" @endif>{{ $item['label'] }}</a></li>
                @endif
            @endforeach
        </ul>

        <div class="mmenu__btns">
            <button type="button" style="background:var(--color-orange-alt)" @click="$store.mmenu.open = false; $store.modal.open('quote')">{{ $nav['mobile_quote_button'] }}</button>
            <button type="button" style="background:var(--color-green-700)" @click="$store.mmenu.open = false; $store.modal.open('question')">{{ $nav['mobile_question_button'] }}</button>
        </div>

        @if ($promo)
            <div class="mmenu__promo">
                <x-img :src="$promo->card_image" :alt="$promo->title" sizes="154px" />
                <div class="mmenu__promo-body">
                    <a href="{{ $promo->url() }}" class="mmenu__promo-title">{{ $promo->title }}</a>
                    <span class="mmenu__promo-price">From {{ $promo->formatPrice($promo->price) }}</span>
                    <a href="{{ $promo->url() }}" class="mmenu__promo-more">More Info<span class="sr-only"> about {{ $promo->title }}</span>...</a>
                </div>
            </div>
        @endif

        <div class="mmenu__contacts">
            <a href="mailto:{{ setting('email') }}"><i class="icon icon-envelope2" aria-hidden="true"></i>{{ setting('email') }}</a>
            <a href="{{ phone_href() }}"><i class="icon icon-phone-handset" aria-hidden="true"></i>{{ setting('phone') }}</a>
        </div>
        <p class="mmenu__tagline">{{ $nav['mobile_tagline'] }}</p>

        <div class="mmenu__consultant">
            <h3>{{ $nav['mobile_consultant_title'] }}</h3>
            <p>{{ $nav['mobile_consultant_text'] }}</p>
        </div>
    </div>
</div>
