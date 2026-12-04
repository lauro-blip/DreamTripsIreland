{{-- "Download our free travel magazines" — the reference has no download file linked; the button opens the enquiry form (CONFIRM: supply the PDF). --}}
<section class="stdl" aria-labelledby="stdl-{{ $i }}">
    <div class="st-wrap stdl__grid">
        <div class="stdl__covers">
            @foreach (array_slice($b['images'] ?? [], 0, 2) as $im)<x-img :src="$im" alt="Dream Trips Ireland travel magazine cover" sizes="300px" />@endforeach
        </div>
        <div>
            <h2 class="stdl__title" id="stdl-{{ $i }}">{{ accent($b['title']) }}</h2>
            <p class="stdl__text">{{ $b['text'] }}</p>
            @if ($file = setting('magazine_pdf'))
                <a href="{{ img_url($file) }}" class="stdl__btn" download>{{ $b['button'] }}</a>
            @else
                <button type="button" class="stdl__btn" @click="$store.modal.open('quote')">{{ $b['button'] }}</button>
            @endif
        </div>
    </div>
</section>
