<section class="irich {{ ! empty($b['image']) ? 'irich--img' : '' }} {{ ($b['variant'] ?? '') === 'split-dark' ? 'irich--split' : '' }}" @if (! empty($b['title'])) aria-labelledby="irich-{{ $i }}" @endif>
    <div class="irich__inner">
        <div class="irich__body prose-dti">
            @if (! empty($b['title']))<h2 id="irich-{{ $i }}">{{ accent($b['title']) }}</h2>@endif
            {!! $b['html'] !!}
            @if (! empty($b['button']))<p><button type="button" class="st-btn-orange" @click="$store.modal.open('quote')">{{ $b['button'] }}</button></p>@endif
        </div>
        @if (! empty($b['image']))<x-img :src="$b['image']" :alt="$b['title'] ?? ''" sizes="(max-width: 767px) 100vw, 500px" class="irich__img" />@endif
    </div>
</section>
