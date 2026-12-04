{{-- Image + checklist: heading, intro, optional sub-heading, then rows of icon + title + text. --}}
<section class="lpf {{ empty($b['image']) ? 'lpf--solo' : '' }} sec-pad-x" aria-labelledby="lpf-{{ $i }}">
    <div class="lpf__inner">
        <div class="lpf__body">
            <h2 class="lpf__title" id="lpf-{{ $i }}">{{ accent($b['title']) }}</h2>
            @if (! empty($b['text']))<p class="lpf__text">{{ $b['text'] }}</p>@endif
            @if (! empty($b['subtitle']))<h3 class="lpf__sub">{{ $b['subtitle'] }}</h3>@endif
            <ul class="lpf__list">
                @foreach ($b['items'] as $it)
                    <li>
                        <span class="lpf__icon"><x-ico :name="$it['icon'] ?: 'check'" /></span>
                        <div><strong>{{ $it['title'] }}</strong>@if (! empty($it['text']))<p>{{ $it['text'] }}</p>@endif</div>
                    </li>
                @endforeach
            </ul>
        </div>
        @if (! empty($b['image']))
            <div class="lpf__media"><x-img :src="$b['image']" :alt="$b['image_alt'] ?? $b['title']" sizes="(max-width: 1023px) 90vw, 600px" class="lpf__img" /></div>
        @endif
    </div>
</section>
