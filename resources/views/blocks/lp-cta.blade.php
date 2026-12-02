{{-- Dark call-to-action band. Optional: chips, a small tag image above the title (e.g. "Save $1000"), a second button; each button can name its popup. --}}
<section class="lpcta sec-pad-x" aria-labelledby="lpcta-{{ $i }}">
    <div class="wrap-wide lpcta__inner">
        @if (! empty($b['image']))<x-img :src="$b['image']" alt="" sizes="160px" class="lpcta__tag" />@endif
        <h2 class="lpcta__title" id="lpcta-{{ $i }}">{{ $b['title'] }}</h2>
        @if (! empty($b['text']))<p class="lpcta__text">{{ $b['text'] }}</p>@endif
        @if (! empty($b['chips']))
            <ul class="lpcta__chips">@foreach ($b['chips'] as $chip)<li>{{ $chip }}</li>@endforeach</ul>
        @endif
        <hr class="lpcta__rule">
        <div class="lpcta__btns">
            <button type="button" class="btn lpcta__btn" @click="$store.modal.open('{{ $b['primary_modal'] ?? 'quote' }}')">{{ $b['primary'] }}</button>
            @if (! empty($b['secondary']))
                <button type="button" class="btn btn-outline-white lpcta__btn" @click="$store.modal.open('{{ $b['secondary_modal'] ?? 'question' }}')">{{ $b['secondary'] }}</button>
            @endif
        </div>
    </div>
</section>
