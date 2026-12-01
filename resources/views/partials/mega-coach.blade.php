<div class="mega mega--coach" x-show="mega === '{{ $key }}'" x-cloak x-transition.opacity.duration.200ms @mouseenter="openMega('{{ $key }}')">
    <div class="mega__inner">
        <div class="mega-feature">
            <div class="mega-feature__card" style="background-image:url('{{ bg_url($mega['feature']['image'], 960) }}')">
                <div>
                    <a href="{{ u($mega['feature']['url']) }}" class="mega-feature__title">{{ $mega['feature']['title'] }}</a>
                    <div class="mega-feature__rule"></div>
                    <p class="mega-feature__text">{{ $mega['feature']['text'] }}</p>
                </div>
                <a href="{{ u($mega['feature']['url']) }}" class="mega-feature__btn">{{ $mega['feature']['button'] }}</a>
            </div>
        </div>
        <div class="mega-cta-list">
            @foreach ($mega['items'] as $it)
                <a href="{{ u($it['url']) }}" class="mega-cta">
                    <span class="mega-cta__img" style="background-image:url('{{ bg_url($it['image'], 480) }}')"></span>
                    <span class="mega-cta__body">
                        <span class="mega-cta__title">{{ $it['title'] }}</span>
                        <span class="mega-cta__text">{{ $it['text'] }}</span>
                    </span>
                </a>
            @endforeach
        </div>
    </div>
</div>
