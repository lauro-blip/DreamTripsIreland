@extends('admin.layout')
@section('title', 'Enquiry #'.$e->id)
@section('heading', 'Enquiry #'.$e->id.': '.$e->fullName())
@section('actions')<x-admin.button :href="route('admin.enquiries.index')" variant="outline">Back to inbox</x-admin.button>@endsection

@section('content')
@php
    $tz = config('app.timezone');
    $row = fn ($k, $v) => '<div class="flex gap-3 border-b border-line py-2 text-sm"><dt class="w-44 shrink-0 font-medium">'.e($k).'</dt><dd class="min-w-0 break-words">'.e(filled($v) ? $v : '-').'</dd></div>';
    $me = auth('admin')->user();
@endphp
<div class="grid gap-6 lg:grid-cols-2">
    <section class="rounded-xl border border-line bg-white p-5">
        <h2 class="mb-2 text-2xl">Contact and trip</h2>
        <dl>
            {!! $row('Email', $e->email) !!}
            {!! $row('Phone (E.164)', $e->phone_e164) !!}
            {!! $row('Phone as entered', trim($e->phone_country_code.' '.$e->phone_raw)) !!}
            {!! $row('Form', $e->form_name.' ('.$e->form_key.')') !!}
            {!! $row('Package', $e->package_name) !!}
            {!! $row('Tour type', $e->tour_type) !!}
            {!! $row('Destination', $e->destination_country) !!}
            {!! $row('Travel date', $e->travel_date?->format('j M Y')) !!}
            {!! $row('Travel period', $e->travel_period) !!}
            {!! $row('Group size', $e->group_size) !!}
            {!! $row('Nights', $e->nights) !!}
            {!! $row('Budget', $e->budget) !!}
            {!! $row('Button clicked', $e->cta_button) !!}
            {!! $row('Button location', $e->cta_location) !!}
            {!! $row('Second quote', $e->second_quote) !!}
            {!! $row('Special requests', $e->special_requests) !!}
            {!! $row('Received', $e->created_at->timezone($tz)->format('d M Y H:i')) !!}
        </dl>
        <h3 class="mb-2 mt-5 text-xl">Quiz answers</h3>
        <dl>@forelse ($e->quiz_answers ?? [] as $k => $v){!! $row(\Illuminate\Support\Str::headline((string) $k), is_array($v) ? implode(', ', $v) : $v) !!}@empty<p class="text-sm text-muted">None.</p>@endforelse</dl>
    </section>

    <section class="rounded-xl border border-line bg-white p-5">
        <h2 class="mb-2 text-2xl">Status and notes</h2>
        <form method="POST" action="{{ route('admin.enquiries.update', $e) }}" class="flex gap-2">
            @csrf @method('PATCH')
            <label for="status" class="sr-only">Status</label>
            <select id="status" name="status" class="flex-1 rounded-lg border border-line px-3 py-2">@foreach (\App\Models\Enquiry::STATUSES as $k => $v)<option value="{{ $k }}" @selected($e->status === $k)>{{ $v }}</option>@endforeach</select>
            <x-admin.button type="submit" variant="secondary" class="!py-2">Save</x-admin.button>
        </form>
        @if ($e->actioned_at)<p class="mt-1 text-xs text-muted">First actioned {{ $e->actioned_at->timezone($tz)->format('j M Y H:i') }}</p>@endif

        <form method="POST" action="{{ route('admin.enquiries.note', $e) }}" class="mt-5 space-y-2">
            @csrf
            <label for="note" class="sr-only">New note</label>
            <textarea id="note" name="body" rows="3" required placeholder="Add an internal note (not sent to the customer)" class="w-full rounded-lg border border-line px-3 py-2"></textarea>
            <x-admin.button type="submit" variant="outline" class="!px-4 !py-1.5">Add note</x-admin.button>
        </form>
        <ul class="mt-4 space-y-3">
            @forelse ($e->notes as $n)
                <li class="border-l-2 border-accent pl-3 text-sm"><p class="whitespace-pre-line">{{ $n->body }}</p><p class="mt-1 text-xs text-muted">{{ $n->author?->name ?? 'Deleted user' }} · {{ $n->created_at->timezone($tz)->format('j M Y H:i') }}</p></li>
            @empty
                <li class="text-sm text-muted">No notes yet.</li>
            @endforelse
        </ul>
        @if (\App\Support\Roles::can($me, 'admin.enquiries.destroy'))
            <form method="POST" action="{{ route('admin.enquiries.destroy', $e) }}" class="mt-6" data-confirm="Delete this enquiry and its consent record permanently?">@csrf @method('DELETE')<button class="text-sm text-red-800 underline">Delete enquiry</button></form>
        @endif
    </section>

    <section class="rounded-xl border border-line bg-white p-5">
        <h2 class="mb-2 text-2xl">Consent evidence</h2>
        <dl>
            {!! $row('Consent given', $e->consent_given ? 'Yes' : 'No') !!}
            {!! $row('Consented at', $e->consent_at?->timezone($tz)->format('d M Y H:i:s T').' ('.$e->consent_at?->toIso8601String().')') !!}
            {!! $row('Wording version', $e->consent_version) !!}
            {!! $row('IP address', $e->ip_address) !!}
            {!! $row('Browser', $e->user_agent) !!}
            {!! $row('Page URL', $e->page_url) !!}
        </dl>
        <p class="mt-3 text-xs font-semibold uppercase tracking-wider text-muted">Exact text agreed to</p>
        <p class="mt-1 rounded-lg bg-sand/40 p-3 text-sm">{{ $e->consent_text }}</p>
    </section>

    <section class="rounded-xl border border-line bg-white p-5">
        <h2 class="mb-2 text-2xl">Tracking</h2>
        @foreach (['First touch' => $e->first_touch, 'Latest touch' => $e->latest_touch] as $label => $t)
            <h3 class="mt-3 text-lg">{{ $label }}</h3>
            @php $t = array_filter((array) $t, fn ($v) => filled($v)); @endphp
            <dl>@forelse ($t as $k => $v){!! $row($k, is_array($v) ? json_encode($v) : $v) !!}@empty<p class="text-sm text-muted">Direct / no tracking data.</p>@endforelse</dl>
        @endforeach
        <h3 class="mt-5 text-xl">GoHighLevel</h3>
        <dl>{!! $row('Sync status', $e->ghl_status) !!}{!! $row('Contact ID', $e->ghl_contact_id) !!}{!! $row('Attempts', $e->ghl_attempts) !!}{!! $row('Last error', $e->ghl_error) !!}{!! $row('Synced at', $e->ghl_synced_at?->timezone($tz)->format('d M Y H:i')) !!}</dl>
        @if ($e->ghl_status !== 'synced')<form method="POST" action="{{ route('admin.enquiries.retry', $e) }}" class="mt-3">@csrf<x-admin.button type="submit" variant="outline" class="!px-4 !py-1.5">Retry GoHighLevel sync</x-admin.button></form>@endif
        <h3 class="mt-5 text-xl">Google Sheet</h3>
        <dl>{!! $row('Sheet status', $e->sheet_status) !!}{!! $row('Last error', $e->sheet_error) !!}{!! $row('Added at', $e->sheet_synced_at?->timezone($tz)->format('d M Y H:i')) !!}</dl>
        <form method="POST" action="{{ route('admin.enquiries.sheet-retry', $e) }}" class="mt-3">@csrf<x-admin.button type="submit" variant="outline" class="!px-4 !py-1.5">Send to Google Sheet again</x-admin.button></form>
    </section>
</div>
@endsection
