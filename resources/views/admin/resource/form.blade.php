@extends('admin.layout')
@section('title', ($item->exists ? 'Edit ' : 'New ').strtolower($def['singular']))
@section('content')
@php
    $isNew = ! $item->exists;
    $title = $item->title ?? $item->name ?? $item->question ?? null;
@endphp
<div class="a-top">
    <h1>{{ $isNew ? 'New '.strtolower($def['singular']) : \Illuminate\Support\Str::limit($title ?: $def['singular'], 70) }}</h1>
    <div class="a-actions">
        @if (! $isNew && method_exists($item, 'url'))<a class="a-btn a-btn--ghost" href="{{ $item->url() }}" target="_blank" rel="noopener">View on site ↗</a>@endif
        <a href="{{ route('admin.resource.index', $def['key']) }}">← All {{ strtolower($def['label']) }}</a>
    </div>
</div>

<form method="post" enctype="multipart/form-data"
      action="{{ $isNew ? route('admin.resource.store', $def['key']) : route('admin.resource.update', [$def['key'], $item->id]) }}">
    @csrf
    @unless ($isNew) @method('put') @endunless
    <div class="a-panel">
        @foreach ($fields as $f)
            @php
                $name = $f['name'];
                $id = 'f_'.$name;
                $isRelation = $f['type'] === 'relation_many' && method_exists($item, $name);
                $raw = $isRelation ? null : $item->{$name};
                if ($f['type'] === 'relation_many') {
                    if ($isRelation) {
                        $current = $item->exists ? $item->{$name}()->pluck($item->{$name}()->getRelated()->getTable().'.id')->map(fn ($v) => (string) $v)->all() : [];
                    } else {
                        $current = array_map('strval', (array) ($raw ?? []));
                    }
                    $current = array_map('strval', (array) old($name, $current));
                } elseif ($f['type'] === 'lines') {
                    $value = old($name, is_array($raw) ? implode("\n", $raw) : $raw);
                } elseif ($f['type'] === 'json') {
                    $value = old($name, $raw ? json_encode($raw, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) : '');
                } elseif ($f['type'] === 'datetime') {
                    $value = old($name, $raw ? \Illuminate\Support\Carbon::parse($raw)->format('Y-m-d\TH:i') : '');
                } elseif ($f['type'] === 'date') {
                    $value = old($name, $raw ? \Illuminate\Support\Carbon::parse($raw)->format('Y-m-d') : '');
                } else {
                    $value = old($name, $raw);
                }
                $required = str_contains($f['rules'], 'required');
                $err = $errors->first($name);
            @endphp
            <div class="a-field">
                @switch($f['type'])
                    @case('checkbox')
                        <input type="hidden" name="{{ $name }}" value="0">
                        <label class="a-check" for="{{ $id }}"><input type="checkbox" id="{{ $id }}" name="{{ $name }}" value="1" @checked(old($name, $raw ?? ($name === 'is_published' || $name === 'is_active')))> {{ $f['label'] }}</label>
                        @break
                    @case('relation_many')
                        <fieldset style="border:0;padding:0;margin:0">
                            <legend class="a-label">{{ $f['label'] }}</legend>
                            <div class="a-checks">
                                @foreach ($f['options'] as $k => $v)
                                    <label><input type="checkbox" name="{{ $name }}[]" value="{{ $k }}" @checked(in_array((string) $k, $current, true))> {{ $v }}</label>
                                @endforeach
                            </div>
                        </fieldset>
                        @break
                    @case('image')
                        @include('admin.partials.image-field', ['name' => $name, 'label' => $f['label'], 'value' => $value])
                        @break
                    @default
                        <label for="{{ $id }}">{{ $f['label'] }}@if ($required) <span aria-hidden="true" style="color:var(--a-danger)">*</span>@endif</label>
                        @switch($f['type'])
                            @case('textarea')
                            @case('lines')
                                <textarea id="{{ $id }}" name="{{ $name }}" rows="{{ $f['type'] === 'lines' ? 5 : 4 }}" @required($required) @if ($err) aria-invalid="true" @endif>{{ $value }}</textarea>
                                @break
                            @case('html')
                                <textarea id="{{ $id }}" name="{{ $name }}" class="a-code" @if ($err) aria-invalid="true" @endif>{{ $value }}</textarea>
                                <small>Allowed tags: headings (h2–h6), p, br, lists, links, bold/italic, images, blockquote, tables. Scripts and inline event handlers are removed.</small>
                                @break
                            @case('json')
                                <textarea id="{{ $id }}" name="{{ $name }}" class="a-code" style="min-height:120px" @if ($err) aria-invalid="true" @endif>{{ $value }}</textarea>
                                @break
                            @case('select')
                                <select id="{{ $id }}" name="{{ $name }}" @required($required)>
                                    @unless ($required)<option value="">—</option>@endunless
                                    @foreach ($f['options'] as $k => $v)<option value="{{ $k }}" @selected((string) $value === (string) $k)>{{ $v }}</option>@endforeach
                                </select>
                                @break
                            @case('number')
                                <input type="number" id="{{ $id }}" name="{{ $name }}" value="{{ $value }}" step="1" @required($required)>
                                @break
                            @case('money')
                                <input type="number" id="{{ $id }}" name="{{ $name }}" value="{{ $value }}" step="0.01" min="0" @required($required)>
                                @break
                            @case('date')
                                <input type="date" id="{{ $id }}" name="{{ $name }}" value="{{ $value }}">
                                @break
                            @case('datetime')
                                <input type="datetime-local" id="{{ $id }}" name="{{ $name }}" value="{{ $value }}">
                                @break
                            @default
                                <input type="text" id="{{ $id }}" name="{{ $name }}" value="{{ $value }}" @required($required) @if ($err) aria-invalid="true" @endif>
                        @endswitch
                @endswitch
                @if ($err)<p class="a-error">{{ $err }}</p>@endif
            </div>
        @endforeach
    </div>
    <div class="a-actions">
        <button class="a-btn">{{ $isNew ? 'Create' : 'Save changes' }}</button>
        <a href="{{ route('admin.resource.index', $def['key']) }}">Cancel</a>
    </div>
</form>

@unless ($isNew)
    <form method="post" action="{{ route('admin.resource.destroy', [$def['key'], $item->id]) }}" style="margin-top:2rem"
          data-confirm="Delete this {{ strtolower($def['singular']) }}? This cannot be undone.">
        @csrf @method('delete')
        <button class="a-btn a-btn--danger a-btn--sm">Delete {{ strtolower($def['singular']) }}</button>
    </form>
@endunless
@endsection
