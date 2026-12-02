<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Jobs\SyncEnquiryToGhl;
use App\Models\Enquiry;
use App\Services\GoHighLevel;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

class EnquiryAdminController extends Controller
{
    protected function filtered(Request $request): Builder
    {
        $q = Enquiry::query()->with('package');
        if ($s = trim((string) $request->query('q'))) {
            $q->where(fn ($w) => $w->where('first_name', 'like', "%$s%")->orWhere('last_name', 'like', "%$s%")
                ->orWhere('email', 'like', "%$s%")->orWhere('phone_e164', 'like', "%$s%")->orWhere('package_name', 'like', "%$s%"));
        }
        if ($request->query('sync') === 'failed') {
            $q->where(fn ($w) => $w->where('ghl_status', 'failed')->orWhere('sheet_status', 'failed'));
        }
        if ($src = trim((string) $request->query('source'))) {
            $q->where(fn ($w) => $w->where('latest_touch->utm_source', $src)->orWhere('first_touch->utm_source', $src));
        }
        foreach (['status', 'form_key', 'ghl_status', 'tour_type'] as $f) {
            if ($request->filled($f)) {
                $q->where($f, $request->query($f));
            }
        }
        if ($request->filled('from')) {
            $q->whereDate('created_at', '>=', $request->date('from'));
        }
        if ($request->filled('to')) {
            $q->whereDate('created_at', '<=', $request->date('to'));
        }

        return $q->latest();
    }

    public function index(Request $request): View
    {
        return view('admin.enquiries.index', [
            'enquiries' => $this->filtered($request)->paginate(30)->withQueryString(),
            'forms' => collect(config('forms.forms'))->map(fn ($f) => $f['name'])->all(),
        ]);
    }

    public function show(Enquiry $enquiry): View
    {
        $enquiry->load('notes.author', 'package');

        return view('admin.enquiries.show', ['e' => $enquiry]);
    }

    public function update(Request $request, Enquiry $enquiry): RedirectResponse
    {
        $data = $request->validate(['status' => ['required', Rule::in(array_keys(Enquiry::STATUSES))]]);
        $enquiry->status = $data['status'];
        if ($data['status'] !== 'new' && ! $enquiry->actioned_at) {
            $enquiry->actioned_at = now();
        }
        $enquiry->save();

        return back()->with('status', 'Status updated.');
    }

    public function note(Request $request, Enquiry $enquiry): RedirectResponse
    {
        $data = $request->validate(['body' => ['required', 'string', 'max:5000']]);
        $enquiry->notes()->create(['body' => $data['body'], 'admin_user_id' => $request->user('admin')->id]);

        return back()->with('status', 'Note added.');
    }

    public function retryGhl(Enquiry $enquiry): RedirectResponse
    {
        if (! GoHighLevel::configured()) {
            return back()->with('error', 'GoHighLevel is not configured (GHL_API_TOKEN / GHL_LOCATION_ID in .env).');
        }
        $enquiry->update(['ghl_status' => 'pending', 'ghl_error' => null]);
        SyncEnquiryToGhl::dispatch($enquiry->id);

        return back()->with('status', 'GoHighLevel sync queued.');
    }

    public function retrySheet(Enquiry $enquiry): RedirectResponse
    {
        if (! \App\Services\GoogleSheet::enabled()) {
            return back()->with('error', 'The Google Sheet log is not connected (Admin > Google Sheet).');
        }
        $enquiry->update(['sheet_status' => 'pending', 'sheet_error' => null]);
        \App\Jobs\SyncEnquiryToSheet::dispatch($enquiry->id);

        return back()->with('status', 'Sent to the Google Sheet again.');
    }

    public function destroy(Enquiry $enquiry): RedirectResponse
    {
        $enquiry->delete();

        return redirect()->route('admin.enquiries.index')->with('status', 'Enquiry deleted.');
    }

    public function export(Request $request): StreamedResponse
    {
        $cols = ['id', 'created_at', 'status', 'form_name', 'first_name', 'last_name', 'email', 'phone_e164', 'tour_type', 'destination_country',
            'travel_date', 'travel_period', 'group_size', 'nights', 'budget', 'cta_button', 'cta_location', 'second_quote', 'package_name', 'special_requests',
            'consent_given', 'consent_version', 'consent_at', 'ip_address', 'page_url', 'ghl_status'];
        $attr = ['utm_source', 'utm_medium', 'utm_campaign', 'utm_term', 'utm_content', 'gclid', 'gbraid', 'wbraid', 'fbclid', 'msclkid', 'referrer', 'landing_page'];
        $query = $this->filtered($request);

        return response()->streamDownload(function () use ($query, $cols, $attr) {
            $out = fopen('php://output', 'w');
            fwrite($out, "\xEF\xBB\xBF");
            fputcsv($out, [...$cols, ...array_map(fn ($a) => 'ft_'.$a, $attr), ...array_map(fn ($a) => 'lt_'.$a, $attr), 'quiz_answers']);
            $query->chunk(500, function ($rows) use ($out, $cols, $attr) {
                foreach ($rows as $e) {
                    $row = array_map(fn ($c) => $this->csvSafe($e->{$c} instanceof \DateTimeInterface ? $e->{$c}->format('Y-m-d H:i') : $e->{$c}), $cols);
                    foreach (['first_touch', 'latest_touch'] as $t) {
                        foreach ($attr as $a) {
                            $row[] = $this->csvSafe($e->{$t}[$a] ?? '');
                        }
                    }
                    $row[] = $this->csvSafe($e->quiz_answers ? json_encode($e->quiz_answers) : '');
                    fputcsv($out, $row);
                }
            });
            fclose($out);
        }, 'enquiries-'.now()->format('Y-m-d').'.csv', ['Content-Type' => 'text/csv; charset=UTF-8']);
    }

    /** Neutralise spreadsheet formula injection. */
    protected function csvSafe(mixed $v): string
    {
        $v = (string) ($v ?? '');

        return preg_match('/^[=+\-@\t\r]/', $v) ? "'".$v : $v;
    }
}
