<section class="stob" aria-labelledby="stob-{{ $i }}">
    <div class="st-wrap stob__inner">
        <h2 class="stob__title" id="stob-{{ $i }}">{{ accent($b['title']) }}</h2>
        @if (! empty($b['images'][0]))<x-img :src="$b['images'][0]" alt="Special offer" sizes="160px" class="stob__tag" />@endif
        <div class="stob__right">
            @if (! empty($b['right_title']))<p class="stob__rtitle">{{ $b['right_title'] }}</p>@endif
            <button type="button" class="stob__btn" @click="$store.modal.open('{{ $b['modal'] ?? 'enquire' }}')">{{ $b['button'] }}</button>
        </div>
    </div>
</section>
