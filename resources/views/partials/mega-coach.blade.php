{{-- Coach Tours panel: the overview as a large photo, the three tour types beside it. --}}
<div class="mega mega--coach" x-show="mega === '{{ $key }}'" x-cloak x-transition.opacity.duration.200ms @mouseenter="openMega('{{ $key }}')">
    <div class="mega__panel mega__panel--split">
        <a href="{{ u($mega['feature']['url']) }}" class="mfeature" style="background-image:url('{{ bg_url($mega['feature']['image'], 960) }}')">
            <span class="mfeature__title">{{ $mega['feature']['title'] }}</span>
            <span class="mfeature__text">{{ $mega['feature']['text'] }}</span>
            <span class="mfeature__btn">View all {{ \Illuminate\Support\Str::lower($mega['feature']['button']) }} <span aria-hidden="true">&rarr;</span></span>
        </a>
        <ul class="mlist">
            @foreach ($mega['items'] as $it)
                <li>
                    <a href="{{ u($it['url']) }}" class="mrow" @if (request()->is(trim($it['url'], '/'))) aria-current="page" @endif>
                        <span class="mrow__media" style="background-image:url('{{ bg_url($it['image'], 480) }}')"></span>
                        <span class="mrow__body">
                            <span class="mrow__title">{{ $it['title'] }}<span class="mcard__arrow" aria-hidden="true">&rarr;</span></span>
                            <span class="mrow__text">{{ $it['text'] }}</span>
                        </span>
                    </a>
                </li>
            @endforeach
        </ul>
    </div>
</div>
