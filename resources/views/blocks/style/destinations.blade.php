<section class="stds" @if (! empty($b['title'])) aria-labelledby="stds-{{ $i }}" @else aria-label="Destinations" @endif>
    <div class="st-wrap">
        @if (! empty($b['title']))
            <h2 class="st-h2" id="stds-{{ $i }}">{{ accent($b['title']) }}</h2>
            @if (! empty($b['text']))<p class="st-lead">{{ $b['text'] }}</p>@endif
        @endif
        <div class="stds__grid {{ count($b['tiles']) > 4 ? 'stds__grid--many' : '' }}">
            @foreach ($b['tiles'] as $t)
                <div class="stds__tile" style="background-image:url('{{ bg_url($t['image'], 960) }}')">
                    <div class="stds__cap">
                        <div>
                            <h3 class="stds__title">{{ $t['title'] }}</h3>
                            @if (! empty($t['text']))<p class="stds__text">{{ $t['text'] }}</p>@endif
                        </div>
                        <button type="button" class="stds__btn" @click="$store.modal.open('question')">{{ $b['button'] }}</button>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</section>
