{{-- Travel-style landing pages (Solo, Women, Seniors, Group trip): ordered content blocks. --}}
@php
    // pages that open with a hero use the homepage header (transparent, over the picture)
    $first = collect($page->c('blocks', []))->first(fn ($blk) => empty($blk['hidden']));
    $overHero = in_array($first['type'] ?? '', ['lp_hero', 'home_hero'], true);
@endphp
@extends('layouts.site', ['seo' => $seo, 'bodyClass' => 'page-style', 'headerVariant' => $overHero ? 'home' : 'solid'])

@section('content')
    @foreach ($page->c('blocks', []) as $i => $block)
        @continue(! empty($block['hidden']))
        @if (! empty($editing))<div data-blk="{{ $i }}" data-blk-type="{{ $block['type'] }}" style="display:contents">@endif
        @if ($block['type'] === 'lp_hero')
            @include('blocks.lp-hero', ['b' => $block, 'i' => $i])
        @elseif (! empty($block['hide_mobile']))
            {{-- hidden on phones on the reference page --}}
            <div class="st-hide-mobile">@includeIf('blocks.style.'.substr($block['type'], 3), ['b' => $block, 'i' => $i])</div>
        @else
            @includeIf('blocks.style.'.substr($block['type'], 3), ['b' => $block, 'i' => $i])
        @endif
        @if (! empty($editing))</div>@endif
    @endforeach
@endsection
