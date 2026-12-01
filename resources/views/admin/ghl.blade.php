@extends('admin.layout')
@section('title', 'GoHighLevel')
@section('heading', 'GoHighLevel connection')

@section('content')
<div class="max-w-3xl space-y-8">
    <div class="rounded-xl border border-line bg-white p-6">
        <p class="text-sm">Sync status: <strong class="{{ $on ? 'text-green-700' : 'text-red-700' }}">{{ $on ? 'ON' : 'OFF' }}</strong>
            @if (! $on) &mdash; enquiries are saved here but not sent to GoHighLevel until the keys are set.@endif</p>
        <p class="mt-2 text-sm text-muted">{{ $synced }} enquiries synced · {{ $failed }} failed @if ($failed)(<a class="text-brand underline" href="{{ route('admin.enquiries.index', ['ghl_status' => 'failed']) }}">review and retry</a>)@endif</p>
        @error('ghl')<p class="mt-3 rounded-lg bg-red-50 p-3 text-sm text-red-800" role="alert">{{ $message }}</p>@enderror
    </div>

    <section class="space-y-4 rounded-xl border border-line bg-white p-6">
        <h2 class="font-display text-2xl">Keys</h2>
        <p class="text-sm text-muted">For security these live only in the server's <code>.env</code> file, never in the database or this screen: <code>GHL_API_TOKEN</code> (Private Integration Token with the Contacts and Custom Fields scopes) and <code>GHL_LOCATION_ID</code>. After changing them run <code>php artisan config:clear</code>. Full guide: <code>docs/reference/GHL_INTEGRATION.md</code>.</p>
        <dl class="grid gap-3 text-sm sm:grid-cols-2">
            <div class="rounded-lg bg-sand/40 p-3"><dt class="text-muted">Location ID</dt><dd class="mt-1 font-mono">{{ $locationHint ?: 'Not set' }}</dd></div>
            <div class="rounded-lg bg-sand/40 p-3"><dt class="text-muted">Private Integration Token</dt><dd class="mt-1 font-mono">{{ $tokenSet ? 'Set (hidden)' : 'Not set' }}</dd></div>
        </dl>
    </section>

    <form method="POST" action="{{ route('admin.ghl.test') }}" class="rounded-xl border border-line bg-white p-6">
        @csrf
        <h2 class="font-display text-2xl">Test connection</h2>
        <p class="mt-2 text-sm text-muted">Reads your location and its contact custom fields. It does not create or change anything in GoHighLevel.</p>
        <x-admin.button type="submit" variant="secondary" class="mt-4">Test connection</x-admin.button>
    </form>

    <form method="POST" action="{{ route('admin.ghl.setup') }}" class="rounded-xl border border-line bg-white p-6" data-confirm="Create any missing custom contact fields in GoHighLevel?">
        @csrf
        <h2 class="font-display text-2xl">Custom fields</h2>
        <p class="mt-2 text-sm text-muted">Each enquiry fills {{ count($fields) }} custom contact fields (trip details, consent record, first / latest touch attribution). "Create missing fields" adds any that don't exist yet and never duplicates (same as <code>php artisan ghl:setup</code>). {{ count($mapped) }} of {{ count($fields) }} are linked.</p>
        <details class="mt-3 text-sm"><summary class="cursor-pointer text-brand">Show the field list</summary>
            <ul class="mt-2 columns-2 gap-6 text-muted">@foreach ($fields as $key => [$label, $type])<li class="{{ in_array($key, $mapped, true) ? '' : 'text-amber-800' }}">{{ $label }}</li>@endforeach</ul>
        </details>
        <x-admin.button type="submit" variant="outline" class="mt-4">Create missing fields</x-admin.button>
    </form>
</div>
@endsection
