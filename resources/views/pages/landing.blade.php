{{-- Category landing pages (Self Drive, Chauffeur Driven, Coach Tours + coach sub-pages): ordered content blocks. --}}
@extends('layouts.site', ['seo' => $seo, 'bodyClass' => 'page-landing'])

@section('content')
    @foreach ($page->c('blocks', []) as $i => $block)
        @includeIf('blocks.'.str_replace('_', '-', $block['type']), ['b' => $block, 'i' => $i])
    @endforeach
@endsection
