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

    <form method="POST" action="{{ route('admin.ghl.update') }}" class="space-y-4 rounded-xl border border-line bg-white p-6" autocomplete="off">
        @csrf @method('PUT')
        <h2 class="font-display text-2xl">Connection</h2>
        <p class="text-sm text-muted">Paste the <strong>Location ID</strong> (GoHighLevel: Settings, Business Profile) and a <strong>Private Integration Token</strong> (Settings, Private Integrations, Create new integration; allow <em>View and Edit Contacts</em> and <em>View and Edit Custom Fields</em>). Values saved here are used instead of <code>GHL_LOCATION_ID</code> / <code>GHL_API_TOKEN</code> in the server <code>.env</code>. The token is stored encrypted and is never shown again.</p>
        <div>
            <label for="ghl_location_id" class="mb-1 block text-sm font-medium">Location ID</label>
            <input id="ghl_location_id" type="text" name="ghl_location_id" value="{{ old('ghl_location_id', $locationId) }}" spellcheck="false" autocomplete="off" maxlength="40"
                   placeholder="{{ $locationFromEnv && ! $locationId ? 'Using the value from the server .env file' : 'For example 8VhGLxxxxxxxxxxxxxx' }}"
                   class="w-full rounded-lg border border-line px-3 py-2 font-mono @error('ghl_location_id') border-red-600 @enderror">
            @error('ghl_location_id')<p class="mt-1 text-sm text-red-700">{{ $message }}</p>@enderror
        </div>
        <div>
            <label for="ghl_token" class="mb-1 block text-sm font-medium">Private Integration Token</label>
            <input id="ghl_token" type="password" name="ghl_token" autocomplete="new-password" spellcheck="false"
                   placeholder="{{ $tokenHint ? 'Saved ('.$tokenHint.'). Leave blank to keep it.' : ($tokenFromEnv ? 'Using the value from the server .env file' : 'pit-...') }}"
                   class="w-full rounded-lg border border-line px-3 py-2 font-mono @error('ghl_token') border-red-600 @enderror">
            @error('ghl_token')<p class="mt-1 text-sm text-red-700">{{ $message }}</p>@enderror
        </div>
        @if ($hasSaved)
            <label class="flex items-center gap-2 text-sm"><input type="checkbox" name="clear" value="1"> Remove the saved values (the server <code>.env</code> values are used again, if set)</label>
        @endif
        <x-admin.button type="submit" variant="secondary">Save connection</x-admin.button>
    </form>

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
