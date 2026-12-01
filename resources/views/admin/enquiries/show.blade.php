@extends('admin.layout')
@section('title', 'Enquiry #'.$e->id)
@section('content')
@php
    $touch = function (?array $t) {
        return collect($t ?? [])->filter(fn ($v) => filled($v));
    };
    $tz = config('app.timezone');
@endphp
<div class="a-top">
    <h1>{{ $e->fullName() }} <small style="font-weight:400;color:var(--a-muted)">#{{ $e->id }}</small></h1>
    <a href="{{ route('admin.enquiries.index') }}">← All enquiries</a>
</div>

<div class="a-cols">
    <div>
        <section class="a-panel">
            <h2>Contact &amp; trip details</h2>
            <dl class="a-dl">
                <dt>Received</dt><dd>{{ $e->created_at->timezone($tz)->format('l j F Y, H:i') }}</dd>
                <dt>Form</dt><dd>{{ $e->form_name }} <small>({{ $e->form_key }})</small></dd>
                <dt>Email</dt><dd><a href="mailto:{{ $e->email }}">{{ $e->email }}</a></dd>
                <dt>Phone</dt><dd>@if ($e->phone_e164)<a href="tel:{{ $e->phone_e164 }}">{{ $e->phone_e164 }}</a>@endif <small>(entered: {{ $e->phone_country_code }} {{ $e->phone_raw }})</small></dd>
                @foreach ([
                    'Package' => $e->package_name, 'Tour type' => $e->tour_type, 'Destination' => $e->destination_country,
                    'Travel date' => $e->travel_date?->format('j M Y'), 'Travel period' => $e->travel_period, 'Group size' => $e->group_size,
                    'Nights' => $e->nights, 'Getting a 2nd quote' => $e->second_quote,
                ] as $label => $val)
                    @if (filled($val))<dt>{{ $label }}</dt><dd>{{ $val }}</dd>@endif
                @endforeach
            </dl>
            @if ($e->special_requests)
                <h3 style="font-size:1rem;margin:1rem 0 .4rem">Message / special requests</h3>
                <div class="a-pre">{{ $e->special_requests }}</div>
            @endif
        </section>

        @if ($e->quiz_answers)
        <section class="a-panel">
            <h2>Quiz answers</h2>
            <dl class="a-dl">
                @foreach ($e->quiz_answers as $q => $a)
                    <dt>{{ is_string($q) ? \Illuminate\Support\Str::headline($q) : 'Answer '.($q + 1) }}</dt><dd>{{ is_array($a) ? implode(', ', $a) : $a }}</dd>
                @endforeach
            </dl>
        </section>
        @endif

        <section class="a-panel">
            <h2>Consent record</h2>
            <dl class="a-dl">
                <dt>Consent given</dt><dd><span class="a-badge a-badge--{{ $e->consent_given ? 'yes' : 'no' }}">{{ $e->consent_given ? 'Yes' : 'No' }}</span></dd>
                <dt>Timestamp</dt><dd>{{ $e->consent_at?->timezone($tz)->format('j M Y, H:i:s T') }} <small>({{ $e->consent_at?->toIso8601String() }})</small></dd>
                <dt>Version</dt><dd>{{ $e->consent_version }}</dd>
                <dt>IP address</dt><dd>{{ $e->ip_address }}</dd>
                <dt>User agent</dt><dd><small>{{ $e->user_agent }}</small></dd>
                <dt>Page URL</dt><dd><small>{{ $e->page_url }}</small></dd>
            </dl>
            <h3 style="font-size:1rem;margin:1rem 0 .4rem">Exact text agreed to</h3>
            <div class="a-pre">{{ $e->consent_text }}</div>
        </section>

        <section class="a-panel">
            <h2>Attribution</h2>
            <div class="a-two">
                @foreach (['First touch' => $e->first_touch, 'Latest touch' => $e->latest_touch] as $label => $t)
                    <div>
                        <h3 style="font-size:1rem;margin:0 0 .4rem">{{ $label }}</h3>
                        @if ($touch($t)->isEmpty())
                            <p style="color:var(--a-muted)">Direct / no tracking data.</p>
                        @else
                            <dl class="a-dl">@foreach ($touch($t) as $k => $v)<dt>{{ $k }}</dt><dd><small>{{ is_array($v) ? json_encode($v) : $v }}</small></dd>@endforeach</dl>
                        @endif
                    </div>
                @endforeach
            </div>
        </section>
    </div>

    <div>
        <section class="a-panel">
            <h2>Status</h2>
            <form method="post" action="{{ route('admin.enquiries.update', $e) }}" class="a-actions">
                @csrf @method('patch')
                <label for="status" class="sr-only">Status</label>
                <select id="status" name="status" style="flex:1">
                    @foreach (\App\Models\Enquiry::STATUSES as $k => $v)<option value="{{ $k }}" @selected($e->status === $k)>{{ $v }}</option>@endforeach
                </select>
                <button class="a-btn">Save</button>
            </form>
            @if ($e->actioned_at)<p class="a-help">First actioned {{ $e->actioned_at->timezone($tz)->format('j M Y, H:i') }}</p>@endif
        </section>

        <section class="a-panel">
            <h2>GoHighLevel</h2>
            <p><span class="a-badge a-badge--{{ $e->ghl_status }}">{{ ucfirst($e->ghl_status) }}</span>
               @if ($e->ghl_attempts) <small>{{ $e->ghl_attempts }} attempt(s)</small>@endif</p>
            @if ($e->ghl_contact_id)<p class="a-help">Contact ID: {{ $e->ghl_contact_id }}</p>@endif
            @if ($e->ghl_synced_at)<p class="a-help">Synced {{ $e->ghl_synced_at->timezone($tz)->format('j M Y, H:i') }}</p>@endif
            @if ($e->ghl_error)<div class="a-pre" style="color:var(--a-danger)">{{ $e->ghl_error }}</div>@endif
            @if ($e->ghl_status !== 'synced')
                <form method="post" action="{{ route('admin.enquiries.retry', $e) }}" style="margin-top:.75rem">@csrf<button class="a-btn a-btn--ghost a-btn--sm">Retry sync</button></form>
            @endif
        </section>

        <section class="a-panel">
            <h2>Notes</h2>
            <form method="post" action="{{ route('admin.enquiries.note', $e) }}">
                @csrf
                <label for="note" class="sr-only">New note</label>
                <textarea id="note" name="body" required placeholder="Add an internal note…"></textarea>
                <button class="a-btn a-btn--sm" style="margin-top:.5rem">Add note</button>
            </form>
            <div style="margin-top:1rem">
                @forelse ($e->notes as $n)
                    <div class="a-note"><div style="white-space:pre-wrap">{{ $n->body }}</div><small>{{ $n->author?->name ?? 'Deleted user' }} · {{ $n->created_at->timezone($tz)->format('j M Y, H:i') }}</small></div>
                @empty
                    <p class="a-help">No notes yet.</p>
                @endforelse
            </div>
        </section>

        <form method="post" action="{{ route('admin.enquiries.destroy', $e) }}" data-confirm="Permanently delete this enquiry and its consent record?">
            @csrf @method('delete')
            <button class="a-btn a-btn--danger a-btn--sm">Delete enquiry</button>
        </form>
    </div>
</div>
@endsection
