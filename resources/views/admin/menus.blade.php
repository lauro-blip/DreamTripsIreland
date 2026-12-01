@extends('admin.layout')
@section('title', 'Menus')
@section('heading', 'Menus & footer')
@section('actions')<x-admin.button :href="u('/')" variant="outline" target="_blank" rel="noopener">View site &nearr;</x-admin.button>@endsection

@php
    $card = 'rounded-xl border border-line bg-white p-5 sm:p-6';
    $in = 'w-full rounded-lg border border-line bg-white px-3 py-2';
    $sm = 'rounded border border-line bg-white px-2 py-1 text-sm disabled:opacity-30';
@endphp

@section('content')
<form method="POST" action="{{ route('admin.menus.update') }}" @submit="dirty = false"
      x-data="menuEditor(@js(['nav' => $nav, 'choices' => $choices, 'panels' => $panels, 'base' => asset('')]))"
      class="grid gap-6 xl:grid-cols-[minmax(0,1fr)_320px]">
    @csrf @method('PUT')
    <input type="hidden" name="nav_json" :value="json(n)">

    <datalist id="img-choices">@foreach ($images as $im)<option value="{{ $im['path'] }}">{{ $im['label'] }}</option>@endforeach</datalist>

    <div class="min-w-0 space-y-6">
        {{-- ============ HEADER ============ --}}
        <section class="{{ $card }}">
            <h2 class="text-2xl">Header menu</h2>
            <p class="mb-4 text-sm text-muted">Rename, reorder or hide the menu items, and choose which open a dropdown panel. The mobile menu uses the same items (untick "mobile" to leave one out there).</p>
            <ol class="space-y-2">
                <template x-for="(it, i) in n.main" :key="i">
                    <li class="flex flex-wrap items-start gap-2 rounded-lg border p-3" :class="it.hidden ? 'border-dashed border-secondary bg-sand/30 opacity-70' : 'border-line bg-white'">
                        <span class="mt-2 grid size-7 shrink-0 place-items-center rounded-full bg-brand text-xs font-semibold text-white" x-text="i + 1"></span>
                        <div class="min-w-48 flex-1 space-y-2">
                            <div class="flex flex-wrap gap-2">
                                <input type="text" x-model="it.label" maxlength="40" class="{{ $in }} min-w-40 flex-1" :aria-label="'Menu label ' + (i + 1)" placeholder="Label">
                                <select x-model="it.mega" class="{{ $in }} w-auto text-sm" aria-label="Dropdown panel">
                                    <option value="">No dropdown</option>
                                    <template x-for="(pl, pk) in panels" :key="pk"><option :value="pk" x-text="'Dropdown: ' + pl" :selected="it.mega === pk"></option></template>
                                </select>
                            </div>
                            <div class="flex flex-wrap gap-2">
                                <select class="{{ $in }} max-w-56 text-sm" @change="pick(it, $event.target.value); $event.target.value = ''"><option value="">Pick a page…</option><template x-for="c in choices" :key="c.url"><option :value="c.url" x-text="c.label"></option></template></select>
                                <input type="text" x-model="it.url" maxlength="300" :placeholder="it.mega ? 'Link (optional with a dropdown)' : '/page/ or https://…'" class="{{ $in }} min-w-48 flex-1 text-sm" aria-label="Link address">
                            </div>
                            <div class="flex flex-wrap items-center gap-4 text-sm">
                                <label class="inline-flex items-center gap-1.5"><input type="checkbox" x-model="it.mobile" class="accent-brand"> Show in the mobile menu</label>
                                <label x-show="it.mega && it.url" class="inline-flex flex-1 items-center gap-1.5">Mobile "all" link: <input type="text" x-model="it.all_label" maxlength="40" class="{{ $in }} max-w-48 py-1 text-sm" placeholder="e.g. All Coach Tours"></label>
                            </div>
                        </div>
                        <div class="flex flex-wrap gap-1">
                            <button type="button" class="{{ $sm }}" @click="move(n.main, i, -1)" :disabled="i === 0" aria-label="Move up">&uarr;</button>
                            <button type="button" class="{{ $sm }}" @click="move(n.main, i, 1)" :disabled="i === n.main.length - 1" aria-label="Move down">&darr;</button>
                            <button type="button" class="{{ $sm }}" @click="it.hidden = ! it.hidden" x-text="it.hidden ? 'Show' : 'Hide'"></button>
                            <button type="button" class="{{ $sm }} border-red-300 text-red-800" @click="remove(n.main, i)" :disabled="n.main.length <= 1">Remove</button>
                        </div>
                    </li>
                </template>
            </ol>
            <button type="button" class="mt-3 rounded-full border-2 border-brand px-4 py-1.5 text-sm font-semibold text-brand disabled:opacity-40" @click="addItem()" :disabled="n.main.length >= 12">+ Add a menu item</button>
            <p class="mt-2 text-xs text-muted">Tip: 7 items fit on one line on laptop screens.</p>

            <div class="mt-6 grid gap-4 border-t border-line pt-5 sm:grid-cols-3">
                <div><label class="mb-1 block text-sm font-medium" for="hb">Top bar button</label><input id="hb" type="text" x-model="n.header_button" maxlength="30" class="{{ $in }}"><p class="mt-1 text-xs text-muted">Opens the "Save $1000" enquiry form.</p></div>
                <div><label class="mb-1 block text-sm font-medium" for="stt">Sticky bar title</label><input id="stt" type="text" x-model="n.sticky_title" maxlength="80" class="{{ $in }}"></div>
                <div><label class="mb-1 block text-sm font-medium" for="stb">Sticky bar button</label><input id="stb" type="text" x-model="n.sticky_button" maxlength="30" class="{{ $in }}"></div>
            </div>
        </section>

        {{-- ============ DROPDOWN PANELS ============ --}}
        <section class="{{ $card }}" id="mega-menus">
            <h2 class="text-2xl">Dropdown panels</h2>
            <p class="mb-4 text-sm text-muted">The photo cards in each desktop dropdown. The mobile menu lists the same cards as links.</p>
            <div class="mb-5 flex flex-wrap gap-1 rounded-lg bg-sand/40 p-1" role="tablist" aria-label="Dropdown panel">
                @foreach ($panels as $pk => $pl)
                    <button type="button" role="tab" :aria-selected="tab === '{{ $pk }}'" @click="tab = '{{ $pk }}'"
                            class="rounded-md px-3 py-1.5 text-sm font-medium" :class="tab === '{{ $pk }}' ? 'bg-white text-brand shadow-sm' : 'text-muted hover:text-brand'">{{ $pl }}</button>
                @endforeach
            </div>

            <div x-show="tab === 'coach'" class="mb-5 rounded-lg border border-line bg-sand/20 p-4">
                <p class="mb-3 text-sm font-medium">Large feature card (left side)</p>
                <div class="grid gap-3 sm:grid-cols-2">
                    <input type="text" x-model="n.mega.coach.feature.title" maxlength="60" class="{{ $in }}" placeholder="Title" aria-label="Feature title">
                    <input type="text" x-model="n.mega.coach.feature.button" maxlength="40" class="{{ $in }}" placeholder="Button text" aria-label="Feature button">
                    <input type="text" x-model="n.mega.coach.feature.url" maxlength="300" class="{{ $in }}" placeholder="/coach-tours/" aria-label="Feature link">
                    <input type="text" x-model="n.mega.coach.feature.image" list="img-choices" class="{{ $in }}" placeholder="images/…webp" aria-label="Feature image">
                    <textarea x-model="n.mega.coach.feature.text" maxlength="400" rows="2" class="{{ $in }} sm:col-span-2" placeholder="Text" aria-label="Feature text"></textarea>
                </div>
            </div>

            @foreach ($panels as $pk => $pl)
                <div x-show="tab === '{{ $pk }}'" @if (! $loop->first) x-cloak @endif>
                    <ol class="space-y-3">
                        <template x-for="(c, i) in n.mega.{{ $pk }}.items" :key="i">
                            <li class="flex flex-wrap gap-3 rounded-lg border border-line p-3">
                                <img :src="img(c.image)" alt="" class="h-16 w-24 rounded bg-sand object-cover" x-show="c.image">
                                <div class="grid min-w-60 flex-1 gap-2 sm:grid-cols-2">
                                    <input type="text" x-model="c.title" maxlength="60" class="{{ $in }}" placeholder="Title" aria-label="Card title">
                                    <div class="flex gap-2">
                                        <select class="{{ $in }} w-28 text-sm" @change="pick(c, $event.target.value, 'title'); $event.target.value = ''" aria-label="Pick a page"><option value="">Pick…</option><template x-for="ch in choices" :key="ch.url"><option :value="ch.url" x-text="ch.label"></option></template></select>
                                        <input type="text" x-model="c.url" maxlength="300" class="{{ $in }} text-sm" placeholder="/page/" aria-label="Card link">
                                    </div>
                                    <input type="text" x-model="c.image" list="img-choices" class="{{ $in }} text-sm sm:col-span-2" placeholder="Image path (images/…webp), from Admin &gt; Media" aria-label="Card image">
                                    <textarea x-model="c.text" maxlength="400" rows="2" class="{{ $in }} text-sm sm:col-span-2" placeholder="Short text" aria-label="Card text"></textarea>
                                </div>
                                <div class="flex flex-col gap-1">
                                    <button type="button" class="{{ $sm }}" @click="move(n.mega.{{ $pk }}.items, i, -1)" :disabled="i === 0" aria-label="Move up">&uarr;</button>
                                    <button type="button" class="{{ $sm }}" @click="move(n.mega.{{ $pk }}.items, i, 1)" :disabled="i === n.mega.{{ $pk }}.items.length - 1" aria-label="Move down">&darr;</button>
                                    <button type="button" class="{{ $sm }} border-red-300 text-red-800" @click="remove(n.mega.{{ $pk }}.items, i)">Remove</button>
                                </div>
                            </li>
                        </template>
                    </ol>
                    <button type="button" class="mt-3 rounded-full border-2 border-brand px-4 py-1.5 text-sm font-semibold text-brand disabled:opacity-40" @click="addCard('{{ $pk }}')" :disabled="n.mega.{{ $pk }}.items.length >= 8">+ Add a card</button>
                    @if ($pk === 'about')
                        <div class="mt-5 border-t border-line pt-4">
                            <p class="mb-2 text-sm font-medium">Extra links in the mobile menu only</p>
                            <template x-for="(l, i) in n.mega.about.mobile_extra" :key="i">
                                <div class="mb-2 flex flex-wrap gap-2">
                                    <input type="text" x-model="l.title" maxlength="40" class="{{ $in }} max-w-48" placeholder="Label" aria-label="Link label">
                                    <input type="text" x-model="l.url" maxlength="300" class="{{ $in }} flex-1 text-sm" placeholder="/contact-us/" aria-label="Link address">
                                    <button type="button" class="{{ $sm }} border-red-300 text-red-800" @click="remove(n.mega.about.mobile_extra, i)">Remove</button>
                                </div>
                            </template>
                            <button type="button" class="rounded border border-line px-3 py-1.5 text-sm" @click="addLink(n.mega.about.mobile_extra, 'title')">+ Add</button>
                        </div>
                    @endif
                </div>
            @endforeach
        </section>

        {{-- ============ MOBILE + FOOTER ============ --}}
        <section class="{{ $card }}">
            <h2 class="text-2xl">Mobile menu texts</h2>
            <div class="mt-3 grid gap-4 sm:grid-cols-2">
                <div><label class="mb-1 block text-sm font-medium" for="mq">Quote button</label><input id="mq" type="text" x-model="n.mobile_quote_button" maxlength="30" class="{{ $in }}"></div>
                <div><label class="mb-1 block text-sm font-medium" for="mqq">Question button</label><input id="mqq" type="text" x-model="n.mobile_question_button" maxlength="30" class="{{ $in }}"></div>
                <div class="sm:col-span-2"><label class="mb-1 block text-sm font-medium" for="mt">Tagline</label><textarea id="mt" x-model="n.mobile_tagline" maxlength="160" rows="2" class="{{ $in }}"></textarea></div>
                <div><label class="mb-1 block text-sm font-medium" for="mct">Consultant box title</label><input id="mct" type="text" x-model="n.mobile_consultant_title" maxlength="60" class="{{ $in }}"></div>
                <div class="sm:col-span-2"><label class="mb-1 block text-sm font-medium" for="mcx">Consultant box text</label><textarea id="mcx" x-model="n.mobile_consultant_text" maxlength="600" rows="3" class="{{ $in }}"></textarea></div>
            </div>
        </section>

        <section class="{{ $card }}">
            <h2 class="text-2xl">Footer quick links</h2>
            <p class="mb-3 text-sm text-muted">The middle footer column. Contact details, footer text and copyright are in Settings / Trust &amp; tracking.</p>
            <template x-for="(l, i) in n.footer_quick_links" :key="i">
                <div class="mb-2 flex flex-wrap gap-2">
                    <input type="text" x-model="l.label" maxlength="40" class="{{ $in }} max-w-56" placeholder="Label" :aria-label="'Footer link ' + (i + 1)">
                    <select class="{{ $in }} w-32 text-sm" @change="pick(l, $event.target.value); $event.target.value = ''" aria-label="Pick a page"><option value="">Pick…</option><template x-for="c in choices" :key="c.url"><option :value="c.url" x-text="c.label"></option></template></select>
                    <input type="text" x-model="l.url" maxlength="300" class="{{ $in }} min-w-40 flex-1 text-sm" placeholder="/page/" aria-label="Link address">
                    <button type="button" class="{{ $sm }}" @click="move(n.footer_quick_links, i, -1)" :disabled="i === 0" aria-label="Move up">&uarr;</button>
                    <button type="button" class="{{ $sm }}" @click="move(n.footer_quick_links, i, 1)" :disabled="i === n.footer_quick_links.length - 1" aria-label="Move down">&darr;</button>
                    <button type="button" class="{{ $sm }} border-red-300 text-red-800" @click="remove(n.footer_quick_links, i)">Remove</button>
                </div>
            </template>
            <button type="button" class="rounded-full border-2 border-brand px-4 py-1.5 text-sm font-semibold text-brand" @click="addLink(n.footer_quick_links)">+ Add a link</button>
        </section>
    </div>

    <aside class="xl:sticky xl:top-6 xl:self-start">
        <div class="{{ $card }} space-y-3">
            <p class="text-sm" x-show="dirty"><strong class="text-amber-800">Unsaved changes.</strong></p>
            <x-admin.button type="submit" variant="secondary" class="w-full">Save menus</x-admin.button>
            <p class="text-xs text-muted">Changes show on the site immediately after saving. Labels are cleaned: links must start with /, https://, #, mailto: or tel:.</p>
        </div>
        <button form="menu-reset" class="mt-4 text-sm text-red-800 underline">Reset to the original site</button>
    </aside>
</form>
<form id="menu-reset" method="POST" action="{{ route('admin.menus.reset') }}" data-confirm="Reset all menus to the original site? Your changes are lost.">@csrf</form>
@endsection
