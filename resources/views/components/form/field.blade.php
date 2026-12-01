{{-- One form field: visually-hidden label (the reference uses placeholder-style fields), input slot, error message. --}}
@props(['name', 'label', 'uid', 'err', 'required' => false, 'select' => false])
@php $id = $uid.'-'.$name; $msg = $err->first($name); @endphp
<div {{ $attributes->class(['eform__field', 'is-select' => $select, 'has-error' => $msg]) }}
     :class="{ 'has-error': errors['{{ $name }}'] }">
    <label for="{{ $id }}" class="eform__label">{{ $label }}@if ($required)<span aria-hidden="true">*</span>@endif</label>
    {{ $slot }}
    @if ($select)<span class="eform__chev" aria-hidden="true"><x-icon name="chevron-down" /></span>@endif
    <p class="eform__error" id="{{ $id }}-error" x-text="errors['{{ $name }}'] || '{{ addslashes($msg) }}'" @if (! $msg) x-show="errors['{{ $name }}']" x-cloak @endif>{{ $msg }}</p>
</div>
