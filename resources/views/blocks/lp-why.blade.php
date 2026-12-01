<section class="lpw sec-pad-x" aria-labelledby="lpw-{{ $i }}">
    <div class="wrap-wide">
        <p class="lpw__eyebrow">{{ $b['eyebrow'] }}</p>
        <h2 class="lp-h2" id="lpw-{{ $i }}">{{ $b['title'] }}</h2>
        <p class="lp-lead">{{ $b['text'] }}</p>
        <div class="carousel" x-data="carousel({ loop: false })">
            <div class="lpw__grid carousel__track" x-ref="track">
                @foreach ($b['cards'] as $c)
                    <div class="wcard lpw__card">
                        <span class="wcard__icon"><x-ico :name="$c['icon'] ?: 'shield'" /></span>
                        <h3 class="lpw__ctitle">{{ $c['title'] }}</h3>
                        <p class="lpw__ctext">{{ $c['text'] }}</p>
                    </div>
                @endforeach
            </div>
            <div class="carousel__dashes carousel__dashes--green mobile-only" aria-hidden="true">
                <template x-for="n in pages"><button type="button" tabindex="-1" :class="{ 'is-active': index === n - 1 }" @click="go(n - 1)"></button></template>
            </div>
        </div>
        <div class="text-center"><button type="button" class="btn btn-wide lpw__btn" @click="$store.modal.open('quote')">{{ $b['button'] }}</button></div>
    </div>
</section>
