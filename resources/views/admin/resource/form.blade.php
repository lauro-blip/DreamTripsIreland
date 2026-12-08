@extends('admin.layout')
@php
    use Illuminate\Support\Carbon;
    use Illuminate\Support\Str;
    $isNew = ! $item->exists;
    $title = $item->title ?? $item->name ?? $item->question ?? null;
    $cls = 'w-full rounded-lg border bg-white px-3 py-2.5 text-base';
    // Forms with three or more headings (packages) become tabs: one short step at a time instead of one very long page.
    $tabbed = $fields->where('type', 'heading')->count() >= 3;
    $secs = [];
    $cur = null;
    foreach ($fields as $sf) {
        if ($sf['type'] === 'heading') {
            $cur = $sf['name'];
            $secs[$cur] = ['label' => $sf['label'], 'err' => 0];
        } elseif ($cur && collect($errors->keys())->contains(fn ($k) => $k === $sf['name'] || str_starts_with($k, $sf['name'].'.'))) {
            $secs[$cur]['err']++;
        }
    }
    $firstErr = collect($secs)->filter(fn ($x) => $x['err'])->keys()->first();
    $wideTypes = ['text', 'textarea', 'lines', 'html', 'json', 'rows', 'children', 'image', 'relation_many', 'heading'];
@endphp
@section('title', $def['label'])
@section('heading', $isNew ? 'New '.strtolower($def['singular']) : Str::limit($title ?: $def['singular'], 70))
@section('actions')
    @if (! $isNew && method_exists($item, 'url'))<x-admin.button :href="$item->url()" variant="outline" target="_blank" rel="noopener">View on site &nearr;</x-admin.button>@endif
    <x-admin.button :href="route('admin.resource.index', $def['key'])" variant="outline">All {{ strtolower($def['label']) }}</x-admin.button>
@endsection

@section('content')
<form method="POST" enctype="multipart/form-data" class="{{ $tabbed ? 'max-w-4xl' : 'max-w-3xl space-y-5' }} rounded-xl border border-line bg-white p-6"
      @if ($tabbed) x-data="{ tab: @js($firstErr) || (@js(array_keys($secs)).includes(location.hash.slice(1)) ? location.hash.slice(1) : @js(array_key_first($secs))) }" @endif
      action="{{ $isNew ? route('admin.resource.store', $def['key']) : route('admin.resource.update', [$def['key'], $item->id]) }}">
    @csrf
    @unless ($isNew) @method('PUT') @endunless
    @if ($tabbed)
        <nav class="-mx-1 mb-6 flex flex-wrap gap-1 border-b border-line pb-3" role="tablist" aria-label="Sections">
            @foreach ($secs as $key => $sec)
                <button type="button" role="tab" id="tab_{{ $key }}" :aria-selected="tab === '{{ $key }}'" @click="tab = '{{ $key }}'; history.replaceState(null, '', '#{{ $key }}')"
                        class="rounded-lg px-3.5 py-2 text-sm font-medium transition" :class="tab === '{{ $key }}' ? 'bg-brand text-white' : 'text-muted hover:bg-sand'">
                    {{ $sec['label'] }}@if ($sec['err']) <span class="ml-1 inline-block rounded-full bg-red-700 px-1.5 text-xs text-white" title="{{ $sec['err'] }} to fix">!</span>@endif
                </button>
            @endforeach
        </nav>
    @endif
    @foreach ($fields as $f)
        @php
            $name = $f['name'];
            $id = 'f_'.$name;
            $isRelation = $f['type'] === 'relation_many' && method_exists($item, $name);
            $raw = ($isRelation || $f['type'] === 'heading' || $f['type'] === 'children') ? null : $item->{$name};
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
        @if ($tabbed && $f['type'] === 'heading')
            @if (! $loop->first)</div>@endif
            <div x-show="tab === '{{ $name }}'" role="tabpanel" aria-labelledby="tab_{{ $name }}" class="grid gap-x-6 gap-y-5 sm:grid-cols-2">
        @endif
        <div @class(['sm:col-span-2' => $tabbed && in_array($f['type'], $wideTypes, true)])>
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
                @case('heading')
                    <h2 @class(['border-b border-line pb-1 font-serif text-lg font-bold text-brand', '-mb-1 mt-3' => ! $tabbed])>{{ $f['label'] }}</h2>
                    @break
                @case('rows')
                    @php $cols = $f['columns']; $rowsInit = array_values((array) old($name, $raw ?? [])); @endphp
                    <fieldset x-data="{ rows: @js($rowsInit), add() { this.rows.push({ @foreach ($cols as $ck => $cl){{ $ck }}: '', @endforeach }) } }">
                        <legend class="mb-1 block text-sm font-medium">{{ $f['label'] }}</legend>
                        @if ($f['help'])<p class="mb-2 text-xs text-muted">{{ $f['help'] }}</p>@endif
                        <div class="space-y-2">
                            <template x-for="(row, i) in rows" :key="i">
                                <div class="flex flex-wrap items-center gap-2">
                                    @foreach ($cols as $ck => $cl)
                                        <input type="text" :name="'{{ $name }}[' + i + '][{{ $ck }}]'" x-model="row.{{ $ck }}" placeholder="{{ $cl }}" aria-label="{{ $cl }}" class="{{ $cls }} border-line {{ $loop->first ? 'min-w-48 flex-1' : 'w-28' }}">
                                    @endforeach
                                    <button type="button" class="text-sm text-red-800 underline" @click="rows.splice(i, 1)">Remove</button>
                                </div>
                            </template>
                        </div>
                        <button type="button" class="mt-2 rounded-lg border border-line bg-white px-3 py-1.5 text-sm hover:border-brand" @click="add()">+ Add row</button>
                    </fieldset>
                    @break
                @case('children')
                    @php
                        $daysInit = old($name) !== null ? array_values((array) old($name)) : ($item->exists ? $item->{$name}->map(fn ($d) => [
                            'title' => $d->title, 'day_label' => $d->day_label, 'content_title' => $d->content_title, 'description' => $d->description, 'overnight' => $d->overnight,
                            'image_one' => $d->image_one, 'image_two' => $d->image_two, 'is_show_first' => (bool) $d->is_show_first,
                        ])->all() : []);
                    @endphp
                    <fieldset x-data="{ days: @js($daysInit), add() { this.days.push({ title: '', day_label: '', content_title: '', description: '', overnight: '', image_one: '', image_two: '', is_show_first: false }) }, move(i, d) { const j = i + d; if (j < 0 || j >= this.days.length) return; [this.days[i], this.days[j]] = [this.days[j], this.days[i]]; } }">
                        <legend class="mb-1 block text-sm font-medium">{{ $f['label'] }}</legend>
                        @if ($f['help'])<p class="mb-2 text-xs text-muted">{{ $f['help'] }} Day numbers follow the order below.</p>@endif
                        <div class="space-y-3">
                            <template x-for="(d, i) in days" :key="i">
                                <div class="rounded-lg border border-line bg-sand/30 p-3">
                                    <div class="mb-2 flex items-center justify-between gap-2">
                                        <b class="text-sm" x-text="'Day ' + (i + 1)"></b>
                                        <span class="flex gap-3 text-sm">
                                            <button type="button" class="underline" @click="move(i, -1)" :disabled="i === 0">Up</button>
                                            <button type="button" class="underline" @click="move(i, 1)" :disabled="i === days.length - 1">Down</button>
                                            <button type="button" class="text-red-800 underline" @click="days.splice(i, 1)">Remove</button>
                                        </span>
                                    </div>
                                    <div class="grid gap-2 sm:grid-cols-2">
                                        <div><label class="mb-0.5 block text-xs text-muted">Title</label><input type="text" :name="'{{ $name }}[' + i + '][title]'" x-model="d.title" class="{{ $cls }} border-line"></div>
                                        <div><label class="mb-0.5 block text-xs text-muted">Content title</label><input type="text" :name="'{{ $name }}[' + i + '][content_title]'" x-model="d.content_title" class="{{ $cls }} border-line"></div>
                                        <div><label class="mb-0.5 block text-xs text-muted">Day label (e.g. 2-3; blank = day number)</label><input type="text" maxlength="20" :name="'{{ $name }}[' + i + '][day_label]'" x-model="d.day_label" class="{{ $cls }} border-line"></div>
                                    </div>
                                    <div class="mt-2"><label class="mb-0.5 block text-xs text-muted">Content (simple HTML allowed)</label><textarea rows="5" :name="'{{ $name }}[' + i + '][description]'" x-model="d.description" class="{{ $cls }} border-line font-mono text-sm"></textarea></div>
                                    <div class="mt-2 grid gap-2 sm:grid-cols-2">
                                        <div><label class="mb-0.5 block text-xs text-muted">Overnight</label><input type="text" :name="'{{ $name }}[' + i + '][overnight]'" x-model="d.overnight" class="{{ $cls }} border-line"></div>
                                        <div class="flex items-end"><input type="hidden" :name="'{{ $name }}[' + i + '][is_show_first]'" :value="d.is_show_first ? 1 : 0"><label class="flex items-center gap-2 text-sm"><input type="checkbox" x-model="d.is_show_first" class="size-5 accent-brand"> Open this day first</label></div>
                                        <div><label class="mb-0.5 block text-xs text-muted">Image one (path from Media)</label><input type="text" :name="'{{ $name }}[' + i + '][image_one]'" x-model="d.image_one" class="{{ $cls }} border-line font-mono text-sm"></div>
                                        <div><label class="mb-0.5 block text-xs text-muted">Image two (path from Media)</label><input type="text" :name="'{{ $name }}[' + i + '][image_two]'" x-model="d.image_two" class="{{ $cls }} border-line font-mono text-sm"></div>
                                    </div>
                                </div>
                            </template>
                        </div>
                        <button type="button" class="mt-3 rounded-lg border border-line bg-white px-3 py-1.5 text-sm hover:border-brand" @click="add()">+ Add day</button>
                        <p class="mt-1 text-xs text-muted">Upload images in <a href="{{ route('admin.media.index') }}" class="underline" target="_blank" rel="noopener">Media</a>, then paste the image path here.</p>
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
            @if (! empty($f['help']) && ! in_array($f['type'], ['rows', 'children'], true))<p class="mt-1 {{ $f['type'] === 'heading' ? 'text-sm' : 'text-xs' }} text-muted">{{ $f['help'] }}</p>@endif
            @if ($err)<p class="mt-1 text-sm text-red-700" role="alert">{{ $err }}</p>@endif
        </div>
    @endforeach
    @if ($tabbed)</div>@endif
    <div @class(['flex gap-3', 'pt-2' => ! $tabbed, 'sticky bottom-0 z-10 -mx-6 -mb-6 mt-6 rounded-b-xl border-t border-line bg-white/95 px-6 py-3 backdrop-blur' => $tabbed])>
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
