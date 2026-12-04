@php $d = $page->c('discover'); $t = $d['tiles']; @endphp
<section class="discover sec-pad-x" aria-labelledby="discover-title">
    <div class="wrap-wide">
        <h2 class="h-caps discover__title" id="discover-title">{{ accent($d['title']) }}</h2>
        <p class="lead discover__text">{{ $d['text'] }}</p>
        <div class="discover__grid">
            @foreach ($t as $i => $tile)
                <figure class="dtile dtile--{{ $i + 1 }}">
                    <x-img :src="$tile['image']" :alt="$tile['title']" sizes="(max-width: 767px) 100vw, {{ $i < 3 ? '650px' : '427px' }}" class="dtile__img" />
                    <figcaption class="dtile__cap">
                        <span class="dtile__region">{{ $tile['region'] }}</span>
                        <span class="dtile__title {{ $i === 1 ? 'dtile__title--inter' : '' }}">{{ $tile['title'] }}</span>
                    </figcaption>
                </figure>
            @endforeach
        </div>
    </div>
</section>
