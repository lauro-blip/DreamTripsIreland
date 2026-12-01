{{-- "Excellent — based on N reviews" strip. Only verified testimonials are shown. --}}
@php $list = \App\Models\Testimonial::visible($b['placement'] ?? 'home')->limit(3)->get(); @endphp
<section class="pk-summary" aria-label="Review summary">
    <div class="pk-summary__score">
        <strong>Excellent</strong>
        <span class="pk-stars" aria-hidden="true">@for ($s = 0; $s < 5; $s++)<x-icon name="star" />@endfor</span>
        <p>Based on {{ setting('google_review_count') }} reviews</p>
    </div>
    <div class="pk-summary__cards">
        @foreach ($list as $r)
            <figure class="pk-scard">
                <span class="pk-scard__date">{{ $r->date_label }}</span>
                <blockquote class="pk-scard__text">{{ \Illuminate\Support\Str::limit($r->body, 160) }}</blockquote>
                <hr>
                <figcaption class="pk-scard__name">{{ $r->name }}</figcaption>
            </figure>
        @endforeach
    </div>
</section>
