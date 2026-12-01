{{-- Travel-style landing pages (Solo, Women, Seniors, Group trip): ordered content blocks. --}}
@extends('layouts.site', ['seo' => $seo, 'bodyClass' => 'page-style'])

@section('content')
    @foreach ($page->c('blocks', []) as $i => $block)
        @includeIf('blocks.style.'.substr($block['type'], 3), ['b' => $block, 'i' => $i])
    @endforeach
@endsection
