{{-- "See More" opens that person's details in a dialog. --}}
<section class="iteam" aria-label="Our team" x-data="{ who: null }">
    <ul class="iteam__grid">
        @foreach ($b['members'] as $m)
            <li class="iteam__card">
                <x-img :src="$m['image']" :alt="$m['name']" sizes="(max-width: 767px) 50vw, 250px" class="iteam__img" />
                <div class="iteam__body">
                    <h2 class="iteam__name">{{ $m['name'] }}</h2>
                    <p class="iteam__role">{{ $m['role'] }}</p>
                    @if (! empty($m['bio']))<p class="iteam__bio">{{ $m['bio'] }}</p>@endif
                    <button type="button" class="iteam__btn" aria-haspopup="dialog" @click="who = {{ $loop->index }}">See More<span class="sr-only"> about {{ $m['name'] }}</span></button>
                </div>
            </li>
        @endforeach
    </ul>
    @foreach ($b['members'] as $m)
        <template x-if="who === {{ $loop->index }}">
            <div class="qmodal" role="dialog" aria-modal="true" aria-labelledby="tm-{{ $loop->index }}" @keydown.escape.window="who = null" x-trap.noscroll.inert="who === {{ $loop->index }}">
                <div class="qmodal__overlay" @click="who = null"></div>
                <div class="qmodal__box tmember">
                    <button type="button" class="qmodal__close" @click="who = null" aria-label="Close">&times;</button>
                    <x-img :src="$m['image']" :alt="$m['name']" sizes="220px" class="tmember__img" />
                    <div class="tmember__body">
                        <h3 class="tmember__name" id="tm-{{ $loop->index }}">{{ $m['name'] }}</h3>
                        <p class="tmember__role">{{ $m['role'] }}</p>
                        @if (! empty($m['bio']))<p class="tmember__bio">{{ $m['bio'] }}</p>@endif
                        @if (! empty($m['more']))<p class="tmember__bio">{{ $m['more'] }}</p>@endif
                        @if (! empty($m['fun_fact']))<p class="tmember__bio"><strong>Fun fact:</strong> {{ $m['fun_fact'] }}</p>@endif
                        <button type="button" class="btn" @click="who = null; $nextTick(() => $store.modal.open('question'))">Ask a Question</button>
                    </div>
                </div>
            </div>
        </template>
    @endforeach
</section>
