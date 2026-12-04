<section class="faq sec-pad-x" aria-labelledby="faq-title">
    <div class="wrap-wide">
        @if ($page->c('faq.eyebrow'))<p class="eyebrow eyebrow--mark">{{ $page->c('faq.eyebrow') }}</p>@endif
        <h2 class="h-caps faq__title" id="faq-title">{{ accent($page->c('faq.title')) }}</h2>
        <x-faq-list :faqs="$faqs" />
    </div>
</section>
