{{-- Icon by name: "svg:<name>" renders an inline SVG from <x-icon>, anything else an ElementsKit font glyph. --}}
@props(['name'])
@php
    // Font Awesome names used on the reference → our inline SVG names
    $aliases = ['headphones-alt' => 'headphones', 'bus-alt' => 'bus', 'check-square' => 'check-square', 'microphone-alt' => 'user-tie'];
    if (strtolower($name) === 'safe-house') { $name = 'svg:safe-house'; } // not in the icon font subset
    if (str_starts_with($name, 'svg:')) { $svg = substr($name, 4); $svg = $aliases[$svg] ?? $svg; }
@endphp
@if (str_starts_with($name, 'svg:'))
    <x-icon :name="$svg" {{ $attributes->merge(['class' => 'ico-svg']) }} />
@else
    <i {{ $attributes->merge(['class' => 'icon icon-'.$name, 'aria-hidden' => 'true']) }}></i>
@endif
