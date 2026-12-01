<?php

/*
| Site defaults. Every key in `defaults` can be overridden in /admin/settings
| (stored in the `settings` table) and read with App\Models\Setting::get('key').
*/

return [

    'defaults' => [
        'brand_name' => 'Dream Trips Ireland',
        // CONFIRM: legal entity name used in the consent text (see docs/reference/CONTENT_TO_CONFIRM.md)
        'legal_company_name' => 'Dream Trips Ireland',
        'phone' => '+1 866-217-6803',
        'phone_href' => '+18662176803',
        'email' => 'info@dreamtripsireland.com',
        'address' => 'Kilroys House, Patrick Street, Mullingar, Co. Westmeath, N91 N6CW, Ireland',
        'logo' => 'images/wp/2025/01/DTItransparent.webp',
        'favicon' => 'favicon-32.png',
        // CONFIRM: the live footer shows Facebook/Instagram icons with no link. Set real URLs in admin.
        'facebook_url' => '',
        'instagram_url' => '',
        'footer_blurb' => 'We create personalized journeys that bring Ireland’s beauty, culture, and hidden gems to life. With expert local knowledge and thoughtfully tailored itineraries, we make every Irish adventure seamless, authentic, and unforgettable.',
        'copyright' => '© {year} Dream Trips Ireland. All rights reserved',
        'review_summary' => 'Excellent • 213+ Reviews on Google',
        // CONFIRM: the live site shows 213+, 105 and 456 reviews in different places
        'google_rating' => '4.8',
        'google_review_count' => '105',
        'notify_emails' => env('ENQUIRY_NOTIFY_EMAILS', ''),
        'gtm_id' => '',
        'recaptcha_site_key' => env('RECAPTCHA_SITE_KEY', ''),
        'recaptcha_secret_key' => env('RECAPTCHA_SECRET_KEY', ''),
        'default_seo_title' => 'Tours in Ireland | Self-drive | Chauffeur driven | Coach tours',
        'default_meta_description' => 'Step into Ireland’s true spirit with custom tours that blend local stories, hidden gems, and scenic beauty.',
        'default_og_image' => 'images/wp/2026/05/1-6a01d3f5e2d56-1.webp',
    ],

    /*
    | Consent wording mandated by the project brief. {company}, {terms_url} and {privacy_url}
    | are substituted at render time. Bump `consent_version` whenever the wording changes —
    | every enquiry stores the exact text + version it was shown.
    */
    'consent_version' => '2026-12-01.1',
    'consent_template' => 'I agree to the :terms and :privacy provided by {company}. By providing my phone number, I consent to receive SMS messages from {company} regarding my enquiry, booking updates, itinerary updates, reminders, and customer support. Message and data rates may apply. Reply STOP to unsubscribe or HELP for assistance. Consent is not a condition of purchase.',

    'attribution_cookie_days' => 30,

    'recaptcha_verify_url' => 'https://www.google.com/recaptcha/api/siteverify',

    // Google Sheet log (Admin > Google Sheet values override these)
    'sheets' => [
        'url' => env('GOOGLE_SHEET_WEBHOOK_URL'),
        'secret' => env('GOOGLE_SHEET_SECRET'),
    ],

    'ghl' => [
        'token' => env('GHL_API_TOKEN'),
        'location_id' => env('GHL_LOCATION_ID'),
        'base_url' => env('GHL_API_BASE', 'https://services.leadconnectorhq.com'),
        'version' => env('GHL_API_VERSION', '2021-07-28'),
    ],

];
