@php $f = $page->c('featured_in'); @endphp
<section class="logos" aria-labelledby="logos-title">
    <h2 class="logos__title" id="logos-title">{{ accent($f['title']) }}</h2>
    <div class="logos__viewport" x-data="marquee">
        <ul class="logos__track">
            @foreach ([1, 2] as $copy)
                @foreach ($f['logos'] as $logo)
                    <li @if ($copy === 2) aria-hidden="true" @endif><x-img :src="$logo" alt="{{ $copy === 1 ? 'Partner logo' : '' }}" sizes="223px" class="logos__img" /></li>
                @endforeach
            @endforeach
        </ul>
    </div>
</section>
