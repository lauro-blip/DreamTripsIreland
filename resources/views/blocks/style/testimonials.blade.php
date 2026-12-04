{{-- Reference shows generic reviews here; only verified testimonials are rendered (see CONTENT_TO_CONFIRM.md). --}}
@php $reviews = \App\Models\Testimonial::visible('landing')->get(); @endphp
@if ($reviews->isNotEmpty())
<section class="stte" aria-labelledby="stte-{{ $i }}">
    <div class="st-wrap">
        <h2 class="st-h2" id="stte-{{ $i }}">{{ accent($b['title']) }}</h2>
        <div class="carousel" x-data="carousel({ autoplay: 6000 })">
            <ul class="carousel__track stte__track" x-ref="track">
                @foreach ($reviews as $r)
                    <li>
                        <figure class="stte__card">
                            <span class="stte__q" aria-hidden="true">”</span>
                            @if ($r->avatar)<x-img :src="$r->avatar" alt="" sizes="48px" class="stte__avatar" />@endif
                            <figcaption class="stte__name">{{ $r->name }}</figcaption>
                            <span class="stars" role="img" aria-label="{{ $r->rating }} out of 5 stars">@for ($s = 0; $s < $r->rating; $s++)<x-icon name="star" />@endfor</span>
                            <p class="stte__date">{{ $r->date_label }}</p>
                            <blockquote class="stte__text">{{ \Illuminate\Support\Str::limit($r->body, 200) }}</blockquote>
                        </figure>
                    </li>
                @endforeach
            </ul>
        </div>
    </div>
</section>
@endif
