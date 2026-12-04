{{-- "Download our free travel magazines". The reference has no file linked; the button opens the enquiry form unless a PDF is set in the admin (setting magazine_pdf). --}}
<section class="lpdl sec-pad-x" aria-labelledby="lpdl-{{ $i }}">
    <div class="lpdl__inner">
        @if (! empty($b['images']))
            <div class="lpdl__covers">@foreach (array_slice($b['images'], 0, 2) as $im)<x-img :src="$im" alt="Dream Trips Ireland travel magazine cover" sizes="300px" />@endforeach</div>
        @endif
        <div class="lpdl__body">
            <h2 class="lpdl__title" id="lpdl-{{ $i }}">{{ accent($b['title']) }}</h2>
            @if (! empty($b['text']))<p class="lpdl__text">{{ $b['text'] }}</p>@endif
            @if ($file = setting('magazine_pdf'))
                <a href="{{ img_url($file) }}" class="btn" download>{{ $b['button'] }}</a>
            @else
                <button type="button" class="btn" @click="$store.modal.open('quote')">{{ $b['button'] }}</button>
            @endif
        </div>
    </div>
</section>
