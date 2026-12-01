{{-- Three review cards with an orange quote corner (reference /blogs/). Only verified testimonials are shown. --}}
@php $list = \App\Models\Testimonial::visible($b['placement'] ?? 'testimonials')->limit($b['limit'] ?? 3)->get(); @endphp
@if ($list->isNotEmpty())
<section class="qrev" aria-label="What our travellers say">
    <ul class="qrev__grid">
        @foreach ($list as $r)
            <li>
                <figure class="qrev__card">
                    <span class="qrev__corner" aria-hidden="true">&ldquo;&ldquo;</span>
                    @if ($r->avatar)<x-img :src="$r->avatar" alt="" sizes="70px" class="qrev__ava" />@else<span class="qrev__ava qrev__ava--initial" aria-hidden="true">{{ mb_substr($r->name, 0, 1) }}</span>@endif
                    <figcaption><span class="qrev__name">{{ $r->name }}</span>@if ($r->date_label)<span class="qrev__date">{{ $r->date_label }}</span>@endif</figcaption>
                    <span class="qrev__stars" role="img" aria-label="{{ $r->rating }} out of 5 stars">@for ($s = 0; $s < $r->rating; $s++)<x-icon name="star" />@endfor</span>
                    <blockquote class="qrev__text">{{ \Illuminate\Support\Str::limit($r->body, 330) }}</blockquote>
                </figure>
            </li>
        @endforeach
    </ul>
</section>
@endif
