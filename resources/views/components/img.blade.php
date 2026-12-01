@props([
    'src',
    'alt' => '',
    'sizes' => '100vw',
    'lazy' => true,
    'priority' => false,
])
@php
    $path = \App\Support\Media::fromWp($src);
    [$w, $h] = \App\Support\Media::size($path);
    $srcset = \App\Support\Media::srcset($path);
@endphp
<img src="{{ img_url($path) }}"
     @if ($srcset) srcset="{{ $srcset }}" sizes="{{ $sizes }}" @endif
     @if ($w) width="{{ $w }}" height="{{ $h }}" @endif
     alt="{{ $alt }}"
     @if ($priority) fetchpriority="high" @elseif ($lazy) loading="lazy" @endif
     decoding="async"
     {{ $attributes }}>
