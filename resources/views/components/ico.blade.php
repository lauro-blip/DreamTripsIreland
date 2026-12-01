{{-- Icon by name: "svg:<name>" renders an inline SVG from <x-icon>, anything else an ElementsKit font glyph. --}}
@props(['name'])
@if (str_starts_with($name, 'svg:'))
    <x-icon :name="substr($name, 4)" {{ $attributes->merge(['class' => 'ico-svg']) }} />
@else
    <i {{ $attributes->merge(['class' => 'icon icon-'.$name, 'aria-hidden' => 'true']) }}></i>
@endif
