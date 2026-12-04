<section class="stcd" aria-labelledby="stcd-{{ $i }}">
    <div class="st-wrap">
        <div class="stcd__box" style="{{ bg_vars($b['image'] ?? null) }}">
            <div class="stcd__left">
                <x-countdown :deadline="$b['deadline'] ?? null" />
                <h2 class="stcd__title" id="stcd-{{ $i }}">{{ accent($b['title']) }}</h2>
                @if (! empty($b['subtitle']))<p class="stcd__sub">{{ $b['subtitle'] }}</p>@endif
            </div>
            <span class="stcd__badge" aria-hidden="true">{!! str_replace(' ', '<br>', e($b['badge'])) !!}</span>
            <div class="stcd__right">
                <p class="stcd__text">{{ $b['text'] }}</p>
                <button type="button" class="st-btn-orange" @click="$store.modal.open('group')">{{ $b['button'] }}</button>
            </div>
        </div>
    </div>
</section>
