<section class="faq sec-pad-x" aria-labelledby="faq-title">
    <div class="wrap-wide">
        <h2 class="h-caps faq__title" id="faq-title">{{ $page->c('faq.title') }}</h2>
        <x-faq-list :faqs="$faqs" />
    </div>
</section>
