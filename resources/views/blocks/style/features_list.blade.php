<section class="stfl" aria-labelledby="stfl-{{ $i }}">
    <div class="st-wrap stfl__inner">
        <div class="stfl__body">
            <h2 class="stfl__title" id="stfl-{{ $i }}">{{ accent($b['title']) }}</h2>
            @if (! empty($b['text']))<p class="stfl__text">{{ $b['text'] }}</p>@endif
            @if (! empty($b['subtitle']))<h3 class="stfl__sub">{{ $b['subtitle'] }}</h3>@endif
            <ul class="stfl__list">
                @foreach ($b['items'] as $it)
                    <li>
                        <span class="stfl__icon"><x-ico :name="$it['icon'] ?? 'check'" /></span>
                        <div><strong>{{ $it['title'] }}</strong>@if ($it['text'])<p>{{ $it['text'] }}</p>@endif</div>
                    </li>
                @endforeach
            </ul>
        </div>
        @if (count($b['images'] ?? []) === 1)
            {{-- the reference uses one pre-composed collage image --}}
            <div class="stfl__single"><x-img :src="$b['images'][0]" :alt="$b['image_alt'] ?? 'Travelers exploring Ireland'" sizes="(max-width: 1023px) 90vw, 600px" class="stfl__single-img" /></div>
        @else
            <div class="stfl__collage">
                @foreach (array_slice($b['images'] ?? [], 0, 3) as $k => $im)
                    <x-img :src="$im" alt="" sizes="330px" class="stfl__img stfl__img--{{ $k + 1 }}" />
                @endforeach
            </div>
        @endif
    </div>
</section>
