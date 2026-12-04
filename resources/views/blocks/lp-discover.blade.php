{{-- Image-tile grid (same design as the homepage "Discover the best of Ireland").
     6 tiles = the mosaic; 7 or 8 add a full/half-width row; 4 tiles = one row. A tile can carry a short text, and the block a button under every tile. --}}
@php
    $n = count($b['tiles']);
    $mode = $n === 4 ? 'four' : ($n >= 7 ? 'n'.min($n, 8) : 'mosaic');
@endphp
<section class="discover sec-pad-x" @if (! empty($b['title'])) aria-labelledby="lpd-{{ $i }}" @else aria-label="{{ $b['label'] ?? 'Destinations' }}" @endif>
    <div class="wrap-wide">
        @if (! empty($b['title']))<h2 class="lp-h2" id="lpd-{{ $i }}">{{ accent($b['title']) }}</h2>@endif
        @if (! empty($b['text']))<p class="lp-lead">{{ $b['text'] }}</p>@endif
        <div class="discover__grid discover__grid--{{ $mode }}">
            @foreach ($b['tiles'] as $k => $tile)
                <figure class="dtile {{ $mode === 'four' ? '' : 'dtile--'.($k + 1) }}">
                    <x-img :src="$tile['image']" :alt="$tile['title']" sizes="(max-width: 767px) 100vw, 650px" class="dtile__img" />
                    <figcaption class="dtile__cap">
                        @if (! empty($tile['region']))<span class="dtile__region">{{ $tile['region'] }}</span>@endif
                        <span class="dtile__title">{{ $tile['title'] }}</span>
                        @if (! empty($tile['text']))<span class="dtile__text">{{ $tile['text'] }}</span>@endif
                        @if (! empty($b['tile_button']))
                            <button type="button" class="dtile__btn" @click="$store.modal.open('{{ $b['tile_modal'] ?? 'question' }}')">{{ $b['tile_button'] }}</button>
                        @endif
                    </figcaption>
                </figure>
            @endforeach
        </div>
    </div>
</section>
