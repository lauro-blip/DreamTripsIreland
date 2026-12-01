{{-- About / Team / Testimonials / Contact / FAQs / Group payment / Thank you: ordered content blocks (older site template). --}}
@extends('layouts.site', ['seo' => $seo, 'bodyClass' => 'page-info'])

@section('content')
    @foreach ($page->c('blocks', []) as $i => $block)
        @continue(! empty($block['hidden']))
        @if (! empty($editing))<div data-blk="{{ $i }}" data-blk-type="{{ $block['type'] }}" style="display:contents">@endif
        @includeIf('blocks.info.'.$block['type'], ['b' => $block, 'i' => $i])
        @if (! empty($editing))</div>@endif
    @endforeach
@endsection
