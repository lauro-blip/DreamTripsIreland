# GoHighLevel integration (API v2)

## What happens on each enquiry
1. The enquiry is saved in the website database first, with `ghl_status = pending`, or `skipped` if GoHighLevel isn't configured.
2. Job `App\Jobs\SyncEnquiryToGhl` (5 tries, increasing back-off) calls:
   - `POST /contacts/upsert`: creates or updates the contact **by email** (and phone, depending on the location's duplicate settings) with first and last name, E.164 phone, `source = "Website: <form name>"`, tags (`website enquiry`, the tour type, `quiz`, and for popup forms the button that was clicked, e.g. `button: header - enquire`) and the custom fields below.
   - `POST /contacts/{id}/notes`: a note with the enquiry number, form, package, the button clicked and special requests. A failed note doesn't fail the sync.
3. On success the enquiry stores `ghl_contact_id` and `ghl_synced_at`. On failure it stores the error, increments `ghl_attempts` and sets the status to `failed`; staff can press **Retry sync** in the admin.

The CRM can **never block or break a form submission**. With `QUEUE_CONNECTION=sync` the call runs right after saving and errors are caught; with a real queue it runs in the background worker.

## Setup
1. In GoHighLevel: **Settings -> Private Integrations -> Create**. Allow at least *View/Edit Contacts* and *View/Edit Custom Fields*. Copy the token.
2. Find the **Location ID** (Settings -> Business Profile).
3. Enter both in **Admin -> GoHighLevel -> Connection** (Admin role only) and press **Save connection**. The token is stored encrypted in the database and is never shown again (only its last four characters). Values saved there are used instead of the `.env` ones; tick "Remove the saved values" to go back to `.env`. Changing the Location ID forgets the stored custom field IDs, so run "Create missing fields" again.
   Alternatively put them in `.env` on the server only (never in Git):
   ```
   GHL_API_TOKEN=pit-xxxxxxxx
   GHL_LOCATION_ID=xxxxxxxx
   GHL_API_BASE=https://services.leadconnectorhq.com
   GHL_API_VERSION=2021-07-28
   ```
   then `php artisan config:clear` (or `optimize`).
4. Check the connection and create the custom fields, from the admin buttons or the command line:
   ```bash
   php artisan ghl:test    # checks token/location
   php artisan ghl:setup   # creates any missing custom fields and stores their IDs (safe to run again)
   ```
   `ghl:setup` is **idempotent**: it matches existing fields by name or key and never creates duplicates.
5. Submit a test enquiry and confirm the contact, fields and note in GoHighLevel.

**Admin → GoHighLevel** (Admins only) offers the same checks with buttons: it shows the connection status and the masked location ID, has a **Test connection** button (equivalent to `ghl:test`), and a **Create missing fields** button (equivalent to `ghl:setup`). The token is deliberately not editable there.

## Custom contact fields (created by `ghl:setup`)
| Group | Fields |
|---|---|
| Enquiry | DTI Form Name, Tour Type, Package, Package ID, Destination, Preferred Travel Date, Travel Period, Group Size, Nights, Second Quote Preference, Special Requests (large text), Quiz Answers (large text), Enquiry ID |
| Consent | DTI SMS Consent, Consent Version, Consent Timestamp, Consent IP, Consent Page URL |
| First touch | FT UTM Source / Medium / Campaign / Term / Content, FT GCLID, FT GBRAID, FT WBRAID, FT Referrer, FT Landing Page |
| Latest touch | LT … (same ten fields) |

The mapping is in `App\Services\GoHighLevel::FIELDS`. Field IDs are stored in the `ghl_field_map` setting after `ghl:setup`.

## Troubleshooting
| Symptom | Check |
|---|---|
| Admin dashboard says "not connected" | Token or Location ID not saved in Admin > GoHighLevel and `GHL_API_TOKEN` / `GHL_LOCATION_ID` missing from `.env`, or config is cached: run `php artisan config:clear` |
| Status `failed`, error 401/403 | Token revoked or missing scopes |
| Status `failed`, error 422 | Invalid custom field: run `php artisan ghl:setup` again |
| Status stuck on `pending` | Queue worker not running (cron / Supervisor). Run `php artisan queue:work --once` to test |
| Duplicates in GoHighLevel | Location setting *Allow duplicate contacts* is on; upsert matches by email/phone only when it is off |

Logs: `storage/logs/laravel.log` (warnings "GHL sync failed").

## Button tag and new fields (popup forms)
- Popup forms record **which button opened them**. The page script reads the click that called `$store.modal.open()`: the button's text (or its `data-cta="..."`) and where it sits (`data-cta-location="..."`, else Header, Sticky bar, Mobile menu, Package card, Footer, or the heading of the section it is in). They are saved as `cta_button` and `cta_location`, shown in the admin enquiry, the CSV export, the notification email and the Google Sheet (`Button Clicked`, `Button Location`).
- The CRM gets one tag per enquiry in the form `button: <location> - <button text>` (lower case, max 100 characters), e.g. `button: sticky bar - request a quote`, `button: package card - get a quote`. Forms that are not opened from a button (contact page, package page, hero quiz) send no button tag.
- New custom fields: `DTI Budget`, `DTI Button Clicked`, `DTI Button Location`. **Run `php artisan ghl:setup` once after deploying** so they exist in GoHighLevel (safe to repeat).

