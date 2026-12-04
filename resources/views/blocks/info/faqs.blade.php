@php $faqs = \App\Models\Faq::for('general')->get()->whenEmpty(fn () => \App\Models\Faq::for('home')->get()); @endphp
@push('schema')
    <script type="application/ld+json">{!! json_encode(\App\Support\Schema::faq($faqs), JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) !!}</script>
@endpush
<section class="faq sec-pad-x" aria-labelledby="ifaq-{{ $i }}">
    <div class="wrap-wide">
        <h2 class="h-caps faq__title" id="ifaq-{{ $i }}">{{ accent($b['title']) }}</h2>
        <x-faq-list :faqs="$faqs" />
    </div>
</section>
