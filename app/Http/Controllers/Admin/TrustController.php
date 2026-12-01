<?php

namespace App\Http\Controllers\Admin;

/**
 * Admin > Trust & tracking (from the GoAustriaTours admin): everything that builds buyer confidence (contact details,
 * review proof), spam protection, and the tracking IDs. Same save logic as Settings; only the fields differ.
 * Each tracker loads only when its ID is filled in, and only with the visitor's cookie consent (see partials/tracking).
 */
class TrustController extends SettingsController
{
    public const TRUST_GROUPS = [
        'Reach us (top bar, footer, contact page and every call button)' => [
            'phone' => ['Phone, as displayed (e.g. +1 866-217-6803)', 'text'],
            'email' => ['Public email', 'text'],
            'address' => ['Address', 'textarea'],
            'facebook_url' => ['Facebook page URL (blank = icon shown without a link, as on the original site)', 'text'],
            'instagram_url' => ['Instagram URL', 'text'],
        ],
        'Review proof (only enter figures that are real and current on your Google profile)' => [
            'review_summary' => ['Summary line (e.g. "Excellent • 213+ Reviews on Google")', 'text'],
            'google_rating' => ['Google rating (e.g. 4.8)', 'text'],
            'google_review_count' => ['Google review count (e.g. 105)', 'text'],
        ],
        'Spam protection (reCAPTCHA v2 "I\'m not a robot")' => [
            'recaptcha_site_key' => ['reCAPTCHA v2 site key', 'text'],
            'recaptcha_secret_key' => ['reCAPTCHA v2 secret key (leave blank to keep the saved one)', 'password'],
        ],
        'Tracking (each loads only when filled in, and only after the visitor accepts cookies)' => [
            'gtm_id' => ['Google Tag Manager ID (GTM-XXXXXXX). Blank keeps tracking OFF.', 'text'],
            'clarity_id' => ['Microsoft Clarity project ID (free heatmaps and session recordings; from clarity.microsoft.com). Loads after analytics consent.', 'text'],
            'google_ads_id' => ['Google Ads tag ID (AW-123456789) for conversion tracking WITHOUT Tag Manager. Leave blank if you use GTM, to avoid counting twice.', 'text'],
            'google_ads_conversion_label' => ['Google Ads conversion label (the part after the slash in "AW-123456789/AbC-D_efG"). Fires on the thank-you page.', 'text'],
            'meta_pixel_id' => ['Meta (Facebook/Instagram) Pixel ID, for remarketing and the Lead event on the thank-you page. Loads after marketing consent.', 'text'],
        ],
    ];

    protected function groups(): array
    {
        return self::TRUST_GROUPS;
    }

    protected function page(): array
    {
        return ['title' => 'Trust & tracking', 'heading' => 'Trust & tracking', 'action' => route('admin.trust.update'), 'ghl' => false];
    }
}
