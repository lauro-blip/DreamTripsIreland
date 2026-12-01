{{-- About / Team / Testimonials / Contact / FAQs / Group payment / Thank you: ordered content blocks (older site template). --}}
@extends('layouts.site', ['seo' => $seo, 'bodyClass' => 'page-info'])

@section('content')
    @foreach ($page->c('blocks', []) as $i => $block)
        @includeIf('blocks.info.'.$block['type'], ['b' => $block, 'i' => $i])
    @endforeach
@endsection
