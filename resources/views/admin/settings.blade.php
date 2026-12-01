@extends('admin.layout')
@section('title', 'Site settings')
@section('content')
<div class="a-top"><h1>Site settings</h1></div>

<form method="post" action="{{ route('admin.settings.update') }}" enctype="multipart/form-data">
    @csrf @method('put')
    @foreach (collect($fields)->groupBy(fn ($f) => $f[3], true) as $group => $groupFields)
        <section class="a-panel">
            <h2>{{ $group }}</h2>
            @if ($group === 'Brand')
                <p class="a-help" style="margin-top:-.5rem">The legal company name is inserted into the consent text on every form. Changing it changes the consent wording — the consent version is recorded with each enquiry.</p>
            @endif
            @if ($group === 'Tracking')
                <p class="a-help" style="margin-top:-.5rem">Values here override <code>.env</code>. Leave the reCAPTCHA secret blank to keep the current one. Without valid reCAPTCHA keys, forms reject all submissions (fail closed) outside local development.</p>
            @endif
            <div class="a-two">
            @foreach ($groupFields as $key => $f)
                @php
                    [$label, $type] = $f;
                    $val = old($key, $type === 'password' ? '' : setting($key));
                    $req = str_contains($f[2], 'required');
                @endphp
                <div class="a-field" @if ($type === 'textarea' || $type === 'image') style="grid-column:1/-1" @endif>
                    @if ($type === 'image')
                        @include('admin.partials.image-field', ['name' => $key, 'label' => $label, 'value' => $val])
                    @else
                        <label for="s_{{ $key }}">{{ $label }}@if ($req) <span aria-hidden="true" style="color:var(--a-danger)">*</span>@endif</label>
                        @if ($type === 'textarea')
                            <textarea id="s_{{ $key }}" name="{{ $key }}">{{ $val }}</textarea>
                        @elseif ($type === 'password')
                            <input type="password" id="s_{{ $key }}" name="{{ $key }}" value="" autocomplete="new-password" placeholder="{{ setting($key) ? '•••••••• (set — leave blank to keep)' : 'Not set' }}">
                        @else
                            <input type="text" id="s_{{ $key }}" name="{{ $key }}" value="{{ $val }}" @required($req)>
                        @endif
                    @endif
                    @error($key)<p class="a-error">{{ $message }}</p>@enderror
                </div>
            @endforeach
            </div>
        </section>
    @endforeach
    <button class="a-btn">Save settings</button>
</form>

<section class="a-panel" style="margin-top:1.5rem">
    <h2>GoHighLevel CRM</h2>
    <p>Status: <span class="a-badge a-badge--{{ $ghl ? 'yes' : 'no' }}">{{ $ghl ? 'Configured' : 'Not configured' }}</span></p>
    <p class="a-help">The API token and location ID are stored only in the server's <code>.env</code> file (<code>GHL_API_TOKEN</code>, <code>GHL_LOCATION_ID</code>) and never shown here. After adding them, run <code>php artisan ghl:setup</code> once to create the custom fields.</p>
    <form method="post" action="{{ route('admin.settings.ghl') }}">@csrf<button class="a-btn a-btn--ghost a-btn--sm">Test connection</button></form>
</section>
@endsection
