<section class="stga" aria-labelledby="stga-{{ $i }}">
    <div class="st-wrap">
        <h2 class="st-h2 stga__title" id="stga-{{ $i }}">{{ accent($b['title']) }}</h2>
        @if (! empty($b['text']))<p class="st-lead">{{ $b['text'] }}</p>@endif
        <div class="stga__grid">
            @foreach ($b['tiles'] as $t)
                <figure class="stga__tile">
                    <x-img :src="$t['image']" :alt="$t['title']" sizes="(max-width: 767px) 50vw, 400px" class="img-cover" />
                    <figcaption>{{ $t['title'] }}</figcaption>
                </figure>
            @endforeach
        </div>
    </div>
</section>
