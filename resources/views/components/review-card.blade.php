@props(['review'])
@php $r = $review; @endphp
<figure class="rcard">
    <div class="rcard__top">
        <i class="icon icon-quote2 rcard__quote" aria-hidden="true"></i>
        @if ($r->source === 'google')
            <x-img src="images/wp/2026/02/google-g-logo.webp" alt="Google review" sizes="40px" class="rcard__g" />
        @endif
    </div>
    <span class="stars rcard__stars" role="img" aria-label="{{ $r->rating }} out of 5 stars">@for ($i = 0; $i < $r->rating; $i++)<x-icon name="star" />@endfor</span>
    <blockquote class="rcard__text">{!! nl2br(e($r->body)) !!}</blockquote>
    <hr class="rcard__rule">
    <figcaption class="rcard__who">
        @if ($r->avatar)
            <x-img :src="$r->avatar" alt="" sizes="37px" class="rcard__avatar" />
        @endif
        <span>
            <span class="rcard__name">{{ $r->name }}</span>
            <span class="rcard__date">{{ $r->date_label }}</span>
        </span>
    </figcaption>
</figure>
