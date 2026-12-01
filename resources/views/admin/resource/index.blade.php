@extends('admin.layout')
@section('title', $def['label'])
@section('actions')<x-admin.button :href="route('admin.resource.create', $def['key'])" variant="secondary">Add new</x-admin.button>@endsection
@section('content')
@php
    use App\Http\Controllers\Admin\ResourceController;
    use Illuminate\Support\Str;
    $labels = collect($def['fields'])->mapWithKeys(fn ($f) => [$f[0] => $f[2]]);
    $colLabel = fn ($path) => Str::limit($labels[$path] ?? Str::headline(str_replace('.', ' ', Str::before($path, '.name') ?: $path)), 28);
    $canReorder = ($def['reorder'] ?? false) && ! request()->hasAny(['q']) && $items->lastPage() === 1;
    $field = 'rounded-lg border border-line bg-white px-3 py-2';
@endphp

<form method="GET" class="mb-5 flex flex-wrap gap-3 rounded-xl border border-line bg-white p-4" role="search">
    <input type="search" name="q" value="{{ request('q') }}" placeholder="Search" aria-label="Search" class="{{ $field }} min-w-56 flex-1">
    @foreach ($filterOptions as $col => $f)
        <select name="{{ $col }}" aria-label="{{ $f['label'] }}" class="{{ $field }}"><option value="">All {{ strtolower(Str::plural($f['label'])) }}</option>
            @foreach ($f['options'] as $k => $v)<option value="{{ $k }}" @selected((string) request($col) === (string) $k)>{{ $v }}</option>@endforeach
        </select>
    @endforeach
    <x-admin.button type="submit" variant="secondary" class="!py-2">Filter</x-admin.button>
</form>

@if ($canReorder)
    <p class="mb-2 text-sm text-muted">Drag rows (or use &uarr; &darr;) to change the order on the site, then press "Save order".</p>
    <form id="reorder-form" method="POST" action="{{ route('admin.resource.reorder', $def['key']) }}" hidden class="mb-3">@csrf <x-admin.button type="submit" variant="primary" class="!py-2">Save order</x-admin.button></form>
@endif

<div class="overflow-x-auto rounded-xl border border-line bg-white">
    <table class="w-full text-sm">
        <thead class="bg-sand text-left"><tr>
            @if ($canReorder)<th class="w-24 p-3"><span class="sr-only">Order</span></th>@endif
            @foreach ($def['list'] as $col)<th class="p-3">{{ $colLabel($col) }}</th>@endforeach
            <th class="p-3 text-right">Actions</th>
        </tr></thead>
        <tbody @if ($canReorder) data-sortable="#reorder-form" @endif>
        @forelse ($items as $item)
            <tr class="border-t border-line" data-id="{{ $item->id }}">
                @if ($canReorder)
                    <td class="whitespace-nowrap p-3 text-muted">
                        <span aria-hidden="true" class="cursor-grab">⠿</span>
                        <button type="button" class="rounded border border-line px-2 py-0.5" data-move="up" aria-label="Move up">&uarr;</button>
                        <button type="button" class="rounded border border-line px-2 py-0.5" data-move="down" aria-label="Move down">&darr;</button>
                    </td>
                @endif
                @foreach ($def['list'] as $i => $col)
                    <td class="max-w-xs truncate p-3">
                        @if (in_array($col, $def['toggles'] ?? [], true))
                            <form method="POST" action="{{ route('admin.resource.toggle', [$def['key'], $item->id]) }}">
                                @csrf <input type="hidden" name="field" value="{{ $col }}">
                                <button class="rounded-full px-2.5 py-0.5 text-xs font-semibold {{ $item->{$col} ? 'bg-green-100 text-green-900' : 'bg-sand text-muted' }}" title="Click to switch">{{ $item->{$col} ? 'Yes' : 'No' }}</button>
                            </form>
                        @elseif ($i === 0)
                            <a class="text-brand underline" href="{{ route('admin.resource.edit', [$def['key'], $item->id]) }}">{{ ResourceController::cell($item, $col) ?: '(untitled)' }}</a>
                        @else
                            {{ ResourceController::cell($item, $col) }}
                        @endif
                    </td>
                @endforeach
                <td class="p-3">
                    <div class="flex flex-wrap items-center gap-2 md:justify-end">
                        @if ($def['duplicate'] ?? false)
                            <form method="POST" action="{{ route('admin.resource.duplicate', [$def['key'], $item->id]) }}">@csrf<button class="rounded border border-line px-3 py-1">Duplicate</button></form>
                        @endif
                        @if (method_exists($item, 'url'))<a class="rounded border border-line px-3 py-1" href="{{ $item->url() }}" target="_blank" rel="noopener">View &nearr;</a>@endif
                        <a class="rounded bg-brand px-3 py-1 text-white" href="{{ route('admin.resource.edit', [$def['key'], $item->id]) }}">Edit</a>
                    </div>
                </td>
            </tr>
        @empty
            <tr><td colspan="{{ count($def['list']) + 2 }}" class="p-6 text-center text-muted">Nothing here yet.</td></tr>
        @endforelse
        </tbody>
    </table>
</div>
<div class="adm-pager mt-4">{{ $items->links() }}</div>
@endsection
