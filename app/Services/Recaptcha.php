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

    /** Google's public test secret: always "passes", so it must never be trusted in production. */
    public const TEST_SECRET = '6LeIxAcTAAAAAGG-vFI1TnRWxMZNFuojJ4WifJWe';

    public function usingTestKeys(): bool
    {
        return setting('recaptcha_secret_key') === self::TEST_SECRET;
    }

    public function verify(?string $token, ?string $ip = null): bool
    {
        $secret = setting('recaptcha_secret_key');
        if (! $secret || ! $token) {
            return false;
        }
        if ($secret === self::TEST_SECRET && app()->isProduction()) {
            Log::error('reCAPTCHA test keys are configured in production - rejecting submissions until real keys are set.');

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
