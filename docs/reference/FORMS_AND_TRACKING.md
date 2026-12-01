# Forms and tracking

## One pipeline for every form
All lead forms use the same Blade component (`<x-enquiry-form form="KEY">`), the same validation (`App\Http\Requests\EnquiryRequest`) and the same service (`App\Services\EnquiryService`). The form keys and their presentation are in `config/forms.php`:

| Key | Where |
|---|---|
| `hero_quiz` | Homepage 9-step quiz (also on info-page heroes) |
| `enquire` | Header "ENQUIRE" modal ("Save $1000") |
| `quote`, `question` | "Get a Quote" / "Ask a Travel Expert" modals site-wide (package context passed in) |
| `self_drive_quote`, `chauffeur_quote`, `coach_quote` (+ `_question`) | Category landing pages (tour type preset) |
| `package` | Inline form on package pages |
| `contact` | Contact page |
| `group` | Group / organiser offers |

Submission flow: browser → `POST /enquiries` (CSRF, honeypot, rate limit, validation, reCAPTCHA) → the enquiry is **saved** with its consent evidence and attribution → GoHighLevel sync is queued (it never blocks the visitor) → a notification email goes out → redirect to `/thank-you/`.
With JavaScript the form submits via `fetch` and shows field errors inline; without JavaScript it is a normal POST, and errors come back with the old input.

## Fields
First name, last name, email, country code plus phone (stored as **E.164**, e.g. `+14155552671`), preferred travel date, group size, tour type, travel period, destination (Ireland/Scotland), nights, second-quote preference and special requests. The quiz adds flights booked, budget and likelihood. Option lists are in `config/forms.php`.

## Consent (exact wording, unticked)
> I agree to the Terms and Conditions and Privacy Policy provided by {company}. By providing my phone number, I consent to receive SMS messages from {company} regarding my enquiry, booking updates, itinerary updates, reminders, and customer support. Message and data rates may apply. Reply STOP to unsubscribe or HELP for assistance. Consent is not a condition of purchase.

- `{company}` is the **Legal company name** from Site settings. *Terms and Conditions* and *Privacy Policy* link to `/terms-and-conditions/` and `/privacy-policy/` in a new tab.
- The checkbox is never pre-ticked and is required server-side.
- Stored with each enquiry: `consent_given`, the exact rendered `consent_text`, `consent_version` (`config/site.php`, currently `2026-12-01.1`), `consent_at`, `ip_address`, `user_agent` and `page_url`.
- **If you change the wording**, change `consent_template` and bump `consent_version`.

## Spam protection
- **reCAPTCHA v2 checkbox:** loaded lazily, one widget per form, works in modals. Verified server-side; **fails closed** when the key is missing, Google is unreachable, the response is invalid, or Google's test keys are used in production.
- **Honeypot** field `website` (hidden); filled means rejected.
- **Rate limit:** 5 submissions per minute and 30 per day per IP (HTTP 429 beyond that).
- **CSRF** token on every form. All text is stripped of HTML and control characters (including `<script>` contents).

## Attribution (first touch / latest touch)
`App\Http\Middleware\CaptureAttribution` runs on page views:
- Captures `utm_source`, `utm_medium`, `utm_campaign`, `utm_term`, `utm_content`, `gclid`, `gbraid`, `wbraid`, `fbclid` and `msclkid`, plus the external referrer, landing page and time.
- **`dti_ft` (first touch)** is set once and never overwritten for 30 days.
- **`dti_lt` (latest touch)** updates whenever a visit carries campaign parameters or an external referrer.
- Both are stored on the enquiry, shown in the admin, exported in the CSV and sent to GoHighLevel (`ft_*` / `lt_*` fields).

## Google Tag Manager
Set the container ID in **Admin → Trust & tracking** (validated as `GTM-XXXXXXX`). Nothing loads without a valid ID.

### Other trackers (Admin → Trust & tracking)
Rendered by `resources/views/partials/tracking.blade.php`. Each loads only when its ID is set.

| Tracker | ID setting | Consent |
|---|---|---|
| Microsoft Clarity | `clarity_id` | Loads after the visitor accepts **analytics** cookies (`window.dtiTrackers.consent`). |
| Meta Pixel | `meta_pixel_id` | Loads after the visitor accepts **marketing** cookies. Fires `Lead` on the Thank You page. |
| Google Ads (gtag) | `google_ads_id` + `google_ads_conversion_label` | Uses Consent Mode. Fires the conversion on the Thank You page. Only use it without GTM, or you will count conversions twice. |

## Google Sheet log
Every enquiry is also appended to a Google Sheet, with one tab per form, through an Apps Script web app (`App\Services\GoogleSheet`, job `SyncEnquiryToSheet`).
- **Setup:** see [GOOGLE_SHEET.md](GOOGLE_SHEET.md).
- **Configuration:** the URL and secret come from **Admin → Google Sheet** or from `.env` (`GOOGLE_SHEET_WEBHOOK_URL`, `GOOGLE_SHEET_SECRET`).
- **Failures:** they are recorded in `enquiries.sheet_status` and never block the enquiry. Retry from the enquiry page, or re-send failed rows with `php artisan sheets:sync`.
Consent Mode v2 defaults (all denied) are set before GTM loads. The cookie banner updates consent and stores the choice in the `dti_consent` cookie.

### dataLayer events
| Event | When | Parameters |
|---|---|---|
| `enquiry_submit` | Successful submission, before redirecting | `form_key`, `package_name` |
| `generate_lead` | Thank You page, **once per submission** (a reload doesn't fire it again) | `enquiry_id`, `form_key`, `form_name`, `package_name`, `tour_type` |
| `quiz_step` | Each step of the homepage quiz | `step` |
| `cookie_consent_update` | Visitor saves cookie preferences | `analytics`, `marketing` |

Suggested GTM setup:
- Use a **GA4 event** and a **Google Ads conversion** triggered on Custom Event `generate_lead`.
- Map the parameters with Data Layer Variables.
- Respect consent via the built-in consent checks.

### Verified end to end (local, real browser)
Contact form with UTM parameters and a `gclid` in the URL:
- Submitting without consent is blocked, with an error shown.
- With consent and the reCAPTCHA ticked, the visitor is redirected to `/thank-you/`, where `generate_lead` fires once and does not fire again on reload.
- The stored enquiry has the E.164 phone number, the consent version, and first-touch UTM and gclid data.

## Thank You page
`/thank-you/` is `noindex`, disallowed in robots.txt, and fires the conversion event only when a submission happened in this session.
