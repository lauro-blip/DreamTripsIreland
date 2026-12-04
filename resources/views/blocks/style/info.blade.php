<section class="stin" aria-labelledby="stin-{{ $i }}">
    <div class="st-wrap stin__grid">
        <div>
            <h2 class="stin__title" id="stin-{{ $i }}">{{ accent($b['title']) }}</h2>
            <ul class="stin__list">
                @foreach ($b['items'] as $it)
                    <li>@if (! empty($it['icon_image']))<x-img :src="$it['icon_image']" alt="" sizes="52px" />@endif<span>{{ $it['text'] }}</span></li>
                @endforeach
            </ul>
        </div>
        <div>
            <h2 class="stin__title">{{ accent($b['right_title']) }}</h2>
            @if (! empty($b['right_text']))<p class="stin__text">{{ $b['right_text'] }}</p>@endif
        </div>
    </div>
</section>
