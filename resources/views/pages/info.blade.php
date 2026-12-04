{{-- About / Team / Testimonials / Contact / FAQs / Group payment / Thank you: ordered content blocks (older site template). --}}
@php
    // pages that open with a hero use the homepage header (transparent, over the picture)
    $first = collect($page->c('blocks', []))->first(fn ($blk) => empty($blk['hidden']));
    $overHero = in_array($first['type'] ?? '', ['lp_hero', 'home_hero'], true);
@endphp
@extends('layouts.site', ['seo' => $seo, 'bodyClass' => 'page-info', 'headerVariant' => $overHero ? 'home' : 'solid'])

@section('content')
    @foreach ($page->c('blocks', []) as $i => $block)
        @continue(! empty($block['hidden']))
        @if (! empty($editing))<div data-blk="{{ $i }}" data-blk-type="{{ $block['type'] }}" style="display:contents">@endif
        @if ($block['type'] === 'lp_hero')
            @include('blocks.lp-hero', ['b' => $block, 'i' => $i])
        @else
            @includeIf('blocks.info.'.$block['type'], ['b' => $block, 'i' => $i])
        @endif
        @if (! empty($editing))</div>@endif
    @endforeach
@endsection
