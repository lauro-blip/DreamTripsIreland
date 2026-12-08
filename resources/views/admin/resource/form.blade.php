@extends('admin.layout')
@php
    use Illuminate\Support\Str;
    $isNew = ! $item->exists;
    $title = $item->title ?? $item->name ?? $item->question ?? null;
    $cls = 'w-full rounded-lg border bg-white px-3 py-2.5 text-base';
    // "sections" layout (packages): title on top, one card per section, publishing and categories in a right-hand sidebar.
    $sections = ($def['layout'] ?? null) === 'sections';
    $inZone = fn ($z) => $fields->filter(fn ($f) => $f['zone'] === $z);
    $cards = [];
    $cur = null;
    foreach ($fields as $f) {
        if ($f['zone']) { continue; }
        if ($f['type'] === 'heading') { $cur = $f['name']; $cards[$cur] = ['heading' => $f, 'fields' => []]; }
        elseif ($cur) { $cards[$cur]['fields'][] = $f; }
    }
    $hasError = fn ($list) => collect($list)->contains(fn ($f) => collect($errors->keys())->contains(fn ($k) => $k === $f['name'] || str_starts_with($k, $f['name'].'.')));
    $action = $isNew ? route('admin.resource.store', $def['key']) : route('admin.resource.update', [$def['key'], $item->id]);
    $saveLabel = $isNew ? 'Create' : 'Save changes';
@endphp
@section('title', $def['label'])
@section('heading', $isNew ? 'New '.strtolower($def['singular']) : Str::limit($title ?: $def['singular'], 70))
@section('actions')
    @if (! $isNew && method_exists($item, 'url'))<x-admin.button :href="$item->url()" variant="outline" target="_blank" rel="noopener">View on site &nearr;</x-admin.button>@endif
    <x-admin.button :href="route('admin.resource.index', $def['key'])" variant="outline">All {{ strtolower($def['label']) }}</x-admin.button>
@endsection

@section('content')
@if ($sections)
    <form method="POST" enctype="multipart/form-data" action="{{ $action }}" class="max-w-7xl">
        @csrf
        @unless ($isNew) @method('PUT') @endunless
        <div class="grid items-start gap-6 lg:grid-cols-[minmax(0,1fr)_20rem]">
            <div class="min-w-0 space-y-5">
                <div class="space-y-4 rounded-xl border border-line bg-white p-5">
                    @foreach ($inZone('top') as $f)
                        @include('admin.resource._field', ['f' => $f])
                    @endforeach
                </div>
                @foreach ($cards as $key => $card)
                    <details class="group rounded-xl border border-line bg-white" @if ($key !== '_seo' || $hasError($card['fields'])) open @endif>
                        <summary class="flex cursor-pointer list-none items-center justify-between gap-3 px-5 py-4">
                            <span>
                                <span class="font-serif text-lg font-bold text-brand">{{ $card['heading']['label'] }}</span>
                                @if ($hasError($card['fields']))<span class="ml-2 rounded-full bg-red-700 px-2 py-0.5 text-xs text-white">Needs attention</span>@endif
                                @if ($card['heading']['help'])<span class="block text-sm text-muted">{{ $card['heading']['help'] }}</span>@endif
                            </span>
                            <span class="text-muted transition group-open:rotate-180" aria-hidden="true">&#9662;</span>
                        </summary>
                        <div class="space-y-5 border-t border-line p-5">
                            @foreach ($card['fields'] as $f)
                                @include('admin.resource._field', ['f' => $f])
                            @endforeach
                        </div>
                    </details>
                @endforeach
            </div>

            <aside class="space-y-5 lg:sticky lg:top-4">
                <section class="rounded-xl border border-line bg-white">
                    <h2 class="border-b border-line px-4 py-3 font-serif text-lg font-bold text-brand">Publish</h2>
                    <div class="space-y-3 p-4">
                        @foreach ($inZone('publish') as $f)
                            @include('admin.resource._field', ['f' => $f])
                        @endforeach
                        <x-admin.button type="submit" variant="secondary" class="w-full justify-center">{{ $saveLabel }}</x-admin.button>
                        @unless ($isNew)
                            <button type="submit" form="delete-form" class="text-sm text-red-800 underline">Delete this {{ strtolower($def['singular']) }}</button>
                        @endunless
                    </div>
                </section>
                <section class="rounded-xl border border-line bg-white">
                    <h2 class="border-b border-line px-4 py-3 font-serif text-lg font-bold text-brand">Tour categories</h2>
                    <div class="space-y-4 p-4">
                        @foreach ($inZone('categories') as $f)
                            @include('admin.resource._field', ['f' => $f])
                        @endforeach
                    </div>
                </section>
                <section class="rounded-xl border border-line bg-white">
                    <h2 class="border-b border-line px-4 py-3 font-serif text-lg font-bold text-brand">Package details</h2>
                    <div class="space-y-4 p-4">
                        @foreach ($inZone('attributes') as $f)
                            @include('admin.resource._field', ['f' => $f])
                        @endforeach
                    </div>
                </section>
            </aside>
        </div>
    </form>
@else
    <form method="POST" enctype="multipart/form-data" class="max-w-3xl space-y-5 rounded-xl border border-line bg-white p-6" action="{{ $action }}">
        @csrf
        @unless ($isNew) @method('PUT') @endunless
        @foreach ($fields as $f)
            @include('admin.resource._field', ['f' => $f])
        @endforeach
        <div class="flex gap-3 pt-2">
            <x-admin.button type="submit" variant="secondary">{{ $saveLabel }}</x-admin.button>
            <x-admin.button :href="route('admin.resource.index', $def['key'])" variant="outline">Cancel</x-admin.button>
        </div>
    </form>
@endif

@unless ($isNew)
    <form id="delete-form" method="POST" action="{{ route('admin.resource.destroy', [$def['key'], $item->id]) }}" class="mt-6" data-confirm="Delete this {{ strtolower($def['singular']) }}? This cannot be undone.">
        @csrf @method('DELETE')
        @unless ($sections)<button class="text-sm text-red-800 underline">Delete {{ strtolower($def['singular']) }}</button>@endunless
    </form>
@endunless
@endsection
