<section class="stfl" aria-labelledby="stfl-{{ $i }}">
    <div class="st-wrap stfl__inner">
        <div class="stfl__body">
            <h2 class="stfl__title" id="stfl-{{ $i }}">{{ $b['title'] }}</h2>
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
        <div class="stfl__collage">
            @foreach (array_slice($b['images'] ?? [], 0, 3) as $k => $im)
                <x-img :src="$im" alt="" sizes="330px" class="stfl__img stfl__img--{{ $k + 1 }}" />
            @endforeach
        </div>
    </div>
</section>
