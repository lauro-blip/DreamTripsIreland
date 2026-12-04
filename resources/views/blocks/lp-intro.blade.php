<section class="lpi lpi--img-{{ $b['image_side'] ?? 'left' }} sec-pad-x" aria-labelledby="lpi-{{ $i }}">
    <div class="lpi__inner">
        @if (! empty($b['image']))
            <div class="lpi__media {{ ($b['image_fit'] ?? '') === 'contain' ? 'lpi__media--contain' : '' }}"><x-img :src="$b['image']" :alt="$b['title']" sizes="(max-width: 767px) 100vw, 630px" class="img-cover" /></div>
        @endif
        <div class="lpi__body">
            <h2 class="lpi__title" id="lpi-{{ $i }}">{{ accent($b['title']) }}</h2>
            @foreach ($b['paragraphs'] ?? [] as $p)
                <p class="lpi__p">{!! $p !!}</p>
            @endforeach
            @if (! empty($b['button']))
                <div><button type="button" class="btn lpi__btn" @click="$store.modal.open('{{ $b['modal'] ?? 'quote' }}')">{{ $b['button'] }}</button></div>
            @endif
        </div>
    </div>
</section>
