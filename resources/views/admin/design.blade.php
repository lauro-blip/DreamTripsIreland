@extends('admin.layout')
@section('title', 'Design')
@section('actions')<x-admin.button :href="u('/')" variant="outline" target="_blank" rel="noopener">View site &nearr;</x-admin.button>@endsection

@php
    $fontsH = collect(\App\Support\Design::FONTS_HEADING)->map(fn ($f) => $f[1]);
    $fontsB = collect(\App\Support\Design::FONTS_BODY)->map(fn ($f) => $f[1]);
    $card = 'rounded-xl border border-line bg-white p-5 sm:p-6';
    $in = 'w-full rounded-lg border border-line bg-white px-3 py-2';
@endphp

@section('content')
<form method="POST" action="{{ route('admin.design.update') }}" id="design-form"
      x-data="{
        d: @js($design), presets: @js($presets), defaults: @js($defaults), fh: @js($fontsH), fb: @js($fontsB), dirty: false,
        apply(p) { Object.keys(this.presets[p]).filter(k => k !== 'label').forEach(k => this.d[k] = this.presets[p][k]); this.dirty = true; },
        lum(h) { const c = [1, 3, 5].map(i => parseInt(h.slice(i, i + 2), 16) / 255).map(v => v <= 0.03928 ? v / 12.92 : ((v + 0.055) / 1.055) ** 2.4); return 0.2126 * c[0] + 0.7152 * c[1] + 0.0722 * c[2]; },
        ratio(a, b) { if (! /^#[0-9a-f]{6}$/i.test(a) || ! /^#[0-9a-f]{6}$/i.test(b)) return 0; const [x, y] = [this.lum(a), this.lum(b)]; return Math.round((Math.max(x, y) + 0.05) / (Math.min(x, y) + 0.05) * 100) / 100; },
        get checks() { return [
            ['Headings on cream sections', this.ratio(this.d.ink, this.d.cream), 4.5],
            ['Dark text on accent buttons', this.ratio('#1a1a1a', this.d.orange), 4.5],
            ['White text on dark sections', this.ratio('#ffffff', this.d.green_900), 4.5],
            ['White text on the header', this.ratio('#ffffff', this.d.green_950), 4.5],
            ['White text on the navy top bar', this.ratio('#ffffff', this.d.navy), 4.5],
        ]; },
        get radius() { return { square: '0', soft: '6px', pill: '999px' }[this.d.buttons]; },
      }"
      @input="dirty = true" @change="dirty = true" @submit="dirty = false"
      class="grid gap-6 xl:grid-cols-[minmax(0,1fr)_minmax(0,460px)]">
    @csrf @method('PUT')

    <div class="min-w-0 space-y-6">
        <section class="{{ $card }}">
            <h2 class="text-2xl">Colour palettes</h2>
            <p class="mb-4 text-sm text-muted">Start from a ready-made palette (each keeps text and buttons readable), then fine-tune below.</p>
            <div class="grid gap-3 sm:grid-cols-2">
                <template x-for="[key, p] in Object.entries(presets)" :key="key">
                    <button type="button" class="flex items-center gap-3 rounded-lg border border-line p-3 text-left hover:border-brand" @click="apply(key)">
                        <span class="flex shrink-0 overflow-hidden rounded-md border border-line">
                            <template x-for="c in [p.green_950, p.green_900, p.orange, p.cream, p.beige]"><span class="block h-9 w-5" :style="'background:' + c"></span></template>
                        </span>
                        <span class="text-sm font-semibold text-brand" x-text="p.label"></span>
                    </button>
                </template>
            </div>
        </section>

        <section class="{{ $card }}">
            <h2 class="mb-1 text-2xl">Colours</h2>
            <p class="mb-4 text-xs text-muted">These drive the site's shared colour tokens. A few one-off details copied from the original site keep their exact colour.</p>
            <div class="grid gap-4 sm:grid-cols-2">
                @foreach (\App\Support\Design::COLORS as $key => [$label, $help])
                    <div>
                        <label class="mb-1 block text-sm font-medium" for="c-{{ $key }}">{{ $label }}</label>
                        <div class="flex items-center gap-2">
                            <input type="color" x-model="d.{{ $key }}" class="h-11 w-14 shrink-0 cursor-pointer rounded border border-line bg-white p-1" aria-label="{{ $label }} picker">
                            <input id="c-{{ $key }}" name="{{ $key }}" x-model="d.{{ $key }}" pattern="#[0-9a-fA-F]{6}" maxlength="7" class="{{ $in }} font-mono uppercase" required>
                            <button type="button" class="shrink-0 text-xs text-muted underline" x-show="d.{{ $key }} !== defaults.{{ $key }}" @click="d.{{ $key }} = defaults.{{ $key }}; dirty = true" title="Back to the brand colour">reset</button>
                        </div>
                        @if ($help)<p class="mt-1 text-xs text-muted">{{ $help }}</p>@endif
                    </div>
                @endforeach
            </div>
        </section>

        <section class="{{ $card }}">
            <h2 class="mb-4 text-2xl">Fonts, headings and buttons</h2>
            <div class="grid gap-5 sm:grid-cols-2">
                <div><label class="mb-1 block text-sm font-medium" for="fh">Display heading font</label>
                    <select id="fh" name="font_heading" x-model="d.font_heading" class="{{ $in }}">@foreach (\App\Support\Design::FONTS_HEADING as $k => [$l])<option value="{{ $k }}">{{ $l }}</option>@endforeach</select></div>
                <div><label class="mb-1 block text-sm font-medium" for="fb">Body font</label>
                    <select id="fb" name="font_body" x-model="d.font_body" class="{{ $in }}">@foreach (\App\Support\Design::FONTS_BODY as $k => [$l])<option value="{{ $k }}">{{ $l }}</option>@endforeach</select></div>
                <div><label class="mb-1 block text-sm font-medium" for="hc">Section headings</label>
                    <select id="hc" name="heading_case" x-model="d.heading_case" class="{{ $in }}">@foreach (\App\Support\Design::HEADING_CASE as $k => $l)<option value="{{ $k }}">{{ $l }}</option>@endforeach</select></div>
                <fieldset class="sm:col-span-2"><legend class="mb-2 text-sm font-medium">Button shape</legend>
                    <div class="flex flex-wrap gap-3">
                        @foreach (\App\Support\Design::BUTTONS as $k => $l)
                            <label class="flex cursor-pointer items-center gap-3 rounded-lg border border-line px-4 py-3 has-[:checked]:border-brand has-[:checked]:bg-brand-soft">
                                <input type="radio" name="buttons" value="{{ $k }}" x-model="d.buttons" class="accent-brand">
                                <span class="inline-block px-4 py-1.5 text-xs font-bold uppercase tracking-wider" :style="'background:' + d.orange + ';color:#1a1a1a;border-radius:' + {square: '0', soft: '6px', pill: '999px'}['{{ $k }}']">Button</span>
                                <span class="text-sm">{{ $l }}</span>
                            </label>
                        @endforeach
                    </div>
                </fieldset>
            </div>
            <p class="mt-4 text-xs text-muted">Only fonts already on the site (or built into visitors' devices) are offered, so pages stay fast.</p>
        </section>
    </div>

    <aside class="space-y-6 xl:sticky xl:top-6 xl:self-start">
        <section class="overflow-hidden rounded-xl border border-line bg-white">
            <p class="border-b border-line px-5 py-3 text-sm font-semibold">Live preview</p>
            <div :style="`background:${d.cream};font-family:${fb[d.font_body]}`">
                <div class="px-5 py-2 text-[11px]" :style="`background:${d.navy};color:#fff`">+1 866-217-6803 · info@dreamtripsireland.com</div>
                <div class="flex items-center justify-between px-5 py-3" :style="`background:${d.green_950};color:#fff`">
                    <span class="font-semibold">Dream Trips Ireland</span>
                    <span class="px-3 py-1.5 text-[10px] font-bold uppercase tracking-widest" :style="`background:${d.orange};color:#1a1a1a;border-radius:${radius}`">Enquire</span>
                </div>
                <div class="space-y-3 px-5 py-6">
                    <p class="text-[11px] font-bold uppercase tracking-[.2em]" :style="`color:${d.orange}`">Every detail expertly handled</p>
                    <h3 class="text-[28px] leading-tight" :style="`font-family:${fh[d.font_heading]};color:${d.ink};text-transform:${d.heading_case === 'upper' ? 'uppercase' : 'none'};font-weight:700`">Discover the best <span :style="`color:${d.orange}`">vacation</span></h3>
                    <p class="text-[15px] leading-relaxed" style="color:#555">Self-drive, chauffeur and coach tours of Ireland, planned around your dates.</p>
                    <span class="inline-flex px-5 py-3 text-xs font-bold uppercase tracking-wider" :style="`background:${d.orange};color:#1a1a1a;border-radius:${radius}`">Get a quote</span>
                </div>
                <div class="px-5 py-5" :style="`background:${d.beige}`">
                    <div class="p-4 text-white" :style="`background:${d.green_900}`">
                        <p class="text-lg" :style="`font-family:${fh[d.font_heading]}`">Wild Atlantic Way</p>
                        <p class="mt-1 text-sm opacity-90">From <b :style="`color:${d.orange}`">$1299</b></p>
                    </div>
                </div>
                <div class="px-5 py-4 text-sm" :style="`background:${d.mint};color:${d.green_700}`">Mint sections and green details.</div>
            </div>
        </section>

        <section class="{{ $card }} space-y-3">
            <h2 class="text-xl">Readability</h2>
            <ul class="space-y-1.5 text-sm">
                <template x-for="[label, r, min] in checks" :key="label">
                    <li class="flex items-center justify-between gap-3">
                        <span x-text="label"></span>
                        <span class="shrink-0 rounded-full px-2 py-0.5 text-xs font-semibold" :class="r >= min ? 'bg-green-100 text-green-900' : 'bg-red-100 text-red-900'" x-text="(r >= min ? 'OK ' : 'Too low ') + r + ':1'"></span>
                    </li>
                </template>
            </ul>
            <p class="text-xs text-muted">Text needs at least 4.5:1 to be comfortable to read (WCAG AA). Low contrast also hurts Lighthouse scores.</p>
        </section>

        <section class="{{ $card }} space-y-3">
            <p x-show="dirty" class="text-sm text-amber-800">You have unsaved changes.</p>
            <x-admin.button type="submit" variant="secondary" class="w-full">Save design</x-admin.button>
            <button type="submit" formaction="{{ route('admin.design.preview') }}" formmethod="POST" formtarget="_blank" class="w-full rounded-full border-2 border-brand px-6 py-2.5 text-sm font-semibold text-brand hover:bg-brand-soft">Preview on the site &nearr;</button>
            <p class="text-xs text-muted">The preview opens the home page in a new tab with these settings, visible only to you, until you save.</p>
            <button type="submit" form="design-reset" class="w-full rounded border border-red-300 px-3 py-2 text-sm text-red-800">Reset to the Dream Trips Ireland brand</button>
        </section>
    </aside>
</form>
<form id="design-reset" method="POST" action="{{ route('admin.design.reset') }}" data-confirm="Reset all colours, fonts and buttons to the brand design?">@csrf</form>
@endsection
