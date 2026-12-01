{{-- FAQ accordion (one open at a time, first open by default — matches the reference). Works without JS via <details>. --}}
@props(['faqs'])
<div class="faq__list" x-data="{ open: 0 }">
    @foreach ($faqs as $i => $f)
        <details class="faq__item" :open="open === {{ $i }}" @if ($i === 0) open @endif>
            <summary class="faq__q" @click.prevent="open = open === {{ $i }} ? null : {{ $i }}" :class="{ 'is-open': open === {{ $i }} }">
                <span>{{ $f->question }}</span>
                <span class="faq__chev" aria-hidden="true">
                    <x-icon name="chevron-down" class="faq__chev-open" />
                    <x-icon name="chevron-up" class="faq__chev-closed" />
                </span>
            </summary>
            <div class="faq__a" x-show="open === {{ $i }}" x-collapse>
                <p>{{ $f->answer }}</p>
            </div>
        </details>
    @endforeach
</div>
