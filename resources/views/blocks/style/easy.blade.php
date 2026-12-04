<section class="stez" aria-labelledby="stez-{{ $i }}">
    <div class="st-wrap">
        <h2 class="st-h2 stez__title" id="stez-{{ $i }}">{{ accent($b['title']) }}</h2>
        <div class="carousel" x-data="carousel({ autoplay: 5000 })">
            <ul class="carousel__track stez__track" x-ref="track">
                @foreach ($b['cards'] as $c)
                    <li class="stez__card">
                        @if (! empty($c['icon_image']))<x-img :src="$c['icon_image']" alt="" sizes="48px" class="stez__icon" />@endif
                        <h3>{{ $c['title'] }}</h3>
                        <p>{{ $c['text'] }}</p>
                    </li>
                @endforeach
            </ul>
        </div>
    </div>
</section>
