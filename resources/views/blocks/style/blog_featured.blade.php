<section class="stbf" aria-labelledby="stbf-{{ $i }}">
    <div class="st-wrap">
        <h2 class="st-h2" id="stbf-{{ $i }}">{{ accent($b['title']) }}</h2>
        @if (! empty($b['text']))<p class="st-lead">{{ $b['text'] }}</p>@endif
        <div class="stbf__grid">
            @foreach ($b['cards'] as $c)
                <article class="stbf__card">
                    @if (! empty($c['image']))<x-img :src="$c['image']" :alt="$c['title']" sizes="(max-width: 767px) 100vw, 556px" class="stbf__img" />@endif
                    <div class="stbf__body">
                        <h3 class="stbf__title"><span class="stbf__ico">@if (! empty($c['icon_image']))<x-img :src="$c['icon_image']" alt="" sizes="24px" class="stbf__ico-img" />@else<i class="icon icon-plane" aria-hidden="true"></i>@endif</span>{{ $c['title'] }}</h3>
                        @if (! empty($c['text']))<p class="stbf__text">{{ $c['text'] }}</p>@endif
                        @if (! empty($c['url']))<a href="{{ u($c['url']) }}" class="stbf__btn">Read More<span class="sr-only-focusable"> about {{ $c['title'] }}</span></a>@endif
                    </div>
                </article>
            @endforeach
        </div>
    </div>
</section>
