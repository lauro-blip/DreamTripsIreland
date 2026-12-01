{{-- Honeypot + mandated consent checkbox (unticked) + reCAPTCHA v2 + submit. Shared by all forms. --}}
@php $consentErr = $err->first('consent'); $capErr = $err->first('recaptcha'); @endphp
<div class="eform__hp" aria-hidden="true">
    <label for="{{ $uid }}-website">Leave this field empty</label>
    <input id="{{ $uid }}-website" type="text" name="website" tabindex="-1" autocomplete="off" value="">
</div>

<div class="eform__consent {{ $consentErr ? 'has-error' : '' }}" :class="{ 'has-error': errors.consent }">
    <input id="{{ $uid }}-consent" type="checkbox" name="consent" value="1" required aria-describedby="{{ $uid }}-consent-error">
    <label for="{{ $uid }}-consent">{!! \App\Support\Consent::html() !!} <span class="req" aria-hidden="true">*</span></label>
    <p class="eform__error" id="{{ $uid }}-consent-error" x-text="errors.consent || '{{ addslashes($consentErr) }}'" @if (! $consentErr) x-show="errors.consent" x-cloak @endif>{{ $consentErr }}</p>
</div>

@if ($siteKey = app(\App\Services\Recaptcha::class)->siteKey())
    <div class="eform__captcha {{ $capErr ? 'has-error' : '' }}">
        <div class="g-recaptcha-slot" data-sitekey="{{ $siteKey }}" x-ref="captcha"></div>
        <noscript>
            <div style="width:302px;height:422px;position:relative">
                <iframe src="https://www.google.com/recaptcha/api/fallback?k={{ $siteKey }}" title="reCAPTCHA" style="width:302px;height:422px;border:0"></iframe>
            </div>
            <textarea name="g-recaptcha-response" style="width:250px;height:40px;margin:10px 25px" aria-label="reCAPTCHA response"></textarea>
        </noscript>
        <p class="eform__error" x-text="errors.recaptcha || '{{ addslashes($capErr) }}'" @if (! $capErr) x-show="errors.recaptcha" x-cloak @endif>{{ $capErr }}</p>
    </div>
@endif

<button type="submit" class="eform__submit" :disabled="busy" :aria-busy="busy">
    <span x-show="!busy">{{ $submitLabel }}</span>
    <span x-show="busy" x-cloak>Sending…</span>
</button>
