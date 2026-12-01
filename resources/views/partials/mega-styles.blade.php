{{-- Two-column image-box mega menu (also used for "About Us"). Items alternate column order like the reference. --}}
@php $cols = [[], []]; foreach ($mega['items'] as $i => $it) { $cols[$i % 2][] = $it; } @endphp
<div class="mega mega--boxed" x-show="mega === '{{ $key }}'" x-cloak x-transition.opacity.duration.200ms @mouseenter="openMega('{{ $key }}')">
    <div class="mega__inner">
        @foreach ($cols as $col)
            <div class="mega-box-col">
                @foreach ($col as $it)
                    <div class="mega-box">
                        <a href="{{ u($it['url']) }}" tabindex="-1" aria-hidden="true">
                            <x-img :src="$it['image']" alt="" sizes="103px" class="mega-box__img {{ ! empty($it['wide']) ? 'mega-box__img--wide' : '' }}" />
                        </a>
                        <div>
                            <a href="{{ u($it['url']) }}" class="mega-box__title">{{ $it['title'] }}</a>
                            <p class="mega-box__text">{{ $it['text'] }}</p>
                        </div>
                    </div>
                @endforeach
            </div>
        @endforeach
    </div>
</div>
