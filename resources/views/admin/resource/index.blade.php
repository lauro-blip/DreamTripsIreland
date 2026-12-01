@extends('admin.layout')
@section('title', $def['label'])
@section('content')
@php
    use App\Http\Controllers\Admin\ResourceController;
    $labels = collect($def['fields'])->mapWithKeys(fn ($f) => [$f[0] => $f[2]]);
    $colLabel = fn ($path) => $labels[$path] ?? \Illuminate\Support\Str::headline(str_replace('.', ' ', \Illuminate\Support\Str::before($path, '.name') ?: $path));
    $canReorder = ($def['reorder'] ?? false) && ! request()->hasAny(['q']) && $items->lastPage() === 1;
@endphp
<div class="a-top">
    <h1>{{ $def['label'] }} <small style="font-weight:400;color:var(--a-muted)">({{ $items->total() }})</small></h1>
    <a class="a-btn" href="{{ route('admin.resource.create', $def['key']) }}">+ New {{ strtolower($def['singular']) }}</a>
</div>

<form class="a-filters a-panel" method="get" role="search">
    <label>Search<input type="search" name="q" value="{{ request('q') }}"></label>
    @foreach ($filterOptions as $col => $f)
        <label>{{ $f['label'] }}
            <select name="{{ $col }}"><option value="">All</option>
                @foreach ($f['options'] as $k => $v)<option value="{{ $k }}" @selected((string) request($col) === (string) $k)>{{ $v }}</option>@endforeach
            </select>
        </label>
    @endforeach
    <button class="a-btn">Filter</button>
</form>

@if ($canReorder)
    <p class="a-help">Drag rows (or use the ↑ ↓ buttons) to change the order the public site shows them in, then press “Save order”.</p>
    <form id="reorder-form" method="post" action="{{ route('admin.resource.reorder', $def['key']) }}" hidden style="margin-bottom:.75rem">
        @csrf <button class="a-btn">Save order</button>
    </form>
@endif

<div class="a-table-wrap">
<table class="a-table">
    <thead><tr>
        @if ($canReorder)<th><span class="sr-only">Order</span></th>@endif
        @foreach ($def['list'] as $col)<th>{{ $colLabel($col) }}</th>@endforeach
        <th>Actions</th>
    </tr></thead>
    <tbody @if ($canReorder) data-sortable="#reorder-form" @endif>
    @forelse ($items as $item)
        <tr data-id="{{ $item->id }}">
            @if ($canReorder)
                <td class="a-handle" style="white-space:nowrap">
                    <span aria-hidden="true">⠿</span>
                    <button type="button" class="a-btn a-btn--ghost a-btn--sm" data-move="up" aria-label="Move up">↑</button>
                    <button type="button" class="a-btn a-btn--ghost a-btn--sm" data-move="down" aria-label="Move down">↓</button>
                </td>
            @endif
            @foreach ($def['list'] as $i => $col)
                <td>
                    @if (in_array($col, $def['toggles'] ?? [], true))
                        <form class="a-inline" method="post" action="{{ route('admin.resource.toggle', [$def['key'], $item->id]) }}">
                            @csrf <input type="hidden" name="field" value="{{ $col }}">
                            <button class="a-badge a-badge--{{ $item->{$col} ? 'yes' : 'no' }}" style="border:0;cursor:pointer" title="Click to toggle">{{ $item->{$col} ? 'Yes' : 'No' }}</button>
                        </form>
                    @elseif ($i === 0)
                        <a href="{{ route('admin.resource.edit', [$def['key'], $item->id]) }}">{{ ResourceController::cell($item, $col) ?: '(untitled)' }}</a>
                    @else
                        {{ ResourceController::cell($item, $col) }}
                    @endif
                </td>
            @endforeach
            <td>
                <div class="a-actions">
                    <a class="a-btn a-btn--ghost a-btn--sm" href="{{ route('admin.resource.edit', [$def['key'], $item->id]) }}">Edit</a>
                    @if ($def['duplicate'] ?? false)
                        <form class="a-inline" method="post" action="{{ route('admin.resource.duplicate', [$def['key'], $item->id]) }}">@csrf<button class="a-btn a-btn--ghost a-btn--sm">Duplicate</button></form>
                    @endif
                    @if (method_exists($item, 'url'))
                        <a class="a-btn a-btn--ghost a-btn--sm" href="{{ $item->url() }}" target="_blank" rel="noopener">View ↗</a>
                    @endif
                </div>
            </td>
        </tr>
    @empty
        <tr><td colspan="{{ count($def['list']) + 2 }}">Nothing here yet.</td></tr>
    @endforelse
    </tbody>
</table>
</div>
<div class="a-pager">{{ $items->links() }}</div>
@endsection
