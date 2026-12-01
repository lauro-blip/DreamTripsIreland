@php
    $nav = \App\Support\Menus::get();
    $logo = setting('logo');
    $headerLogo = 'images/wp/2023/10/dtitransparent-686fbae91b8b3-1.webp';
    $current = '/'.trim(request()->path(), '/');
    $current = $current === '/' ? '/' : $current.'/';
@endphp
<header class="site-header {{ $variant === 'home' ? 'site-header--home' : 'header--solid' }}"
        x-data="siteHeader" :class="{ 'is-stuck': stuck }" @keydown.escape.window="closeMega()">
    {{-- Top bar --}}
    <div class="topbar">
        <div class="topbar__inner">
            <div class="topbar__contacts">
                <a href="{{ phone_href() }}"><i class="icon icon-phone-handset" aria-hidden="true"></i><span>{{ setting('phone') }}</span></a>
                <span class="topbar__sep" aria-hidden="true"></span>
                <a href="mailto:{{ setting('email') }}"><i class="icon icon-envelope2" aria-hidden="true"></i><span>{{ setting('email') }}</span></a>
            </div>
            <button type="button" class="btn btn-enquire" @click="$store.modal.open('enquire')">{{ $nav['header_button'] }}</button>
        </div>
    </div>

    {{-- Nav row --}}
    <div class="navrow" @mouseleave="closeMega()">
        <div class="navrow__inner">
            <a href="{{ u('/') }}" class="navrow__logo" aria-label="{{ setting('brand_name') }} home">
                <x-img :src="$headerLogo" alt="{{ setting('brand_name') }}" :lazy="false" sizes="150px" />
            </a>
            <nav aria-label="Main">
                <ul class="mainnav">
                    @foreach ($nav['main'] as $item)
                        @continue(! empty($item['hidden']))
                        <li @if (! empty($item['mega'])) @mouseenter="openMega('{{ $item['mega'] }}')" @endif>
                            @if (! empty($item['mega']))
                                @if ($item['url'])
                                    <a href="{{ u($item['url']) }}" class="mainnav__link" @focus="openMega('{{ $item['mega'] }}')"
                                       :aria-expanded="mega === '{{ $item['mega'] }}'" aria-haspopup="true"
                                       @if ($current === $item['url']) aria-current="page" @endif>
                                        {{ $item['label'] }} <i class="icon icon-down-arrow1" aria-hidden="true"></i>
                                    </a>
                                @else
                                    <button type="button" class="mainnav__link" @click="toggleMega('{{ $item['mega'] }}')"
                                            :aria-expanded="mega === '{{ $item['mega'] }}'" aria-haspopup="true">
                                        {{ $item['label'] }} <i class="icon icon-down-arrow1" aria-hidden="true"></i>
                                    </button>
                                @endif
                                @include('partials.mega-'.$item['mega'], ['mega' => $nav['mega'][$item['mega']], 'key' => $item['mega']])
                            @else
                                <a href="{{ u($item['url']) }}" class="mainnav__link" @mouseenter="closeMega()" @focus="closeMega()"
                                   @if ($current === $item['url']) aria-current="page" @endif>{{ $item['label'] }}</a>
                            @endif
                        </li>
                    @endforeach
                </ul>
            </nav>
        </div>
    </div>

    {{-- Mobile bar --}}
    <div class="mobilebar">
        <a href="{{ u('/') }}" class="mobilebar__logo" aria-label="{{ setting('brand_name') }} home">
            <x-img :src="$headerLogo" alt="{{ setting('brand_name') }}" :lazy="false" sizes="117px" />
        </a>
        <button type="button" class="mobilebar__toggle" @click="$store.mmenu.open = true" aria-label="Open menu" aria-controls="mobile-menu" :aria-expanded="$store.mmenu.open">
            <i class="icon icon-menu-3" aria-hidden="true"></i>
        </button>
    </div>
</header>

@include('partials.mobile-menu')
