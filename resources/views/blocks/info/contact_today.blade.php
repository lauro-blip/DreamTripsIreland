<section class="ctoday" aria-labelledby="ctoday-{{ $i }}">
    <div class="ctoday__wrap">
        <h2 class="ctoday__title" id="ctoday-{{ $i }}"><span>{{ $b['title_highlight'] }}</span> {{ $b['title_rest'] }}</h2>
        <div class="ctoday__text">
            @foreach ($b['paras'] as $para)<p>{{ $para }}</p>@endforeach
        </div>
        <p class="ctoday__cta"><button type="button" class="ctoday__btn" @click="$store.modal.open('quote')">{{ $b['button'] }}</button></p>
    </div>
</section>
