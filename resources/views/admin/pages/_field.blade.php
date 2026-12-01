{{--
    One page-builder field (recursive). $f = schema field from App\Support\PageSchema, $obj = JS expression of the
    object that holds it (e.g. "b.data" or "it1"), $d = nesting depth (keeps loop variable names unique).
--}}
@php
    $key = $f['key'];
    $ref = $obj."['".$key."']";
    $in = 'w-full rounded-lg border border-line bg-white px-3 py-2 text-sm';
    $sm = 'rounded border border-line bg-white px-2 py-0.5 text-xs disabled:opacity-30';
    $lbl = '<span class="mb-1 block text-xs font-semibold uppercase tracking-wide text-muted">'.e($f['label']).'</span>';
    $it = 'it'.$d;
    $ix = 'ix'.$d;
@endphp
@switch($f['kind'])
    @case('bool')
        <label class="flex items-center gap-2 text-sm"><input type="checkbox" x-model="{{ $ref }}" class="size-4 accent-brand"> {{ $f['label'] }}@if ($key === 'hide_mobile') <span class="text-xs text-muted">(hide this section on phones)</span>@endif</label>
        @break

    @case('number')
        <label class="block">{!! $lbl !!}<input type="number" step="any" x-model.number="{{ $ref }}" class="{{ $in }} max-w-40"></label>
        @break

    @case('textarea')
        <label class="block">{!! $lbl !!}<textarea x-model="{{ $ref }}" rows="3" class="{{ $in }}"></textarea></label>
        @break

    @case('html')
        <label class="block">{!! $lbl !!}<textarea x-model="{{ $ref }}" rows="6" class="{{ $in }} font-mono text-xs"></textarea>
            <span class="mt-0.5 block text-xs text-muted">HTML: headings, paragraphs, lists, links, bold/italic. Scripts are removed.</span></label>
        @break

    @case('image')
        <div>
            {!! $lbl !!}
            <div class="flex items-center gap-3">
                <button type="button" class="grid h-16 w-24 shrink-0 place-items-center overflow-hidden rounded border border-line bg-sand/50 text-xs text-muted" @click="openPicker({{ $obj }}, '{{ $key }}')" :aria-label="{{ $ref }} ? 'Change photo' : 'Choose a photo'">
                    <img x-show="{{ $ref }}" :src="src({{ $ref }})" alt="" class="h-full w-full object-cover">
                    <span x-show="! {{ $ref }}">No photo</span>
                </button>
                <div class="min-w-0 flex-1 space-y-1">
                    <div class="flex flex-wrap gap-2">
                        <button type="button" class="rounded-full border border-brand px-3 py-1 text-xs font-semibold text-brand" @click="openPicker({{ $obj }}, '{{ $key }}')">Choose photo</button>
                        <button type="button" class="text-xs text-red-800 underline" x-show="{{ $ref }}" @click="clearImage({{ $obj }}, '{{ $key }}')">Remove</button>
                    </div>
                    <input type="text" x-model="{{ $ref }}" class="{{ $in }} py-1 font-mono text-xs" aria-label="{{ $f['label'] }} path" placeholder="images/...webp">
                </div>
            </div>
        </div>
        @break

    @case('images')
        <div>
            {!! $lbl !!}
            <div class="flex flex-wrap gap-2">
                <template x-for="({{ $it }}, {{ $ix }}) in {{ $ref }}" :key="{{ $ix }}">
                    <div class="w-24 space-y-1">
                        <button type="button" class="block h-16 w-24 overflow-hidden rounded border border-line bg-sand/50" @click="openPicker({{ $ref }}, {{ $ix }})" aria-label="Change photo"><img :src="src({{ $it }})" alt="" class="h-full w-full object-cover"></button>
                        <div class="flex gap-1">
                            <button type="button" class="{{ $sm }}" @click="moveItem({{ $ref }}, {{ $ix }}, -1)" :disabled="{{ $ix }} === 0" aria-label="Move left">&larr;</button>
                            <button type="button" class="{{ $sm }}" @click="moveItem({{ $ref }}, {{ $ix }}, 1)" :disabled="{{ $ix }} === {{ $ref }}.length - 1" aria-label="Move right">&rarr;</button>
                            <button type="button" class="{{ $sm }} border-red-300 text-red-800" @click="removeItem({{ $ref }}, {{ $ix }})" aria-label="Remove">&times;</button>
                        </div>
                    </div>
                </template>
                <button type="button" class="grid h-16 w-24 place-items-center rounded border border-dashed border-brand text-xs font-semibold text-brand" @click="addImage({{ $ref }})">+ Photo</button>
            </div>
        </div>
        @break

    @case('strings')
        <div>
            {!! $lbl !!}
            <ol class="space-y-2">
                <template x-for="({{ $it }}, {{ $ix }}) in {{ $ref }}" :key="{{ $ix }}">
                    <li class="flex gap-2">
                        <textarea x-model="{{ $ref }}[{{ $ix }}]" rows="2" class="{{ $in }}" :aria-label="'{{ $f['label'] }} ' + ({{ $ix }} + 1)"></textarea>
                        <div class="flex flex-col gap-1">
                            <button type="button" class="{{ $sm }}" @click="moveItem({{ $ref }}, {{ $ix }}, -1)" :disabled="{{ $ix }} === 0" aria-label="Move up">&uarr;</button>
                            <button type="button" class="{{ $sm }}" @click="moveItem({{ $ref }}, {{ $ix }}, 1)" :disabled="{{ $ix }} === {{ $ref }}.length - 1" aria-label="Move down">&darr;</button>
                            <button type="button" class="{{ $sm }} border-red-300 text-red-800" @click="removeItem({{ $ref }}, {{ $ix }})" aria-label="Remove">&times;</button>
                        </div>
                    </li>
                </template>
            </ol>
            <button type="button" class="mt-2 rounded border border-line px-3 py-1 text-xs" @click="addString({{ $ref }})">+ Add</button>
        </div>
        @break

    @case('group')
        <fieldset class="rounded-lg border border-line bg-sand/20 p-3">
            <legend class="px-1 text-xs font-semibold uppercase tracking-wide text-muted">{{ $f['label'] }}</legend>
            <div class="space-y-3">
                @foreach ($f['fields'] as $sub)
                    @include('admin.pages._field', ['f' => $sub, 'obj' => $ref, 'd' => $d + 1])
                @endforeach
            </div>
        </fieldset>
        @break

    @case('items')
        <div>
            {!! $lbl !!}
            <ol class="space-y-2">
                <template x-for="({{ $it }}, {{ $ix }}) in {{ $ref }}" :key="{{ $ix }}">
                    <li class="rounded-lg border border-line bg-white" x-data="{ o: false }">
                        <div class="flex items-center gap-2 px-3 py-2">
                            <button type="button" class="min-w-0 flex-1 truncate text-left text-sm" @click="o = ! o" :aria-expanded="o">
                                <span class="mr-1 inline-block w-5 text-xs text-muted" x-text="{{ $ix }} + 1"></span><span x-text="itemSummary({{ $it }})"></span>
                            </button>
                            <button type="button" class="{{ $sm }}" @click="moveItem({{ $ref }}, {{ $ix }}, -1)" :disabled="{{ $ix }} === 0" aria-label="Move up">&uarr;</button>
                            <button type="button" class="{{ $sm }}" @click="moveItem({{ $ref }}, {{ $ix }}, 1)" :disabled="{{ $ix }} === {{ $ref }}.length - 1" aria-label="Move down">&darr;</button>
                            <button type="button" class="{{ $sm }} border-red-300 text-red-800" @click="removeItem({{ $ref }}, {{ $ix }})" aria-label="Remove">&times;</button>
                        </div>
                        <div x-show="o" x-collapse class="space-y-3 border-t border-line p-3">
                            @foreach ($f['fields'] as $sub)
                                @include('admin.pages._field', ['f' => $sub, 'obj' => $it, 'd' => $d + 1])
                            @endforeach
                        </div>
                    </li>
                </template>
            </ol>
            <button type="button" class="mt-2 rounded border border-line px-3 py-1 text-xs" @click="addItem({{ $ref }}, @js($f['fields']))">+ Add {{ \Illuminate\Support\Str::singular(strtolower($f['label'])) }}</button>
        </div>
        @break

    @case('json')
        <label class="block">{!! $lbl !!}<textarea :value="jsonOf({{ $ref }})" @change="setJson({{ $obj }}, '{{ $key }}', $event.target.value)" rows="4" class="{{ $in }} font-mono text-xs"></textarea></label>
        @break

    @default
        <label class="block">{!! $lbl !!}<input type="text" x-model="{{ $ref }}" class="{{ $in }}"></label>
@endswitch
