{{-- Dark call-to-action band. Optional: chips, a small tag image above the title (e.g. "Save $1000"), a second button; each button can name its popup. --}}
@if (! empty($b['voucher']))
{{-- Voucher layout: offer stub, perforation, details and button. Ticks the "voucher" field in Admin > Pages. --}}
<section class="lpv sec-pad-x" aria-labelledby="lpcta-{{ $i }}">
    <div class="lpv__ticket">
        <div class="lpv__stub">
            <span class="lpv__kicker">{{ $b['voucher_kicker'] ?? '' }}</span>
            <strong class="lpv__value">{{ $b['voucher_value'] ?? '' }}</strong>
            <span class="lpv__label">{{ $b['voucher_label'] ?? '' }}</span>
        </div>
        <div class="lpv__body">
            <h2 class="lpv__title" id="lpcta-{{ $i }}">{{ accent($b['title']) }}</h2>
            @if (! empty($b['text']))<p class="lpv__text">{{ $b['text'] }}</p>@endif
            @if (! empty($b['chips']))
                <ul class="lpv__chips">@foreach ($b['chips'] as $chip)<li>{{ $chip }}</li>@endforeach</ul>
            @endif
            <button type="button" class="btn lpv__btn" @click="$store.modal.open('{{ $b['primary_modal'] ?? 'quote' }}')">{{ $b['primary'] }}</button>
        </div>
    </div>
</section>
@else
<section class="lpcta sec-pad-x" aria-labelledby="lpcta-{{ $i }}">
    <div class="wrap-wide lpcta__inner">
        @if (! empty($b['image']))<x-img :src="$b['image']" alt="" sizes="160px" class="lpcta__tag" />@endif
        {{-- "Can't Find the Perfect / <tour> Tour?": the tour name keeps its own line --}}
        <h2 class="lpcta__title" id="lpcta-{{ $i }}">{{ accent(str_replace('Find the Perfect ', "Find the Perfect
", $b['title'])) }}</h2>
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
@endif
