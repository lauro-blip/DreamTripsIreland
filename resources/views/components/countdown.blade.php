{{--
    Promotional countdown. Counts down to `deadline` (ISO date/time). Without a real deadline it
    shows the end of the current day — set a true offer end date in /admin (CONFIRM: see CONTENT_TO_CONFIRM.md).
--}}
@props(['deadline' => null])
@php $end = $deadline ? \Illuminate\Support\Carbon::parse($deadline) : now()->endOfDay(); @endphp
<div {{ $attributes->merge(['class' => 'countdown']) }} x-data="{ end: {{ $end->getTimestamp() * 1000 }}, d: '00', h: '00', m: '00', s: '00',
        tick() { let t = Math.max(0, this.end - Date.now()) / 1000; const p = (n) => String(Math.floor(n)).padStart(2, '0');
                 this.d = p(t / 86400); this.h = p(t % 86400 / 3600); this.m = p(t % 3600 / 60); this.s = p(t % 60); } }"
     x-init="tick(); setInterval(() => tick(), 1000)" role="timer" aria-label="Offer ends {{ $end->toDayDateTimeString() }}">
    <span class="countdown__cell"><strong x-text="d">00</strong>Days</span><span class="countdown__sep">:</span>
    <span class="countdown__cell"><strong x-text="h">00</strong>Hours</span><span class="countdown__sep">:</span>
    <span class="countdown__cell"><strong x-text="m">00</strong>Min</span><span class="countdown__sep">:</span>
    <span class="countdown__cell"><strong x-text="s">00</strong>Sec</span>
</div>
