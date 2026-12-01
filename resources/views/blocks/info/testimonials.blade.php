@php $list = \App\Models\Testimonial::visible($b['placement'] ?? 'home')->get(); @endphp
@if ($list->isNotEmpty())
<section class="itt" aria-labelledby="itt-{{ $i }}">
    <h2 class="itt__title" id="itt-{{ $i }}">{{ $b['title'] ?? 'Our Testimonials' }}</h2>
    <div class="itt__grid {{ ($b['layout'] ?? '') === 'masonry' ? 'itt__grid--masonry' : '' }}">
        @foreach ($list as $r)
            <figure class="itt__card">
                @if ($r->avatar)<x-img :src="$r->avatar" alt="" sizes="48px" class="itt__avatar" />@endif
                <figcaption class="itt__name">{{ $r->name }}</figcaption>
                <span class="stars" aria-label="{{ $r->rating }} out of 5 stars">@for ($s = 0; $s < $r->rating; $s++)<x-icon name="star" />@endfor</span>
                @if ($r->date_label)<p class="itt__date">{{ $r->date_label }}</p>@endif
                <blockquote class="itt__text">{!! nl2br(e($r->body)) !!}</blockquote>
            </figure>
        @endforeach
    </div>
</section>
@endif
