<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

/**
 * Google reCAPTCHA v2 (checkbox) server-side verification. Fails closed: any missing key,
 * network error or unexpected response is treated as a failed verification.
 */
class Recaptcha
{
    public function siteKey(): ?string
    {
        return setting('recaptcha_site_key') ?: null;
    }

    public function enabled(): bool
    {
        return (bool) ($this->siteKey() && setting('recaptcha_secret_key'));
    }

    public function verify(?string $token, ?string $ip = null): bool
    {
        $secret = setting('recaptcha_secret_key');
        if (! $secret || ! $token) {
            return false;
        }
        try {
            $res = Http::asForm()->timeout(8)->post(config('site.recaptcha_verify_url'), [
                'secret' => $secret,
                'response' => $token,
                'remoteip' => $ip,
            ]);
        } catch (\Throwable $e) {
            Log::warning('reCAPTCHA verification request failed', ['error' => $e->getMessage()]);

            return false;
        }

        return $res->ok() && $res->json('success') === true;
    }
}
