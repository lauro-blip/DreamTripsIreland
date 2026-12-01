<section class="stf" aria-labelledby="stf-{{ $i }}">
    <div class="st-wrap">
        <h2 class="st-h2" id="stf-{{ $i }}">{{ $b['title'] }}</h2>
        @if (! empty($b['text']))<p class="st-lead">{{ $b['text'] }}</p>@endif
        <div class="carousel" x-data="carousel({ autoplay: 5000 })">
            <ul class="carousel__track stf__track" x-ref="track">
                @foreach ($b['cards'] as $c)
                    <li class="stf__card {{ $loop->first ? 'is-active' : '' }}">
                        @if (! empty($c['icon_image']))
                            <x-img :src="$c['icon_image']" alt="" sizes="48px" class="stf__img" />
                        @else
                            <span class="stf__icon"><x-ico :name="$c['icon'] ?? 'shield'" /></span>
                        @endif
                        <h3 class="stf__title">{{ $c['title'] }}</h3>
                        <p class="stf__text">{{ $c['text'] }}</p>
                    </li>
                @endforeach
            </ul>
            <div class="carousel__dots st-dots" aria-hidden="true">
                <template x-for="n in pages"><button type="button" tabindex="-1" :class="{ 'is-active': index === n - 1 }" @click="go(n - 1)"></button></template>
            </div>
        </div>
    </div>
</section>
