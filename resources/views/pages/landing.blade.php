{{-- Category landing pages (Self Drive, Chauffeur Driven, Coach Tours + coach sub-pages, ad landing pages): ordered content blocks. --}}
@php
    // header: 'minimal' = logo only over the hero; 'home' = the homepage header (menu, transparent over the hero); default = solid bar above the hero
    $headerSetting = $page->c('header');
    $minimal = $headerSetting === 'minimal';
    // pages that open with a hero use the homepage header (transparent, over the picture)
    $first = collect($page->c('blocks', []))->first(fn ($blk) => empty($blk['hidden']));
    $overHero = in_array($first['type'] ?? '', ['lp_hero', 'home_hero'], true);
@endphp
@extends('layouts.site', ['seo' => $seo, 'bodyClass' => 'page-landing'.($minimal ? ' is-minimal' : ''), 'headerVariant' => $overHero || in_array($headerSetting, ['minimal', 'home'], true) ? 'home' : 'solid'])

@section('content')
    @foreach ($page->c('blocks', []) as $i => $block)
        @continue(! empty($block['hidden']))
        @if (! empty($editing))<div data-blk="{{ $i }}" data-blk-type="{{ $block['type'] }}" style="display:contents">@endif
        @if (str_starts_with($block['type'], 'st_'))
            @includeIf('blocks.style.'.substr($block['type'], 3), ['b' => $block, 'i' => $i])
        @else
            @includeIf('blocks.'.str_replace('_', '-', $block['type']), ['b' => $block, 'i' => $i])
        @endif
        @if (! empty($editing))</div>@endif
    @endforeach
@endsection
