{{-- Stat strip under the hero. CONFIRM: figures are unverified (docs/reference/CONTENT_TO_CONFIRM.md). --}}
<section class="lps" aria-label="Key facts">
    <ul class="lps__grid">
        @foreach ($b['items'] as $it)
            <li class="lps__item">
                <span class="lps__icon"><x-ico :name="$it['icon']" /></span>
                <span><strong class="lps__value">{{ $it['value'] }}</strong><span class="lps__label">{{ $it['label'] }}</span></span>
            </li>
        @endforeach
    </ul>
</section>
