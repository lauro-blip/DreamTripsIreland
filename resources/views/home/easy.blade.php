@php $e = $page->c('easy'); @endphp
<section class="easy-intro" aria-labelledby="easy-title">
    <div class="wrap">
        <p class="eyebrow text-center">{{ $e['eyebrow'] }}</p>
        <h2 class="h-caps easy-intro__title" id="easy-title">{{ accent($e['title']) }}</h2>
        <p class="lead easy-intro__text">{{ $e['text'] }}</p>
    </div>
</section>
<section class="compare" aria-label="Planning with us compared with doing it yourself">
    <div class="compare__col compare__col--with">
        <div class="compare__bg" style="background-image:url('{{ bg_url($e['with']['image'], 960) }}')"></div>
        <div class="compare__content">
            <p class="compare__kicker"><i class="icon icon-tick" aria-hidden="true"></i>{{ $e['with']['kicker'] }}</p>
            <h3 class="compare__title">{{ $e['with']['title'] }}</h3>
            <ul class="compare__list">
                @foreach ($e['with']['items'] as $it)
                    <li class="crow">
                        <x-icon name="check-square" class="crow__ico" />
                        <div><p class="crow__title">{{ $it['title'] }}</p><p class="crow__text">{{ $it['text'] }}</p></div>
                    </li>
                @endforeach
            </ul>
            <button type="button" class="btn compare__btn" @click="$store.modal.open('quote')">{{ $e['with']['button'] }} <i class="icon icon-right-arrow" aria-hidden="true"></i></button>
        </div>
    </div>
    <div class="compare__col compare__col--diy">
        <div class="compare__content">
            <p class="compare__kicker"><i class="icon icon-briefcase1" aria-hidden="true"></i>{{ $e['diy']['kicker'] }}</p>
            <h3 class="compare__title">{{ $e['diy']['title'] }} <span>{{ $e['diy']['title_highlight'] }}</span></h3>
            <ul class="compare__list">
                @foreach ($e['diy']['items'] as $it)
                    <li class="crow">
                        <x-icon name="window-close" class="crow__ico" />
                        <div><p class="crow__title">{{ $it['title'] }}</p><p class="crow__text">{{ $it['text'] }}</p></div>
                    </li>
                @endforeach
            </ul>
            <button type="button" class="btn btn-dark compare__btn compare__btn--dark" @click="$store.modal.open('quote')">{{ $e['diy']['button'] }} <i class="icon icon-arrow-right" aria-hidden="true"></i></button>
        </div>
    </div>
</section>
