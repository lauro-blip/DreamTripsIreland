{{-- Category landing pages (Self Drive, Chauffeur Driven, Coach Tours + coach sub-pages, ad landing pages): ordered content blocks. --}}
@php $minimal = $page->c('header') === 'minimal'; @endphp
@extends('layouts.site', ['seo' => $seo, 'bodyClass' => 'page-landing'.($minimal ? ' is-minimal' : ''), 'headerVariant' => $minimal ? 'home' : 'solid'])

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
