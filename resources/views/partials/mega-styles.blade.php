{{-- Dropdown panel of photo cards (also used for "About Us"). The whole card is the link. --}}
<div class="mega mega--cards" x-show="mega === '{{ $key }}'" x-cloak x-transition.opacity.duration.200ms @mouseenter="openMega('{{ $key }}')">
    <div class="mega__panel">
        <ul class="mgrid">
            @foreach ($mega['items'] as $it)
                <li>
                    <a href="{{ u($it['url']) }}" class="mcard" @if (request()->is(trim($it['url'], '/'))) aria-current="page" @endif>
                        <span class="mcard__media"><x-img :src="$it['image']" alt="" sizes="270px" /></span>
                        <span class="mcard__title">{{ $it['title'] }}<span class="mcard__arrow" aria-hidden="true">&rarr;</span></span>
                        <span class="mcard__text">{{ $it['text'] }}</span>
                    </a>
                </li>
            @endforeach
        </ul>
    </div>
</div>
