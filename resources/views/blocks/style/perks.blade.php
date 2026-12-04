<section class="stpe" aria-labelledby="stpe-{{ $i }}">
    <div class="st-wrap">
        <h2 class="st-h2" id="stpe-{{ $i }}">{{ accent($b['title']) }}</h2>
        @if (! empty($b['text']))<p class="st-lead">{{ $b['text'] }}</p>@endif
        <ul class="stpe__grid">
            @foreach ($b['cards'] as $c)
                <li class="stpe__card"><h3>{{ \Illuminate\Support\Str::title($c['title']) }}</h3><p>{{ \Illuminate\Support\Str::title($c['text']) }}</p></li>
            @endforeach
        </ul>
        <div class="text-center"><button type="button" class="st-btn-orange stpe__btn" @click="$store.modal.open('group')">{{ $b['button'] }}</button></div>
    </div>
</section>
