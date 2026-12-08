{{-- One admin form field. Expects $f (field), $item, $cls and optional $wrap (wrapper classes). --}}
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
            $value = old($name, $raw ? \Illuminate\Support\Carbon::parse($raw)->format('Y-m-d\TH:i') : '');
        } elseif ($f['type'] === 'date') {
            $value = old($name, $raw ? \Illuminate\Support\Carbon::parse($raw)->format('Y-m-d') : '');
        } else {
            $value = old($name, $raw);
        }
        $required = str_contains($f['rules'], 'required');
        $err = $errors->first($name);
        $c = $cls.' '.($err ? 'border-red-700' : 'border-line');
    @endphp
    <div class="{{ $wrap ?? '' }}">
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
                <h2 class="-mb-1 mt-3 border-b border-line pb-1 font-serif text-lg font-bold text-brand">{{ $f['label'] }}</h2>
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
                                    <input type="text" :name="'{{ $name }}[' + i + '][{{ $ck }}]'" x-model="row.{{ $ck }}" placeholder="{{ $cl }}" aria-label="{{ $cl }}" class="{{ str_replace('w-full', '', $cls) }} border-line {{ $loop->first ? 'min-w-48 flex-1' : 'w-28' }}">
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
                <div x-data="{ days: @js($daysInit), open: 0, base: @js(rtrim(asset(''), '/').'/'), add() { this.days.push({ title: '', day_label: '', content_title: '', description: '', overnight: '', image_one: '', image_two: '', is_show_first: false }); this.open = this.days.length - 1; }, move(i, d) { const j = i + d; if (j < 0 || j >= this.days.length) return; [this.days[i], this.days[j]] = [this.days[j], this.days[i]]; this.open = j; } }">
                    <p class="mb-1 text-sm font-medium">{{ $f['label'] }}</p>
                    <p class="mb-3 text-sm text-muted">One card per day. Click a day to open it. Day numbers follow the order here; use Up and Down to move a day.</p>
                    <div class="space-y-3">
                        <template x-for="(d, i) in days" :key="i">
                            <div class="rounded-lg border border-line bg-sand/30">
                                <div class="flex flex-wrap items-center justify-between gap-2 p-3">
                                    <button type="button" class="flex min-w-0 flex-1 items-center gap-3 text-left" @click="open = open === i ? -1 : i" :aria-expanded="open === i">
                                        <img x-show="d.image_one" :src="base + d.image_one" alt="" class="h-12 w-16 shrink-0 rounded object-cover" loading="lazy">
                                        <span class="min-w-0"><b class="block text-sm" x-text="'Day ' + (d.day_label || (i + 1))"></b><span class="block truncate text-sm text-muted" x-text="d.title || 'Untitled day'"></span></span>
                                    </button>
                                    <span class="flex gap-3 text-sm">
                                        <button type="button" class="underline" @click="move(i, -1)" :disabled="i === 0">Up</button>
                                        <button type="button" class="underline" @click="move(i, 1)" :disabled="i === days.length - 1">Down</button>
                                        <button type="button" class="text-red-800 underline" @click="days.splice(i, 1); open = -1">Remove</button>
                                    </span>
                                </div>
                                <div x-show="open === i" class="space-y-3 border-t border-line p-3">
                                    <div class="grid gap-3 sm:grid-cols-2">
                                        <div><label class="mb-0.5 block text-sm font-medium">Title</label><input type="text" :name="'{{ $name }}[' + i + '][title]'" x-model="d.title" class="{{ $cls }} border-line"></div>
                                        <div><label class="mb-0.5 block text-sm font-medium">Day label <span class="font-normal text-muted">(e.g. 2-3; blank = day number)</span></label><input type="text" maxlength="20" :name="'{{ $name }}[' + i + '][day_label]'" x-model="d.day_label" class="{{ $cls }} border-line"></div>
                                    </div>
                                    <div><label class="mb-0.5 block text-sm font-medium">Intro line</label><textarea rows="2" :name="'{{ $name }}[' + i + '][content_title]'" x-model="d.content_title" class="{{ $cls }} border-line"></textarea></div>
                                    <div>
                                        <label class="mb-0.5 block text-sm font-medium">Day details</label>
                                        <div x-data="rte" x-modelable="html" x-model="d.description">
                                            @include('admin.resource._rte-bar')
                                            <div x-ref="ed" x-show="! source" contenteditable="true" class="rte-body {{ $cls }} min-h-40 overflow-auto border-line" @input="sync()" @blur="sync()"></div>
                                            <textarea :name="'{{ $name }}[' + i + '][description]'" x-model="html" x-show="source" rows="8" class="{{ $cls }} border-line font-mono text-sm"></textarea>
                                        </div>
                                    </div>
                                    <div class="grid gap-3 sm:grid-cols-2">
                                        <div><label class="mb-0.5 block text-sm font-medium">Overnight</label><input type="text" :name="'{{ $name }}[' + i + '][overnight]'" x-model="d.overnight" class="{{ $cls }} border-line"></div>
                                        <div class="flex items-end"><input type="hidden" :name="'{{ $name }}[' + i + '][is_show_first]'" :value="d.is_show_first ? 1 : 0"><label class="flex items-center gap-2 text-sm"><input type="checkbox" x-model="d.is_show_first" class="size-5 accent-brand"> Open this day first on the page</label></div>
                                    </div>
                                    <div class="grid gap-3 sm:grid-cols-2">
                                        @foreach (['image_one' => 'Image one', 'image_two' => 'Image two'] as $ik => $il)
                                            <div>
                                                <label class="mb-0.5 block text-sm font-medium">{{ $il }}</label>
                                                <div class="flex items-start gap-3">
                                                    <img x-show="d.{{ $ik }}" :src="base + d.{{ $ik }}" alt="" class="h-20 w-28 shrink-0 rounded border border-line object-cover" loading="lazy">
                                                    <span x-show="! d.{{ $ik }}" class="grid h-20 w-28 shrink-0 place-items-center rounded border border-dashed border-secondary bg-sand/50 text-xs text-muted">No image</span>
                                                    <input type="text" :name="'{{ $name }}[' + i + '][{{ $ik }}]'" x-model="d.{{ $ik }}" placeholder="images/wp/2026/12/photo.webp" class="{{ $cls }} border-line font-mono text-xs">
                                                </div>
                                            </div>
                                        @endforeach
                                    </div>
                                </div>
                            </div>
                        </template>
                    </div>
                    <button type="button" class="mt-3 rounded-lg border border-line bg-white px-3 py-1.5 text-sm hover:border-brand" @click="add()">+ Add day</button>
                    <p class="mt-2 text-xs text-muted">Images: pick a file in <a href="{{ route('admin.media.index') }}" class="underline" target="_blank" rel="noopener">Media</a>, then paste its path above. The picture appears as soon as the path is right.</p>
                </div>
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
                        <div x-data="rte" data-init="{{ $value }}">
                            @include('admin.resource._rte-bar')
                            <div x-ref="ed" x-show="! source" contenteditable="true" class="rte-body {{ $c }} min-h-60 overflow-auto" @input="sync()" @blur="sync()"></div>
                            <textarea id="{{ $id }}" name="{{ $name }}" x-model="html" x-show="source" rows="14" class="{{ $c }} font-mono text-sm">{{ $value }}</textarea>
                        </div>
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
        @if (! empty($f['help']) && ! in_array($f['type'], ['rows', 'children'], true))<p class="mt-1 text-xs text-muted">{{ $f['help'] }}</p>@endif
        @if ($err)<p class="mt-1 text-sm text-red-700" role="alert">{{ $err }}</p>@endif
    </div>
