<section class="lpplan sec-pad-x" style="background-image:url('{{ bg_url($b['image'] ?? null, 1600) }}')" aria-labelledby="lpplan-{{ $i }}">
    <div class="wrap-wide">
        <div class="lpplan__box">
            <h2 class="lpplan__title" id="lpplan-{{ $i }}">{{ $b['title'] }}<br><span>{{ $b['title_highlight'] }}</span></h2>
            <p class="lpplan__text">{{ $b['text'] }}</p>
            <button type="button" class="lpplan__btn" @click="$store.modal.open('quote')">{{ $b['button'] }}</button>
            <ul class="lpplan__micro">
                @foreach ($b['micro'] as $k => $m)
                    <li><i class="icon icon-{{ ['padlock-1', 'shield', 'hours-support'][$k] ?? 'shield' }}" aria-hidden="true"></i>{{ $m }}</li>
                @endforeach
            </ul>
        </div>
    </div>
</section>
