<section class="sts sts--{{ $b['image_side'] ?? 'left' }}" aria-labelledby="sts-{{ $i }}">
    <div class="st-wrap sts__inner">
        @if (! empty($b['image']))<div class="sts__media"><x-img :src="$b['image']" :alt="$b['title']" sizes="(max-width: 767px) 100vw, 600px" class="img-cover" /></div>@endif
        <div class="sts__body">
            <h2 class="sts__title" id="sts-{{ $i }}">{{ accent($b['title']) }}</h2>
            @foreach ((array) $b['text'] as $p)<p class="sts__text">{{ $p }}</p>@endforeach
            @if (! empty($b['button']))
                <button type="button" class="st-btn-orange sts__btn" @click="$store.modal.open('{{ $b['modal'] ?? 'enquire' }}')">{{ $b['button'] }}</button>
            @endif
        </div>
    </div>
</section>
