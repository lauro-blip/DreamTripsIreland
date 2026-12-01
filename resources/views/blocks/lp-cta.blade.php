<section class="lpcta sec-pad-x" aria-labelledby="lpcta-{{ $i }}">
    <div class="wrap-wide lpcta__inner">
        <h2 class="lpcta__title" id="lpcta-{{ $i }}">{{ $b['title'] }}</h2>
        <p class="lpcta__text">{{ $b['text'] }}</p>
        @if (! empty($b['chips']))
            <ul class="lpcta__chips">@foreach ($b['chips'] as $chip)<li>{{ $chip }}</li>@endforeach</ul>
        @endif
        <hr class="lpcta__rule">
        <div class="lpcta__btns">
            <button type="button" class="btn lpcta__btn" @click="$store.modal.open('quote')">{{ $b['primary'] }}</button>
            <button type="button" class="btn btn-outline-white lpcta__btn" @click="$store.modal.open('question')">{{ $b['secondary'] }}</button>
        </div>
    </div>
</section>
