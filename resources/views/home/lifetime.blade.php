@php $l = $blk ?? $page->c('lifetime'); @endphp
<section class="lifetime" style="{{ bg_vars($l['image']) }}" aria-labelledby="lifetime-title">
    <div class="lifetime__inner">
        <h2 class="h-caps lifetime__title" id="lifetime-title">{{ accent($l['title']) }}</h2>
        <p class="lifetime__sub">{{ $l['subtitle'] }}</p>
        <div class="lifetime__grid">
            @foreach ($l['stats'] as $s)
                <div class="ltile" x-data="counter({{ (int) $s['value'] }})" x-intersect.once="start()">
                    <span class="ltile__icon"><x-ico :name="$s['icon']" /></span>
                    <span class="ltile__num" x-text="value">{{ $s['value'] }}</span>
                    <p class="ltile__label">{{ $s['label'] }}</p>
                </div>
            @endforeach
        </div>
        <div class="text-center"><button type="button" class="btn lifetime__btn" @click="$store.modal.open('quote')">{{ $l['button'] }}</button></div>
    </div>
</section>
