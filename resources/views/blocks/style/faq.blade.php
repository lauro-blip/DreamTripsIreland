@php $faqs = collect($b['faqs'])->map(fn ($f) => (object) ['question' => $f['q'], 'answer' => $f['a']]); @endphp
@push('schema')
    <script type="application/ld+json">{!! json_encode(\App\Support\Schema::faq($faqs), JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) !!}</script>
@endpush
<section class="stfq" aria-labelledby="stfq-{{ $i }}">
    <div class="st-wrap">
        <h2 class="st-h2" id="stfq-{{ $i }}">{{ accent($b['title']) }}</h2>
        <div class="stfq__list" x-data="{ open: null }">
            @foreach ($faqs as $k => $f)
                <div class="stfq__item">
                    <h3><button type="button" class="stfq__q" @click="open = open === {{ $k }} ? null : {{ $k }}" :aria-expanded="open === {{ $k }}" aria-controls="stfq-{{ $i }}-{{ $k }}">
                        {{ $f->question }}
                        <span class="stfq__chev" :class="{ 'is-open': open === {{ $k }} }" aria-hidden="true"><x-icon name="chevron-right" /></span>
                    </button></h3>
                    <div id="stfq-{{ $i }}-{{ $k }}" class="stfq__a" x-show="open === {{ $k }}" x-collapse x-cloak><p>{{ $f->answer }}</p></div>
                </div>
            @endforeach
        </div>
    </div>
</section>
