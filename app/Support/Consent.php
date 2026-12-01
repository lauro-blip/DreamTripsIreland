<?php

namespace App\Support;

/** Builds the mandated consent sentence (HTML for display, plain text for the evidence record). */
class Consent
{
    public static function version(): string
    {
        return config('site.consent_version');
    }

    public static function company(): string
    {
        return setting('legal_company_name') ?: setting('brand_name');
    }

    public static function text(): string
    {
        return str_replace(
            ['{company}', ':terms', ':privacy'],
            [self::company(), 'Terms and Conditions', 'Privacy Policy'],
            config('site.consent_template'),
        );
    }

    public static function html(): string
    {
        $terms = '<a href="'.e(u('/terms-and-conditions/')).'" target="_blank" rel="noopener">Terms and Conditions</a>';
        $privacy = '<a href="'.e(u('/privacy-policy/')).'" target="_blank" rel="noopener">Privacy Policy</a>';

        return str_replace(
            ['{company}', ':terms', ':privacy'],
            [e(self::company()), $terms, $privacy],
            e(config('site.consent_template')),
        );
    }
}
