{{--
    Shared enquiry form. Every form on the site renders through this component and posts to
    route('enquiries.store'). Works without JavaScript (normal POST + redirect); with JS it
    submits via fetch, shows inline errors and redirects to the Thank You page.
--}}
@props([
    'form' => 'quote',          // key in config('forms.forms')
    'package' => null,          // App\Models\Package|null
    'framed' => null,           // override the orange frame
    'submitLabel' => 'Submit',
    'compact' => false,         // stacked single column (narrow containers)
])
@php
    $cfg = config('forms.forms.'.$form, []);
    $o = config('forms.options');
    $framed = $framed ?? ($cfg['framed'] ?? false);
    $isOld = old('form_key') === $form;
    $old = fn ($k, $d = null) => $isOld ? old($k, $d) : $d;
    $err = $isOld ? $errors : new \Illuminate\Support\ViewErrorBag;
    $uid = 'f'.\Illuminate\Support\Str::random(6);
    $presetType = $cfg['tour_type'] ?? null;
@endphp
<form method="POST" action="{{ route('enquiries.store') }}" novalidate
      class="eform {{ $framed ? 'eform--framed' : '' }} {{ $compact ? 'eform--compact' : '' }}"
      x-data="enquiryForm('{{ $form }}')" @submit.prevent="submit($event)" data-form="{{ $form }}">
    @csrf
    <input type="hidden" name="form_key" value="{{ $form }}">
    <input type="hidden" name="page_url" value="{{ url()->current() }}" x-init="$el.value = location.href">
    <input type="hidden" name="package_id" value="{{ $package?->id }}" x-ref="packageId">

    {{-- error summary (server-side and client-side) --}}
    <div class="eform__summary" role="alert" x-show="summary" x-text="summary" @if (! $err->any()) x-cloak @endif>
        @if ($err->any()) Please correct the highlighted fields below. @endif
    </div>
    <p class="eform__package" x-show="packageName" x-cloak>Enquiring about: <strong x-text="packageName"></strong></p>
    @if ($package)
        <p class="eform__package" x-show="!packageName">Enquiring about: <strong>{{ $package->title }}</strong></p>
    @endif

    <div class="eform__grid">
        <x-form.field name="first_name" label="First Name" :uid="$uid" :err="$err" required>
            <input id="{{ $uid }}-first_name" name="first_name" type="text" autocomplete="given-name" placeholder="First Name" value="{{ $old('first_name') }}" required maxlength="100">
        </x-form.field>
        <x-form.field name="last_name" label="Last Name" :uid="$uid" :err="$err" required>
            <input id="{{ $uid }}-last_name" name="last_name" type="text" autocomplete="family-name" placeholder="Last Name" value="{{ $old('last_name') }}" required maxlength="100">
        </x-form.field>
        <x-form.field name="email" label="Email" :uid="$uid" :err="$err" required class="span-2">
            <input id="{{ $uid }}-email" name="email" type="email" autocomplete="email" placeholder="Email" value="{{ $old('email') }}" required maxlength="190">
        </x-form.field>
        <div class="span-2 eform__phone">
            <x-form.field name="phone_country" label="Country Code" :uid="$uid" :err="$err" required select>
                <select id="{{ $uid }}-phone_country" name="phone_country" autocomplete="tel-country-code" required @change="onCountry($event)">
                    <option value="">- Country Code -</option>
                    @foreach ($o['country_codes'] as $v => $l)
                        <option value="{{ $v }}" @selected($old('phone_country') === $v)>{{ $l }}</option>
                    @endforeach
                </select>
            </x-form.field>
            <x-form.field name="phone" label="Phone" :uid="$uid" :err="$err" required>
                <input id="{{ $uid }}-phone" name="phone" type="tel" inputmode="tel" autocomplete="tel" placeholder="Phone" @blur="checkPhone()" value="{{ $old('phone') }}" required maxlength="40">
            </x-form.field>
        </div>
        <p class="eform__hint span-2">Choose your country code and it is added to your number for you.</p>

        <x-form.field name="tour_type" label="How do you prefer to travel?" :uid="$uid" :err="$err" select>
            <select id="{{ $uid }}-tour_type" name="tour_type">
                <option value="">How do you prefer to travel?</option>
                @foreach ($o['tour_type'] as $v)
                    <option value="{{ $v }}" @selected($old('tour_type', $presetType) === $v)>{{ $v }}</option>
                @endforeach
            </select>
        </x-form.field>
        <x-form.field name="travel_date" label="Preferred Travel Date" :uid="$uid" :err="$err">
            <input id="{{ $uid }}-travel_date" name="travel_date" type="text" inputmode="none" placeholder="Preferred Travel Date"
                   value="{{ $old('travel_date') }}" min="{{ now()->toDateString() }}"
                   @focus="$el.type = 'date'" @blur="if (!$el.value) $el.type = 'text'">
        </x-form.field>
        <x-form.field name="destination_country" label="Scotland or Ireland?" :uid="$uid" :err="$err" select>
            <select id="{{ $uid }}-destination_country" name="destination_country">
                <option value="">Scotland or Ireland?</option>
                @foreach ($o['destination_country'] as $v)
                    <option value="{{ $v }}" @selected($old('destination_country') === $v)>{{ $v }}</option>
                @endforeach
            </select>
        </x-form.field>
        <x-form.field name="travel_period" label="When do you want to travel?" :uid="$uid" :err="$err" select>
            <select id="{{ $uid }}-travel_period" name="travel_period">
                <option value="">When do you want to travel?</option>
                @foreach ($o['travel_period'] as $v)
                    <option value="{{ $v }}" @selected($old('travel_period') === $v)>{{ $v }}</option>
                @endforeach
            </select>
        </x-form.field>
        <x-form.field name="group_size" label="Group size?" :uid="$uid" :err="$err" select>
            <select id="{{ $uid }}-group_size" name="group_size">
                <option value="">Group size?</option>
                @foreach ($o['group_size'] as $v)
                    <option value="{{ $v }}" @selected($old('group_size') === $v)>{{ $v }}</option>
                @endforeach
            </select>
        </x-form.field>
        <x-form.field name="nights" label="How many nights?" :uid="$uid" :err="$err" select>
            <select id="{{ $uid }}-nights" name="nights">
                <option value="">How many nights?</option>
                @foreach ($o['nights'] as $v)
                    <option value="{{ $v }}" @selected($old('nights') === $v)>{{ $v }}</option>
                @endforeach
            </select>
        </x-form.field>
        <x-form.field name="second_quote" label="Would you like a second quote to compare?" :uid="$uid" :err="$err" select class="span-2">
            <select id="{{ $uid }}-second_quote" name="second_quote">
                <option value="">Would you like a second quote to compare?</option>
                @foreach ($o['second_quote'] as $v)
                    <option value="{{ $v }}" @selected($old('second_quote') === $v)>{{ $v }}</option>
                @endforeach
            </select>
        </x-form.field>
        <x-form.field name="special_requests" label="Special Request" :uid="$uid" :err="$err" class="span-2">
            <textarea id="{{ $uid }}-special_requests" name="special_requests" rows="7" placeholder="Special Request" maxlength="3000">{{ $old('special_requests') }}</textarea>
        </x-form.field>
    </div>

    @include('components.form.consent-and-submit', ['uid' => $uid, 'err' => $err, 'old' => $old, 'submitLabel' => $submitLabel])
</form>
