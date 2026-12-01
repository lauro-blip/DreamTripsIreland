@extends('layouts.site', ['headerVariant' => 'home', 'seo' => $seo, 'bodyClass' => 'page-home'])

@push('preload')
    {!! preload_bg($page->c('hero.image')) !!}
@endpush

@push('schema')
    <script type="application/ld+json">{!! json_encode(\App\Support\Schema::faq($faqs), JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) !!}</script>
@endpush

@section('content')
    @php
        // Admin live preview: map each section to its index in the editor (content key order).
        $blkIndex = array_flip(array_keys($page->content ?? []));
        $sections = ['hero' => 'hero', 'why-book' => 'why_book', 'experience' => 'experience', 'featured' => 'featured', 'why-choose' => 'why_choose', 'lifetime' => 'lifetime', 'easy' => 'easy', 'faq' => 'faq', 'testimonials' => 'testimonials', 'steps' => 'steps', 'discover' => 'discover', 'payments' => 'payments', 'featured-in' => 'featured_in', 'blog' => 'blog'];
    @endphp
    @foreach ($sections as $partial => $key)
        @if (! empty($editing))<div data-blk="{{ $blkIndex[$key] ?? 0 }}" data-blk-type="{{ $key }}" style="display:contents">@endif
        @include('home.'.$partial)
        @if (! empty($editing))</div>@endif
    @endforeach
@endsection
