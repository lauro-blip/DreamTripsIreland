@extends('admin.layout')
@php
    use Illuminate\Support\Carbon;
    use Illuminate\Support\Str;
    $isNew = ! $item->exists;
    $title = $item->title ?? $item->name ?? $item->question ?? null;
    $cls = 'w-full rounded-lg border bg-white px-3 py-2.5 text-base';
@endphp
@section('title', $def['label'])
@section('heading', $isNew ? 'New '.strtolower($def['singular']) : Str::limit($title ?: $def['singular'], 70))
@section('actions')
    @if (! $isNew && method_exists($item, 'url'))<x-admin.button :href="$item->url()" variant="outline" target="_blank" rel="noopener">View on site &nearr;</x-admin.button>@endif
    <x-admin.button :href="route('admin.resource.index', $def['key'])" variant="outline">All {{ strtolower($def['label']) }}</x-admin.button>
@endsection

@section('content')
<form method="POST" enctype="multipart/form-data" class="max-w-3xl space-y-5 rounded-xl border border-line bg-white p-6"
      action="{{ $isNew ? route('admin.resource.store', $def['key']) : route('admin.resource.update', [$def['key'], $item->id]) }}">
    @csrf
    @unless ($isNew) @method('PUT') @endunless
    @foreach ($fields as $f)
        @php
            $name = $f['name'];
            $id = 'f_'.$name;
            $isRelation = $f['type'] === 'relation_many' && method_exists($item, $name);
            $raw = $isRelation ? null : $item->{$name};
            if ($f['type'] === 'relation_many') {
                $current = $isRelation
                    ? ($item->exists ? $item->{$name}()->pluck($item->{$name}()->getRelated()->getTable().'.id')->map(fn ($v) => (string) $v)->all() : [])
                    : array_map('strval', (array) ($raw ?? []));
                $current = array_map('strval', (array) old($name, $current));
            } elseif ($f['type'] === 'lines') {
                $value = old($name, is_array($raw) ? implode("\n", $raw) : $raw);
            } elseif ($f['type'] === 'json') {
                $value = old($name, $raw ? json_encode($raw, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) : '');
            } elseif ($f['type'] === 'datetime') {
                $value = old($name, $raw ? Carbon::parse($raw)->format('Y-m-d\TH:i') : '');
            } elseif ($f['type'] === 'date') {
                $value = old($name, $raw ? Carbon::parse($raw)->format('Y-m-d') : '');
            } else {
                $value = old($name, $raw);
            }
            $required = str_contains($f['rules'], 'required');
            $err = $errors->first($name);
            $c = $cls.' '.($err ? 'border-red-700' : 'border-line');
        @endphp
        <div>
            @switch($f['type'])
                @case('checkbox')
                    <input type="hidden" name="{{ $name }}" value="0">
                    <label class="flex items-center gap-3 text-sm" for="{{ $id }}"><input type="checkbox" id="{{ $id }}" name="{{ $name }}" value="1" class="size-5 accent-brand" @checked(old($name, $raw ?? in_array($name, ['is_published', 'is_active'], true)))> {{ $f['label'] }}</label>
                    @break
                @case('relation_many')
                    <fieldset>
                        <legend class="mb-1 block text-sm font-medium">{{ $f['label'] }}</legend>
                        <div class="flex flex-wrap gap-2">
                            @foreach ($f['options'] as $k => $v)
                                <label class="inline-flex cursor-pointer items-center gap-1.5 rounded-full border border-line px-3 py-1 text-sm has-[:checked]:border-brand has-[:checked]:bg-brand-soft"><input type="checkbox" name="{{ $name }}[]" value="{{ $k }}" class="accent-brand" @checked(in_array((string) $k, $current, true))> {{ $v }}</label>
                            @endforeach
                        </div>
                    </fieldset>
                    @break
                @case('image')
                    @include('admin.partials.image-field', ['name' => $name, 'label' => $f['label'], 'value' => $value])
                    @break
                @default
                    <label for="{{ $id }}" class="mb-1 block text-sm font-medium">{{ $f['label'] }}@if ($required) <span class="text-red-700" aria-hidden="true">*</span>@endif</label>
                    @switch($f['type'])
                        @case('textarea')
                        @case('lines')
                            <textarea id="{{ $id }}" name="{{ $name }}" rows="{{ $f['type'] === 'lines' ? 5 : 4 }}" class="{{ $c }}" @required($required)>{{ $value }}</textarea>
                            @break
                        @case('html')
                            <textarea id="{{ $id }}" name="{{ $name }}" rows="14" class="{{ $c }} font-mono text-sm">{{ $value }}</textarea>
                            <p class="mt-1 text-xs text-muted">HTML: headings (h2–h6), paragraphs, lists, links, bold/italic, images, tables. Scripts and event handlers are removed.</p>
                            @break
                        @case('json')
                            <textarea id="{{ $id }}" name="{{ $name }}" rows="5" class="{{ $c }} font-mono text-sm">{{ $value }}</textarea>
                            @break
                        @case('select')
                            <select id="{{ $id }}" name="{{ $name }}" class="{{ $c }}" @required($required)>
                                @unless ($required)<option value="">None</option>@endunless
                                @foreach ($f['options'] as $k => $v)<option value="{{ $k }}" @selected((string) $value === (string) $k)>{{ $v }}</option>@endforeach
                            </select>
                            @break
                        @case('number')
                            <input type="number" id="{{ $id }}" name="{{ $name }}" value="{{ $value }}" step="1" class="{{ $c }} max-w-48" @required($required)>
                            @break
                        @case('money')
                            <input type="number" id="{{ $id }}" name="{{ $name }}" value="{{ $value }}" step="0.01" min="0" class="{{ $c }} max-w-48" @required($required)>
                            @break
                        @case('date')
                            <input type="date" id="{{ $id }}" name="{{ $name }}" value="{{ $value }}" class="{{ $c }} max-w-60">
                            @break
                        @case('datetime')
                            <input type="datetime-local" id="{{ $id }}" name="{{ $name }}" value="{{ $value }}" class="{{ $c }} max-w-72">
                            @break
                        @default
                            <input type="text" id="{{ $id }}" name="{{ $name }}" value="{{ $value }}" class="{{ $c }}" @required($required)>
                    @endswitch
            @endswitch
            @if ($err)<p class="mt-1 text-sm text-red-700" role="alert">{{ $err }}</p>@endif
        </div>
    @endforeach
    <div class="flex gap-3 pt-2">
        <x-admin.button type="submit" variant="secondary">{{ $isNew ? 'Create' : 'Save' }}</x-admin.button>
        <x-admin.button :href="route('admin.resource.index', $def['key'])" variant="outline">Cancel</x-admin.button>
    </div>
</form>

@unless ($isNew)
    <form method="POST" action="{{ route('admin.resource.destroy', [$def['key'], $item->id]) }}" class="mt-6" data-confirm="Delete this {{ strtolower($def['singular']) }}? This cannot be undone.">
        @csrf @method('DELETE')
        <button class="text-sm text-red-800 underline">Delete {{ strtolower($def['singular']) }}</button>
    </form>
@endunless
@endsection
