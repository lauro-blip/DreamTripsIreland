<?php

namespace App\Services;

use App\Models\Enquiry;
use App\Models\Setting;
use Illuminate\Http\Client\PendingRequest;
use Illuminate\Http\Client\RequestException;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Str;

/**
 * GoHighLevel API v2 client (Private Integration Token).
 * Credentials come only from .env (GHL_API_TOKEN, GHL_LOCATION_ID) — never from the DB or the browser.
 */
class GoHighLevel
{
    /**
     * Custom contact fields this site writes. key => [label, dataType].
     * `php artisan ghl:setup` creates whichever are missing and stores their IDs.
     */
    public const FIELDS = [
        'dti_form_name' => ['DTI Form Name', 'TEXT'],
        'dti_tour_type' => ['DTI Tour Type', 'TEXT'],
        'dti_package' => ['DTI Package', 'TEXT'],
        'dti_package_id' => ['DTI Package ID', 'TEXT'],
        'dti_destination' => ['DTI Destination', 'TEXT'],
        'dti_travel_date' => ['DTI Preferred Travel Date', 'TEXT'],
        'dti_travel_period' => ['DTI Travel Period', 'TEXT'],
        'dti_group_size' => ['DTI Group Size', 'TEXT'],
        'dti_nights' => ['DTI Nights', 'TEXT'],
        'dti_budget' => ['DTI Budget', 'TEXT'],
        'dti_cta_button' => ['DTI Button Clicked', 'TEXT'],
        'dti_cta_location' => ['DTI Button Location', 'TEXT'],
        'dti_second_quote' => ['DTI Second Quote Preference', 'TEXT'],
        'dti_special_requests' => ['DTI Special Requests', 'LARGE_TEXT'],
        'dti_quiz_answers' => ['DTI Quiz Answers', 'LARGE_TEXT'],
        'dti_enquiry_id' => ['DTI Enquiry ID', 'TEXT'],
        'dti_consent' => ['DTI SMS Consent', 'TEXT'],
        'dti_consent_version' => ['DTI Consent Version', 'TEXT'],
        'dti_consent_at' => ['DTI Consent Timestamp', 'TEXT'],
        'dti_consent_ip' => ['DTI Consent IP', 'TEXT'],
        'dti_consent_page' => ['DTI Consent Page URL', 'TEXT'],
        'ft_utm_source' => ['FT UTM Source', 'TEXT'],
        'ft_utm_medium' => ['FT UTM Medium', 'TEXT'],
        'ft_utm_campaign' => ['FT UTM Campaign', 'TEXT'],
        'ft_utm_term' => ['FT UTM Term', 'TEXT'],
        'ft_utm_content' => ['FT UTM Content', 'TEXT'],
        'ft_gclid' => ['FT GCLID', 'TEXT'],
        'ft_gbraid' => ['FT GBRAID', 'TEXT'],
        'ft_wbraid' => ['FT WBRAID', 'TEXT'],
        'ft_fbclid' => ['FT FBCLID (Meta)', 'TEXT'],
        'ft_msclkid' => ['FT MSCLKID (Bing)', 'TEXT'],
        'ft_referrer' => ['FT Referrer', 'TEXT'],
        'ft_landing_page' => ['FT Landing Page', 'TEXT'],
        'lt_utm_source' => ['LT UTM Source', 'TEXT'],
        'lt_utm_medium' => ['LT UTM Medium', 'TEXT'],
        'lt_utm_campaign' => ['LT UTM Campaign', 'TEXT'],
        'lt_utm_term' => ['LT UTM Term', 'TEXT'],
        'lt_utm_content' => ['LT UTM Content', 'TEXT'],
        'lt_gclid' => ['LT GCLID', 'TEXT'],
        'lt_gbraid' => ['LT GBRAID', 'TEXT'],
        'lt_wbraid' => ['LT WBRAID', 'TEXT'],
        'lt_fbclid' => ['LT FBCLID (Meta)', 'TEXT'],
        'lt_msclkid' => ['LT MSCLKID (Bing)', 'TEXT'],
        'lt_referrer' => ['LT Referrer', 'TEXT'],
        'lt_landing_page' => ['LT Landing Page', 'TEXT'],
    ];

    /** Private Integration Token saved in Admin > GoHighLevel (stored encrypted), if any. */
    public static function savedToken(): ?string
    {
        $stored = Setting::get('ghl_token');
        if (! $stored) {
            return null;
        }
        try {
            return Crypt::decryptString($stored);
        } catch (\Throwable) {
            return null;
        }
    }

    /** Token in use: the one saved in the admin, else GHL_API_TOKEN from .env. */
    public static function token(): ?string
    {
        return static::savedToken() ?: (config('site.ghl.token') ?: null);
    }

    /** Location ID in use: the one saved in the admin, else GHL_LOCATION_ID from .env. */
    public static function currentLocationId(): ?string
    {
        $saved = Setting::get('ghl_location_id');

        return filled($saved) ? (string) $saved : (config('site.ghl.location_id') ?: null);
    }

    public static function configured(): bool
    {
        return filled(static::token()) && filled(static::currentLocationId());
    }

    protected function http(): PendingRequest
    {
        return Http::baseUrl(rtrim(config('site.ghl.base_url'), '/'))
            ->withToken(static::token())
            ->withHeaders(['Version' => config('site.ghl.version'), 'Accept' => 'application/json'])
            ->timeout(15)
            ->throw();
    }

    protected function locationId(): string
    {
        return (string) static::currentLocationId();
    }

    /** @return array<int, array{id:string,name:string,fieldKey:string}> */
    public function listCustomFields(): array
    {
        $res = $this->http()->get('/locations/'.$this->locationId().'/customFields', ['model' => 'contact']);

        return $res->json('customFields') ?? [];
    }

    public function createCustomField(string $name, string $dataType): array
    {
        $res = $this->http()->post('/locations/'.$this->locationId().'/customFields', [
            'name' => $name,
            'dataType' => $dataType,
            'model' => 'contact',
        ]);

        return $res->json('customField') ?? $res->json();
    }

    /**
     * Idempotently ensure all FIELDS exist. Matches existing fields by name or fieldKey,
     * so running it again never creates duplicates. Returns [created[], existing[]].
     */
    public function ensureCustomFields(): array
    {
        $existing = collect($this->listCustomFields());
        $map = [];
        $created = [];
        $found = [];
        foreach (self::FIELDS as $key => [$label, $type]) {
            $match = $existing->first(fn ($f) => strcasecmp($f['name'] ?? '', $label) === 0
                || Str::endsWith($f['fieldKey'] ?? '', '.'.Str::snake(Str::lower($label))));
            if ($match) {
                $map[$key] = $match['id'];
                $found[] = $label;

                continue;
            }
            $field = $this->createCustomField($label, $type);
            $map[$key] = $field['id'] ?? null;
            $created[] = $label;
        }
        Setting::put(['ghl_field_map' => json_encode(array_filter($map))]);

        return [$created, $found];
    }

    protected function fieldMap(): array
    {
        $map = json_decode((string) setting('ghl_field_map', '{}'), true);

        return is_array($map) ? $map : [];
    }

    public function enquiryPayload(Enquiry $e): array
    {
        $ft = $e->first_touch ?? [];
        $lt = $e->latest_touch ?? [];
        $values = [
            'dti_form_name' => $e->form_name,
            'dti_tour_type' => $e->tour_type,
            'dti_package' => $e->package_name,
            'dti_package_id' => $e->package_id,
            'dti_destination' => $e->destination_country,
            'dti_travel_date' => $e->travel_date?->toDateString(),
            'dti_travel_period' => $e->travel_period,
            'dti_group_size' => $e->group_size,
            'dti_nights' => $e->nights,
            'dti_budget' => $e->budget,
            'dti_cta_button' => $e->cta_button,
            'dti_cta_location' => $e->cta_location,
            'dti_second_quote' => $e->second_quote,
            'dti_special_requests' => $e->special_requests,
            'dti_quiz_answers' => $e->quiz_answers ? collect($e->quiz_answers)->map(fn ($v, $k) => Str::headline($k).': '.$v)->implode("\n") : null,
            'dti_enquiry_id' => (string) $e->id,
            'dti_consent' => $e->consent_given ? 'Yes' : 'No',
            'dti_consent_version' => $e->consent_version,
            'dti_consent_at' => $e->consent_at?->toIso8601String(),
            'dti_consent_ip' => $e->ip_address,
            'dti_consent_page' => $e->page_url,
        ];
        foreach (['utm_source', 'utm_medium', 'utm_campaign', 'utm_term', 'utm_content', 'gclid', 'gbraid', 'wbraid', 'fbclid', 'msclkid', 'referrer', 'landing_page'] as $k) {
            $values['ft_'.$k] = $ft[$k] ?? null;
            $values['lt_'.$k] = $lt[$k] ?? null;
        }

        $map = $this->fieldMap();
        $custom = [];
        foreach ($values as $key => $value) {
            if ($value === null || $value === '') {
                continue;
            }
            $custom[] = isset($map[$key])
                ? ['id' => $map[$key], 'field_value' => (string) $value]
                : ['key' => $key, 'field_value' => (string) $value];
        }

        return array_filter([
            'locationId' => $this->locationId(),
            'firstName' => $e->first_name,
            'lastName' => $e->last_name,
            'email' => $e->email,
            'phone' => $e->phone_e164,
            'source' => 'Website: '.$e->form_name,
            'tags' => array_values(array_filter(['website enquiry', $e->tour_type ? Str::lower($e->tour_type) : null, $e->form_key === 'hero_quiz' ? 'quiz' : null, $e->ctaTag()])),
            'customFields' => $custom,
        ], fn ($v) => $v !== null);
    }

    /** Upsert by email (GHL matches on email/phone per location settings). Returns contact id. */
    public function upsertContact(array $payload): string
    {
        $res = $this->http()->post('/contacts/upsert', $payload);
        $id = $res->json('contact.id');
        if (! $id) {
            throw new \RuntimeException('GHL upsert returned no contact id: '.Str::limit($res->body(), 300));
        }

        return $id;
    }

    public function addNote(string $contactId, string $body): void
    {
        $this->http()->post('/contacts/'.$contactId.'/notes', ['body' => $body]);
    }

    public function syncEnquiry(Enquiry $e): string
    {
        $contactId = $this->upsertContact($this->enquiryPayload($e));
        $note = "Website enquiry #{$e->id} ({$e->form_name})"
            .($e->package_name ? "\nPackage: {$e->package_name}" : '')
            .($e->cta_button ? "\nButton clicked: {$e->cta_button}".($e->cta_location ? " ({$e->cta_location})" : '') : '')
            .($e->special_requests ? "\nSpecial requests: {$e->special_requests}" : '');
        try {
            $this->addNote($contactId, $note);
        } catch (RequestException) {
            // Notes are a convenience — the contact upsert is what matters.
        }

        return $contactId;
    }

    public function ping(): array
    {
        $res = $this->http()->get('/locations/'.$this->locationId());

        return $res->json('location') ?? $res->json();
    }
}
