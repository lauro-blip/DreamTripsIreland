<?php

namespace App\Services;

use App\Http\Middleware\CaptureAttribution;
use App\Models\Enquiry;
use App\Models\Setting;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Str;
use RuntimeException;

/**
 * Google Sheet log of form submissions (ported from the GoAustriaTours admin). Sends one row per enquiry to an
 * Apps Script web app (docs/reference/google-sheet-script.gs), one tab per form. OFF while the URL or secret is empty.
 */
class GoogleSheet
{
    public static function url(): ?string
    {
        return Setting::get('sheets_webhook_url') ?: (config('site.sheets.url') ?: null);
    }

    public static function savedSecret(): ?string
    {
        $stored = Setting::get('sheets_secret');
        if (! $stored) {
            return null;
        }
        try {
            return Crypt::decryptString($stored);
        } catch (\Throwable) {
            return null;
        }
    }

    public static function secret(): ?string
    {
        return static::savedSecret() ?: (config('site.sheets.secret') ?: null);
    }

    public static function enabled(): bool
    {
        return filled(static::url()) && filled(static::secret());
    }

    /**
     * Appends the row to the tab (created on first use; new columns are added automatically by the script).
     * Rows whose "Enquiry ID" is already in the tab are skipped by the script, so retries are safe.
     *
     * @param  array<string, string|null>  $row  column name => value
     */
    public function send(string $tab, array $row): void
    {
        $response = Http::asJson()->timeout(25)->post((string) static::url(), ['secret' => static::secret(), 'tab' => $tab, 'row' => $row]);

        if (! $response->successful()) {
            throw new RuntimeException('Google Sheet web app answered HTTP '.$response->status().'.');
        }
        $json = $response->json();
        if (! is_array($json)) {
            throw new RuntimeException('Google Sheet web app did not answer with JSON. Check the URL is the /exec web app address and access is set to "Anyone".');
        }
        if (empty($json['ok'])) {
            throw new RuntimeException('Google Sheet web app refused the row: '.($json['error'] ?? 'unknown error'));
        }
    }

    public static function tab(Enquiry $e): string
    {
        return $e->form_name ?: Str::headline((string) $e->form_key);
    }

    /** @return array<string, string> every stored field, in sheet column order */
    public static function row(Enquiry $e): array
    {
        $row = [
            'Enquiry ID' => (string) $e->id,
            'Submitted At' => $e->created_at?->timezone(config('app.timezone'))->format('Y-m-d H:i:s'),
            'Form' => self::tab($e),
            'First Name' => $e->first_name,
            'Last Name' => $e->last_name,
            'Email' => $e->email,
            'Phone' => $e->phone_e164,
            'Country Code' => $e->phone_country_code,
            'Preferred Travel Date' => $e->travel_date?->toDateString(),
            'Group Size' => $e->group_size,
            'Tour Type' => $e->tour_type,
            'Travel Period' => $e->travel_period,
            'Destination' => $e->destination_country,
            'Nights' => $e->nights,
            'Budget' => $e->budget,
            'Button Clicked' => $e->cta_button,
            'Button Location' => $e->cta_location,
            'Second Quote Preference' => $e->second_quote,
            'Special Requests' => $e->special_requests,
            'Package' => $e->package_name,
            'Page URL' => $e->page_url,
        ];
        foreach (($e->quiz_answers ?? []) as $key => $value) {
            $row['Quiz: '.Str::headline((string) $key)] = is_array($value) ? implode(', ', $value) : (string) $value;
        }
        $row += [
            'Status' => Enquiry::STATUSES[$e->status] ?? $e->status,
            'Consent Given' => $e->consent_given ? 'Yes' : 'No',
            'Consent Timestamp' => $e->consent_at?->toIso8601String(),
            'Consent Text Version' => $e->consent_version,
            'Consent Text' => $e->consent_text,
            'IP Address' => $e->ip_address,
            'User Agent' => $e->user_agent,
        ];
        $first = $e->first_touch ?? [];
        $last = $e->latest_touch ?? $first;
        foreach (array_merge(CaptureAttribution::PARAMS, ['referrer', 'landing_page']) as $key) {
            $row[$key.'_first'] = $first[$key] ?? null;
            $row[$key.'_last'] = $last[$key] ?? null;
        }

        return array_map(fn ($v) => $v === null ? '' : (string) $v, $row);
    }
}
