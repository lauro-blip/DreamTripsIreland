{{-- Travel-style landing pages (Solo, Women, Seniors, Group trip): ordered content blocks. --}}
@extends('layouts.site', ['seo' => $seo, 'bodyClass' => 'page-style'])

@section('content')
    @foreach ($page->c('blocks', []) as $i => $block)
        @if (! empty($block['hide_mobile']))
            {{-- hidden on phones on the reference page --}}
            <div class="st-hide-mobile">@includeIf('blocks.style.'.substr($block['type'], 3), ['b' => $block, 'i' => $i])</div>
        @else
            @includeIf('blocks.style.'.substr($block['type'], 3), ['b' => $block, 'i' => $i])
        @endif
    @endforeach
@endsection
