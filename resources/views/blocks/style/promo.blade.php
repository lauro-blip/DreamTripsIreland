<section class="stpr" aria-labelledby="stpr-{{ $i }}">
    <div class="st-wrap">
        <div class="stpr__box">
            @if (! empty($b['images'][0]))<x-img :src="$b['images'][0]" alt="Save up to $1000" sizes="140px" class="stpr__tag" />@endif
            <h2 class="stpr__title" id="stpr-{{ $i }}">{{ accent($b['title']) }}</h2>
            <div class="stpr__right">
                <p class="stpr__rtitle">{{ $b['right_title'] }}</p>
                @if (! empty($b['text']))<p class="stpr__text">{{ $b['text'] }}</p>@endif
                <button type="button" class="stpr__btn" @click="$store.modal.open('{{ $b['modal'] ?? 'enquire' }}')">{{ $b['button'] }}</button>
            </div>
            @if (! empty($b['images'][1]))<x-img :src="$b['images'][1]" alt="" sizes="60px" class="stpr__flag" />@endif
        </div>
    </div>
</section>
