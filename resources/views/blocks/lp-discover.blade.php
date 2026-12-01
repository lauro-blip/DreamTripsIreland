{{-- Image-tile grid (same design as the homepage "Discover the best of Ireland"). --}}
<section class="discover sec-pad-x" aria-labelledby="lpd-{{ $i }}">
    <div class="wrap-wide">
        <h2 class="lp-h2" id="lpd-{{ $i }}">{{ $b['title'] }}</h2>
        @if (! empty($b['text']))<p class="lp-lead">{{ $b['text'] }}</p>@endif
        <div class="discover__grid">
            @foreach ($b['tiles'] as $k => $tile)
                <figure class="dtile dtile--{{ $k + 1 }}">
                    <x-img :src="$tile['image']" :alt="$tile['title']" sizes="(max-width: 767px) 100vw, 650px" class="dtile__img" />
                    <figcaption class="dtile__cap">
                        @if (! empty($tile['region']))<span class="dtile__region">{{ $tile['region'] }}</span>@endif
                        <span class="dtile__title">{{ $tile['title'] }}</span>
                    </figcaption>
                </figure>
            @endforeach
        </div>
    </div>
</section>
