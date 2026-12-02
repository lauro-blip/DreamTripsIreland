{{--
    Popup enquiry form (layout copied from the GoAustriaTours popup): names, email, phone, date, then four dropdowns
    (travel style, nights, people, budget), notes, consent, captcha, one button. Posts to the same endpoint as every
    other enquiry form, so validation, CRM and Sheet sync are shared. Without JavaScript it is a normal POST.
--}}
@props(['form' => 'quote', 'submitLabel' => 'Request my quote'])
@php
    $cfg = config('forms.forms.'.$form, []);
    $o = config('forms.options');
    $isOld = old('form_key') === $form;
    $old = fn ($k, $d = null) => $isOld ? old($k, $d) : $d;
    $err = $isOld ? $errors : new \Illuminate\Support\ViewErrorBag;
    $uid = 'f'.\Illuminate\Support\Str::random(6);
    $presetType = $cfg['tour_type'] ?? null;
    $selects = [
        'tour_type' => ['How do you prefer to travel?', $o['tour_type'], 'qf-prefer', $presetType],
        'nights' => ['How many nights?', $o['nights'], 'qf-third', null],
        'group_size' => ['How many people?', $o['group_size'], 'qf-third', null],
        'budget' => ['Budget per person?', $o['budget'], 'qf-third qf-budget', null],
    ];
@endphp
<form method="POST" action="{{ route('enquiries.store') }}" novalidate class="eform eform--popup"
      x-data="enquiryForm('{{ $form }}')" @submit.prevent="submit($event)" data-form="{{ $form }}">
    @csrf
    <input type="hidden" name="form_key" value="{{ $form }}">
    <input type="hidden" name="page_url" value="{{ url()->current() }}" x-init="$el.value = location.href">
    <input type="hidden" name="package_id" value="{{ $old('package_id') }}" x-ref="packageId">
    {{-- which button opened this popup (filled from the page script; kept on a failed non-JS submit) --}}
    <input type="hidden" name="cta_button" value="{{ $old('cta_button') }}" x-ref="ctaButton">
    <input type="hidden" name="cta_location" value="{{ $old('cta_location') }}" x-ref="ctaLocation">

    <div class="eform__summary" role="alert" x-show="summary" x-text="summary" @if (! $err->any()) x-cloak @endif>
        @if ($err->any()) Please correct the highlighted fields below. @endif
    </div>
    <p class="eform__package" x-show="packageName" x-cloak>Enquiring about: <strong x-text="packageName"></strong></p>

    <div class="eform__grid qf-grid">
        <x-form.field name="first_name" label="First name" :uid="$uid" :err="$err" required class="qf-half">
            <input id="{{ $uid }}-first_name" name="first_name" type="text" autocomplete="given-name" placeholder="First name" value="{{ $old('first_name') }}" required maxlength="100">
        </x-form.field>
        <x-form.field name="last_name" label="Last name" :uid="$uid" :err="$err" required class="qf-half">
            <input id="{{ $uid }}-last_name" name="last_name" type="text" autocomplete="family-name" placeholder="Last name" value="{{ $old('last_name') }}" required maxlength="100">
        </x-form.field>
        <x-form.field name="email" label="Email" :uid="$uid" :err="$err" required class="qf-wide">
            <input id="{{ $uid }}-email" name="email" type="email" autocomplete="email" placeholder="Email" value="{{ $old('email') }}" required maxlength="190">
        </x-form.field>
        <x-form.field name="phone_country" label="Country code" :uid="$uid" :err="$err" required select class="qf-cc">
            <select id="{{ $uid }}-phone_country" name="phone_country" autocomplete="tel-country-code" required @change="onCountry($event)">
                <option value="">Country code</option>
                @foreach ($o['country_codes'] as $v => $l)
                    <option value="{{ $v }}" @selected($old('phone_country') === $v)>{{ $l }}</option>
                @endforeach
            </select>
        </x-form.field>
        <x-form.field name="phone" label="Phone" :uid="$uid" :err="$err" required class="qf-ph">
            <input id="{{ $uid }}-phone" name="phone" type="tel" inputmode="tel" autocomplete="tel" placeholder="Phone" @blur="checkPhone()" value="{{ $old('phone') }}" required maxlength="40">
        </x-form.field>
        <x-form.field name="travel_date" label="Preferred travel date" :uid="$uid" :err="$err" class="qf-date">
            <input id="{{ $uid }}-travel_date" name="travel_date" type="text" inputmode="none" placeholder="Preferred travel date"
                   value="{{ $old('travel_date') }}" min="{{ now()->toDateString() }}"
                   @focus="$el.type = 'date'" @blur="if (!$el.value) $el.type = 'text'">
        </x-form.field>
        @foreach ($selects as $name => [$prompt, $options, $cls, $preset])
            <x-form.field :name="$name" :label="$prompt" :uid="$uid" :err="$err" select :class="$cls">
                <select id="{{ $uid }}-{{ $name }}" name="{{ $name }}">
                    <option value="">{{ $prompt }}</option>
                    @foreach ($options as $v)
                        <option value="{{ $v }}" @selected($old($name, $preset) === $v)>{{ $v }}</option>
                    @endforeach
                </select>
            </x-form.field>
        @endforeach
        <x-form.field name="special_requests" label="Anything we should know?" :uid="$uid" :err="$err" class="qf-wide">
            <textarea id="{{ $uid }}-special_requests" name="special_requests" rows="2" placeholder="Anything we should know? (optional)" maxlength="3000">{{ $old('special_requests') }}</textarea>
        </x-form.field>
    </div>

    @include('components.form.consent-and-submit', ['uid' => $uid, 'err' => $err, 'old' => $old, 'submitLabel' => $submitLabel.' →'])
</form>
