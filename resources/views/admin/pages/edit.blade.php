@extends('admin.layout')
@php
    $isNew = ! $page->exists;
    $custom = ! $page->is_system;
    $in = 'w-full rounded-lg border border-line bg-white px-3 py-2.5';
    $card = 'rounded-xl border border-line bg-white p-5 sm:p-6';
    $viewUrl = $page->exists && $page->slug !== 'thank-you' ? ($page->slug === 'home' ? u('/') : u('/'.$page->slug)) : null;
    $sm = 'rounded border border-line bg-white px-2 py-1 text-xs disabled:opacity-30';
@endphp
@section('title', $isNew ? 'New page' : 'Edit page')
@section('heading', $isNew ? 'New page' : 'Edit: '.$page->title)
@section('actions')
    @if ($viewUrl)<x-admin.button :href="$viewUrl" variant="outline" target="_blank" rel="noopener">{{ $page->is_published ? 'View page' : 'Draft (not public)' }} &nearr;</x-admin.button>@endif
    <x-admin.button :href="route('admin.pages.index')" variant="outline">All pages</x-admin.button>
@endsection

@section('content')
<form method="POST" action="{{ $isNew ? route('admin.pages.store') : route('admin.pages.update', $page) }}" x-data="pageBuilder(@js($builder))" @submit="dirty = false" @input.debounce.500ms="refresh()" class="space-y-4">
    @csrf
    @unless ($isNew) @method('PUT') @endunless
    <input type="hidden" name="blocks_json" :value="json()">
    <input type="hidden" name="template" value="{{ $page->template }}">

    {{-- ============ TOOLBAR ============ --}}
    <div class="sticky top-0 z-30 -mx-4 flex flex-wrap items-center gap-2 border-b border-line bg-sand/95 px-4 py-2 backdrop-blur sm:-mx-8 sm:px-8">
        @if ($family)
            <div class="flex items-center gap-1">
                <button type="button" class="rounded border border-line bg-white px-3 py-1.5 text-sm disabled:opacity-40" @click="undo()" :disabled="past.length < 2" title="Undo (Ctrl+Z)">&#8630; Undo</button>
                <button type="button" class="rounded border border-line bg-white px-3 py-1.5 text-sm disabled:opacity-40" @click="redo()" :disabled="! future.length" title="Redo (Ctrl+Shift+Z)">Redo &#8631;</button>
            </div>
        @endif
        <label class="ml-2 flex cursor-pointer items-center gap-2 text-sm"><input type="checkbox" x-model="preview" class="size-4 accent-brand"> Live preview</label>
        <div x-show="preview" class="flex overflow-hidden rounded-full border border-line bg-white text-sm" role="group" aria-label="Preview size">
            <template x-for="[k, l] in [['desktop', 'Desktop'], ['tablet', 'Tablet'], ['mobile', 'Mobile']]" :key="k">
                <button type="button" class="px-3 py-1.5" :class="device === k ? 'bg-brand text-white' : ''" @click="device = k" x-text="l"></button>
            </template>
        </div>
        <span x-show="preview && loading" class="text-xs text-muted">Updating preview…</span>
        <span x-show="dirty" class="ml-auto text-sm text-amber-800">Unsaved changes</span>
        <x-admin.button type="submit" variant="secondary" class="!px-5 !py-2" ::class="dirty ? '' : 'ml-auto'">{{ $isNew ? 'Create page' : 'Save' }}</x-admin.button>
    </div>

    <div :class="preview ? 'grid gap-5 xl:grid-cols-[minmax(380px,480px)_minmax(0,1fr)]' : ''">
    <div :class="preview ? 'min-w-0 space-y-6' : 'grid gap-6 xl:grid-cols-[minmax(0,1fr)_340px]'">
    <div class="min-w-0 space-y-6">

        {{-- ============ SECTIONS ============ --}}
        @if ($family)
        <section class="{{ $card }}">
            <div class="mb-3 flex flex-wrap items-end justify-between gap-2">
                <h2 class="text-2xl">{{ $family === 'home' ? 'Home page sections' : 'Sections' }}</h2>
                <span class="text-xs text-muted" x-text="blocks.length + ' sections'"></span>
            </div>
            <p class="mb-4 text-sm text-muted">@if ($family === 'home')The home page keeps its sections in a fixed order; edit their text, photos and lists.@else Click a section to edit it. Add, duplicate, reorder or hide sections; new sections start from a real example you then edit.@endif In headings, <code>[[word]]</code> highlights a word and <code>|</code> starts a new line.</p>

            <ol class="space-y-3">
                <template x-for="(b, bi) in blocks" :key="b.uid">
                    <li :id="'blk-' + b.uid" class="rounded-xl border bg-white" :class="[selected === bi ? 'border-brand ring-2 ring-brand/30' : 'border-line', b.hidden ? 'opacity-60' : '']">
                        <div class="flex flex-wrap items-center gap-2 px-3 py-2.5">
                            <span class="grid size-7 shrink-0 place-items-center rounded-full bg-brand text-xs font-semibold text-white" x-text="bi + 1"></span>
                            <button type="button" class="min-w-0 flex-1 text-left" @click="toggle(b)" :aria-expanded="!! open[b.uid]">
                                <span class="block text-xs font-semibold uppercase tracking-wide text-accent-text" x-text="types[b.type].label"></span>
                                <span class="block truncate text-sm" x-text="summary(b)"></span>
                            </button>
                            <span x-show="b.hidden" class="rounded-full bg-sand px-2 py-0.5 text-xs">hidden</span>
                            @if ($family !== 'home')
                                <div class="flex flex-wrap gap-1">
                                    <button type="button" class="{{ $sm }}" @click="move(bi, -1)" :disabled="bi === 0" aria-label="Move up">&uarr;</button>
                                    <button type="button" class="{{ $sm }}" @click="move(bi, 1)" :disabled="bi === blocks.length - 1" aria-label="Move down">&darr;</button>
                                    <button type="button" class="{{ $sm }}" @click="b.hidden = ! b.hidden" x-text="b.hidden ? 'Show' : 'Hide'"></button>
                                    <button type="button" class="{{ $sm }}" @click="duplicate(bi)">Duplicate</button>
                                    <button type="button" class="{{ $sm }}" @click="addBelow(bi)">+ Below</button>
                                    <button type="button" class="{{ $sm }} border-red-300 text-red-800" @click="remove(bi)">Delete</button>
                                </div>
                            @endif
                        </div>
                        <div x-show="open[b.uid]" x-collapse class="space-y-4 border-t border-line p-4">
                            @foreach ($types as $type => $t)
                                <template x-if="b.type === @js($type)">
                                    <div class="space-y-4">
                                        @foreach ($t['fields'] as $f)
                                            @include('admin.pages._field', ['f' => $f, 'obj' => 'b.data', 'd' => 1])
                                        @endforeach
                                    </div>
                                </template>
                            @endforeach
                        </div>
                    </li>
                </template>
            </ol>

            @if ($family !== 'home')
                <div id="add-panel" class="mt-4">
                    <button type="button" class="rounded-full border-2 border-brand px-4 py-1.5 text-sm font-semibold text-brand" @click="adding = ! adding; insertAt = adding ? insertAt : null" x-text="adding ? 'Close' : '+ Add a section'"></button>
                    <span x-show="adding && insertAt !== null" class="ml-2 text-xs text-muted" x-text="'Adds below section ' + insertAt"></span>
                    <div x-show="adding" x-collapse class="mt-3 rounded-xl border border-line bg-sand/30 p-3">
                        <input type="search" x-model="addQ" placeholder="Search section types" class="{{ $in }} mb-3 text-sm">
                        <div class="grid gap-2 sm:grid-cols-2">
                            <template x-for="[k, t] in addable" :key="k">
                                <button type="button" class="rounded-lg border border-line bg-white px-3 py-2 text-left text-sm hover:border-brand" @click="add(k)"><b class="block" x-text="t.label"></b><span class="text-xs text-muted" x-text="k"></span></button>
                            </template>
                        </div>
                    </div>
                </div>
            @endif
        </section>
        @else
        <section class="{{ $card }}">
            <h2 class="mb-3 text-2xl">Page text</h2>
            <label for="body" class="sr-only">Body HTML</label>
            <textarea id="body" name="body" rows="24" class="{{ $in }} font-mono text-xs">{{ old('body', $page->body) }}</textarea>
            <p class="mt-1 text-xs text-muted">HTML: headings (h2–h6), paragraphs, lists, links, bold/italic, images, tables. Scripts are removed.</p>
        </section>
        @endif
    </div>

    {{-- ============ SIDE: page details, SEO, history ============ --}}
    <div class="min-w-0 space-y-6" :class="preview ? '' : 'xl:sticky xl:top-16 xl:self-start'">
        <section class="{{ $card }} space-y-4">
            <h2 class="text-2xl">Page</h2>
            <div><label class="mb-1 block text-sm font-medium" for="title">{{ $page->slug === 'home' ? 'Page name (admin only)' : 'Page title' }}</label><input id="title" name="title" value="{{ old('title', $page->title) }}" required maxlength="190" class="{{ $in }}"></div>
            @if ($custom)
                <div><label class="mb-1 block text-sm font-medium" for="slug">Web address</label>
                    <div class="flex items-center overflow-hidden rounded-lg border border-line bg-white"><span class="bg-sand/60 px-3 py-2.5 text-sm text-muted">/</span><input id="slug" name="slug" value="{{ old('slug', $page->slug) }}" maxlength="80" pattern="[a-z0-9]+(-[a-z0-9]+)*" class="min-w-0 flex-1 px-3 py-2.5 font-mono text-sm" placeholder="from the title"><span class="bg-sand/60 px-3 py-2.5 text-sm text-muted">/</span></div>
                    <p class="mt-1 text-xs text-muted">Leave empty to make it from the title. Changing it later breaks links to the old address.</p></div>
            @else
                <p class="text-sm text-muted">Address: <a class="text-brand underline" href="{{ $viewUrl }}" target="_blank" rel="noopener">{{ $page->slug === 'home' ? '/' : '/'.$page->slug.'/' }}</a> (built-in page)</p>
            @endif
            <fieldset>
                <legend class="mb-1 block text-sm font-medium">Page layout</legend>
                <div class="space-y-2">
                    @foreach (\App\Models\Page::LAYOUTS as $lk => [$ll, $ld])
                        <label class="flex cursor-pointer items-start gap-3 rounded-lg border border-line p-3 has-[:checked]:border-brand has-[:checked]:bg-brand-soft">
                            <input type="radio" name="layout" value="{{ $lk }}" class="mt-1 size-4 accent-brand" @checked(old('layout', $page->layout ?: 'default') === $lk)>
                            <span><b class="block text-sm">{{ $ll }}</b><span class="block text-xs text-muted">{{ $ld }}</span></span>
                        </label>
                    @endforeach
                </div>
            </fieldset>
            @if ($page->slug !== 'home')
                <label class="flex items-center gap-2 text-sm"><input type="checkbox" name="is_published" value="1" class="size-4 accent-brand" @checked(old('is_published', $page->is_published))> Published (visible on the site)</label>
            @endif
        </section>

        <section class="{{ $card }} space-y-4">
            <h2 class="text-2xl">Search &amp; sharing</h2>
            <div><label class="mb-1 block text-sm font-medium" for="seo_title">SEO title</label><input id="seo_title" name="seo_title" value="{{ old('seo_title', $page->seo_title) }}" maxlength="190" class="{{ $in }}"><p class="mt-1 text-xs text-muted">Google results and browser tabs. About 55 characters.</p></div>
            <div><label class="mb-1 block text-sm font-medium" for="meta_description">Meta description</label><textarea id="meta_description" name="meta_description" maxlength="300" rows="3" class="{{ $in }}">{{ old('meta_description', $page->meta_description) }}</textarea><p class="mt-1 text-xs text-muted">About 150 characters.</p></div>
            <div x-data="{ og: @js(old('og_image', $page->og_image) ?? '') }"><label class="mb-1 block text-sm font-medium" for="og_image">Social sharing photo</label>
                <div class="flex items-center gap-3">
                    <button type="button" class="grid h-14 w-24 shrink-0 place-items-center overflow-hidden rounded border border-line bg-sand/50 text-xs text-muted" @click="openPicker($data, 'og')"><img x-show="og" :src="src(og)" alt="" class="h-full w-full object-cover"><span x-show="! og">None</span></button>
                    <input id="og_image" name="og_image" x-model="og" class="{{ $in }} font-mono text-xs" placeholder="images/...webp">
                </div></div>
            <label class="flex items-center gap-2 text-sm"><input type="checkbox" name="noindex" value="1" class="size-4 accent-brand" @checked(old('noindex', $page->noindex))> Hide from search engines (noindex)</label>
        </section>

        @if ($page->exists)
        <section class="{{ $card }}">
            <h2 class="text-xl">History</h2>
            <p class="mb-3 text-xs text-muted">Every save keeps the previous version (last {{ \App\Models\PageRevision::KEEP }}). Restoring keeps the current version too, so it can be undone.</p>
            <ul class="divide-y divide-line text-sm">
                @forelse ($revisions as $rev)
                    <li class="flex items-center justify-between gap-2 py-2">
                        <span><span title="{{ $rev->created_at->timezone(config('app.timezone'))->format('j M Y H:i') }}">{{ $rev->created_at->diffForHumans() }}</span><span class="block text-xs text-muted">{{ $rev->author?->name ?? 'Unknown' }}@if ($rev->note) · {{ $rev->note }}@endif</span></span>
                        <button type="submit" form="restore-{{ $rev->id }}" class="rounded border border-line px-2 py-1 text-xs">Restore</button>
                    </li>
                @empty
                    <li class="py-2 text-muted">No earlier versions yet.</li>
                @endforelse
            </ul>
        </section>
        @endif
    </div>
    </div>

    {{-- ============ LIVE PREVIEW ============ --}}
    <div x-show="preview" x-cloak class="min-w-0 xl:sticky xl:top-14 xl:self-start">
        <div class="overflow-hidden rounded-xl border border-line bg-white">
            <p class="flex items-center justify-between border-b border-line px-4 py-2 text-xs text-muted"><span>Live preview (not saved). Click a section to edit it.</span><span x-text="devices[device] + 'px'"></span></p>
            <div x-ref="stage" class="relative h-[calc(100vh-9.5rem)] overflow-hidden bg-[repeating-linear-gradient(45deg,#f4f1ec_0_10px,#efebe4_10px_20px)]">
                <iframe x-ref="frame" title="Live preview" class="origin-top-left border-0 bg-white" :class="device !== 'desktop' ? 'shadow-lg' : ''"
                        :style="`width:${devices[device]}px;height:${frameH}px;transform:scale(${scale});margin-left:${device === 'desktop' ? 0 : Math.max(0, (($refs.stage?.clientWidth || 0) - devices[device] * scale) / 2)}px`"></iframe>
            </div>
        </div>
    </div>
    </div>

    {{-- ============ PHOTO PICKER ============ --}}
    <div x-show="picker.open" x-cloak class="fixed inset-0 z-50 flex items-center justify-center bg-brand-dark/60 p-4" @keydown.escape.window="picker.open = false" @click.self="picker.open = false">
        <div class="flex max-h-[90vh] w-full max-w-4xl flex-col overflow-hidden rounded-xl bg-white shadow-xl" role="dialog" aria-modal="true" aria-label="Choose a photo" x-trap.noscroll="picker.open">
            <div class="flex flex-wrap items-center gap-2 border-b border-line p-4">
                <h2 class="mr-auto text-2xl">Choose a photo</h2>
                <button type="button" class="rounded-full px-3 py-1 text-sm" :class="picker.tab === 'library' ? 'bg-brand text-white' : 'border border-line'" @click="picker.tab = 'library'" x-text="'Media library (' + library.length + ')'"></button>
                <button type="button" class="rounded-full px-3 py-1 text-sm" :class="picker.tab === 'site' ? 'bg-brand text-white' : 'border border-line'" @click="picker.tab = 'site'" x-text="'Site photos (' + site.length + ')'"></button>
                <button type="button" class="rounded-full px-3 py-1 text-sm" :class="picker.tab === 'upload' ? 'bg-brand text-white' : 'border border-line'" @click="picker.tab = 'upload'">Upload new</button>
                <button type="button" class="ml-2 text-2xl leading-none" @click="picker.open = false" aria-label="Close">&times;</button>
            </div>
            <div class="overflow-y-auto p-4">
                <template x-if="picker.tab !== 'upload'">
                    <div>
                        <input type="search" x-model="picker.q" placeholder="Search photos" class="{{ $in }} mb-4">
                        <div class="grid grid-cols-2 gap-3 sm:grid-cols-4">
                            <template x-for="m in filtered(picker.tab === 'library' ? library : site)" :key="m.ref">
                                <button type="button" class="group overflow-hidden rounded-lg border-2 border-transparent text-left hover:border-cta" @click="choose(m)">
                                    <img :src="m.thumb" alt="" loading="lazy" class="aspect-[4/3] w-full bg-sand object-cover">
                                    <span class="block truncate px-1 py-1 text-xs" x-text="m.label"></span>
                                </button>
                            </template>
                        </div>
                        <button type="button" class="mt-4 rounded border border-line px-3 py-1.5 text-sm" x-show="(picker.tab === 'library' ? library : site).length > picker.limit && ! picker.q" @click="picker.limit += 120">Show more</button>
                        <p x-show="picker.tab === 'library' && ! library.length" class="py-8 text-center text-sm text-muted">No uploads yet. Use "Upload new" or pick from the site photos.</p>
                    </div>
                </template>
                <template x-if="picker.tab === 'upload'">
                    <div class="max-w-md space-y-4">
                        <div><label class="mb-1 block text-sm font-medium" for="pk-file">Photo (JPG, PNG or WebP, up to 10 MB)</label><input id="pk-file" type="file" accept="image/jpeg,image/png,image/webp" @change="picker.file = $event.target.files[0]" class="text-sm"></div>
                        <div><label class="mb-1 block text-sm font-medium" for="pk-alt">Describe the photo (alt text)</label><input id="pk-alt" type="text" x-model="picker.alt" maxlength="190" placeholder="e.g. Cliffs of Moher at sunset" class="{{ $in }}"></div>
                        <p x-show="picker.error" class="text-sm text-red-800" x-text="picker.error"></p>
                        <button type="button" class="rounded-full bg-brand px-6 py-2.5 text-sm font-semibold text-white disabled:opacity-50" @click="upload()" :disabled="picker.busy" x-text="picker.busy ? 'Uploading…' : 'Upload and use'"></button>
                        <p class="text-xs text-muted">Converted to WebP and resized automatically. It is also added to Admin &gt; Media.</p>
                    </div>
                </template>
            </div>
        </div>
    </div>
</form>

@foreach ($revisions as $rev)
    <form id="restore-{{ $rev->id }}" method="POST" action="{{ route('admin.pages.restore', [$page, $rev]) }}" data-confirm="Restore this version? Your current version is kept in the history.">@csrf</form>
@endforeach
@endsection
