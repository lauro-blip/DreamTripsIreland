@php $w = $blk ?? $page->c('why_book'); @endphp
<section class="whybook sec-pad-x" aria-labelledby="whybook-title">
    <div class="whybook__inner">
        <div class="whybook__media reveal">
            <x-img :src="$w['image']" :alt="$w['image_alt']" sizes="(max-width: 767px) 100vw, 630px" class="img-cover" />
        </div>
        <div class="whybook__body">
            <p class="eyebrow whybook__eyebrow">{{ $w['eyebrow'] }}</p>
            <h2 class="whybook__title" id="whybook-title">{{ $w['title'] }}<br><span>{{ $w['title_highlight'] }}</span></h2>
            @foreach ($w['paragraphs'] as $p)
                <p class="whybook__p">{{ $p }}</p>
            @endforeach
            <ul class="whybook__features">
                @foreach ($w['features'] as $f)
                    <li>
                        <span class="whybook__ficon"><x-ico :name="$f['icon']" /></span>
                        <div>
                            <h3 class="whybook__ftitle">{{ $f['title'] }}</h3>
                            <p class="whybook__ftext">{{ $f['text'] }}</p>
                        </div>
                    </li>
                @endforeach
            </ul>
            <button type="button" class="btn whybook__btn" @click="$store.modal.open('quote')">{{ $w['button'] }}</button>
        </div>
    </div>
</section>
