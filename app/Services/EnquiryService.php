<?php

namespace App\Services;

use App\Http\Middleware\CaptureAttribution;
use App\Jobs\SyncEnquiryToGhl;
use App\Mail\NewEnquiryNotification;
use App\Models\Enquiry;
use App\Models\Package;
use App\Support\Consent;
use App\Support\Phone;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;

/** Single entry point for saving any enquiry form submission. */
class EnquiryService
{
    public function create(array $data, Request $request): Enquiry
    {
        $form = config('forms.forms.'.$data['form_key']);
        $package = ! empty($data['package_id']) ? Package::find($data['package_id']) : null;

        $quiz = array_filter($data['quiz'] ?? [], fn ($v) => $v !== null && $v !== '');
        if ($data['form_key'] === 'hero_quiz') {
            $quiz = array_merge(array_filter([
                'destination_country' => $data['destination_country'] ?? null,
                'travel_period' => $data['travel_period'] ?? null,
                'tour_type' => $data['tour_type'] ?? null,
                'travel_date' => $data['travel_date'] ?? null,
                'group_size' => $data['group_size'] ?? null,
            ]), $quiz);
        }

        $enquiry = Enquiry::create([
            'form_key' => $data['form_key'],
            'form_name' => $form['name'] ?? $data['form_key'],
            'status' => 'new',
            'first_name' => $data['first_name'],
            'last_name' => $data['last_name'] ?? null,
            'email' => $data['email'],
            'phone_country_code' => $data['phone_country'] ?? null,
            'phone_raw' => $data['phone'] ?? null,
            'phone_e164' => Phone::toE164($data['phone'] ?? null, $data['phone_country'] ?? null),
            'travel_date' => $data['travel_date'] ?? null,
            'group_size' => $data['group_size'] ?? null,
            'tour_type' => $data['tour_type'] ?? ($form['tour_type'] ?? null),
            'travel_period' => $data['travel_period'] ?? null,
            'destination_country' => $data['destination_country'] ?? null,
            'nights' => $data['nights'] ?? null,
            'budget' => $data['budget'] ?? null,
            'cta_button' => $data['cta_button'] ?? null,
            'cta_location' => $data['cta_location'] ?? null,
            'second_quote' => $data['second_quote'] ?? null,
            'special_requests' => $data['special_requests'] ?? null,
            'quiz_answers' => $quiz ?: null,
            'package_id' => $package?->id,
            'package_name' => $package?->title,
            'consent_given' => true,
            'consent_text' => Consent::text(),
            'consent_version' => Consent::version(),
            'consent_at' => now(),
            'ip_address' => $request->ip(),
            'user_agent' => mb_substr((string) $request->userAgent(), 0, 1000),
            'page_url' => mb_substr($data['page_url'] ?? (string) $request->headers->get('referer', ''), 0, 1000),
            'first_touch' => CaptureAttribution::read($request, 'dti_ft'),
            'latest_touch' => CaptureAttribution::read($request, 'dti_lt'),
            'ghl_status' => GoHighLevel::configured() ? 'pending' : 'skipped',
            'sheet_status' => \App\Services\GoogleSheet::enabled() ? 'pending' : 'skipped',
        ]);

        // CRM sync is queued and must never block or break the submission.
        if (GoHighLevel::configured()) {
            try {
                SyncEnquiryToGhl::dispatch($enquiry->id);
            } catch (\Throwable $e) {
                Log::error('Could not dispatch GHL sync', ['enquiry' => $enquiry->id, 'error' => $e->getMessage()]);
            }
        }

        // Google Sheet log (Admin > Google Sheet): same rule, never blocks the visitor.
        if (\App\Services\GoogleSheet::enabled()) {
            try {
                \App\Jobs\SyncEnquiryToSheet::dispatch($enquiry->id);
            } catch (\Throwable $e) {
                Log::error('Could not dispatch Google Sheet sync', ['enquiry' => $enquiry->id, 'error' => $e->getMessage()]);
            }
        }

        $this->notify($enquiry);

        return $enquiry;
    }

    private function notify(Enquiry $enquiry): void
    {
        $to = array_filter(array_map('trim', explode(',', (string) setting('notify_emails'))));
        if (! $to) {
            return;
        }
        try {
            Mail::to($to)->send(new NewEnquiryNotification($enquiry));
        } catch (\Throwable $e) {
            Log::error('Enquiry notification email failed', ['enquiry' => $enquiry->id, 'error' => $e->getMessage()]);
        }
    }
}
