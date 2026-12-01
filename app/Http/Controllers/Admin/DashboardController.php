<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Enquiry;
use App\Services\GoHighLevel;
use App\Services\GoogleSheet;
use App\Services\Recaptcha;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;
use Illuminate\View\View;

/** Admin dashboard (GoAustriaTours admin layout): KPIs, per-day chart, pipeline, breakdowns, recent enquiries, site health. */
class DashboardController extends Controller
{
    public const RANGES = [7, 30, 90];

    public function __invoke(Request $request): View
    {
        $range = in_array((int) $request->query('range'), self::RANGES, true) ? (int) $request->query('range') : 30;
        $from = now()->subDays($range - 1)->startOfDay();
        $prevFrom = $from->copy()->subDays($range);

        $cols = ['id', 'form_name', 'package_name', 'status', 'first_touch', 'latest_touch', 'created_at'];
        $cur = Enquiry::where('created_at', '>=', $from)->get($cols);
        $prev = Enquiry::where('created_at', '>=', $prevFrom)->where('created_at', '<', $from)->get(['id', 'status', 'first_touch', 'latest_touch']);

        $paid = fn (Enquiry $e) => filled(($e->latest_touch['gclid'] ?? null) ?: ($e->first_touch['gclid'] ?? null))
            || strtolower((string) (($e->latest_touch['utm_medium'] ?? null) ?: ($e->first_touch['utm_medium'] ?? ''))) === 'cpc';

        $perDay = $cur->groupBy(fn ($e) => $e->created_at->format('Y-m-d'))->map->count();
        $days = collect(range(0, $range - 1))->mapWithKeys(function ($i) use ($from, $perDay) {
            $d = $from->copy()->addDays($i);

            return [$d->format('Y-m-d') => ['label' => $d->format('D j M'), 'count' => (int) ($perDay[$d->format('Y-m-d')] ?? 0)]];
        });

        $top = fn (Collection $items, int $n = 6) => $items->filter()->countBy()->sortDesc()->take($n);
        $won = $cur->where('status', 'won')->count();
        $recaptcha = app(Recaptcha::class);

        return view('admin.dashboard', [
            'range' => $range,
            'ranges' => self::RANGES,
            'total' => $cur->count(),
            'prevTotal' => $prev->count(),
            'newCount' => Enquiry::where('status', 'new')->count(),
            'stale' => Enquiry::where('status', 'new')->where('created_at', '<', now()->subDay())->count(),
            'paidCount' => $cur->filter($paid)->count(),
            'prevPaid' => $prev->filter($paid)->count(),
            'won' => $won,
            'winRate' => $cur->count() ? round($won / $cur->count() * 100) : 0,
            'days' => $days,
            'maxDay' => max(1, $days->max('count')),
            'byForm' => $cur->countBy('form_name')->sortDesc(),
            'bySource' => $top($cur->map(fn ($e) => self::sourceLabel($e))),
            'byCampaign' => $top($cur->map(fn ($e) => ($e->latest_touch['utm_campaign'] ?? null) ?: ($e->first_touch['utm_campaign'] ?? null))),
            'byPackage' => $top($cur->pluck('package_name')),
            'statuses' => collect(Enquiry::STATUSES)->mapWithKeys(fn ($label, $s) => [$s => $cur->where('status', $s)->count()]),
            'failedSync' => Enquiry::where(fn ($q) => $q->where('ghl_status', 'failed')->orWhere('sheet_status', 'failed'))->count(),
            'checks' => [
                ['ok' => ! $recaptcha->usingTestKeys() && $recaptcha->enabled(), 'label' => 'Real reCAPTCHA keys', 'hint' => 'Google\'s public test keys are in use: fine locally, but the live site rejects forms until real keys are set.', 'route' => 'admin.trust.edit'],
                ['ok' => GoHighLevel::configured(), 'label' => 'GoHighLevel connected', 'hint' => 'Enquiries are saved here but not sent to your CRM.', 'route' => 'admin.ghl.edit'],
                ['ok' => GoogleSheet::enabled(), 'label' => 'Google Sheet log connected', 'hint' => 'Enquiries are not being added to the sheet.', 'route' => 'admin.sheets.edit'],
                ['ok' => filled(setting('gtm_id')), 'label' => 'Google Tag Manager ID set', 'hint' => 'Conversion events (enquiry_submit, generate_lead) are not being sent.', 'route' => 'admin.trust.edit'],
                ['ok' => filled(setting('notify_emails')), 'label' => 'Notification email set', 'hint' => 'Nobody is emailed when an enquiry arrives.', 'route' => 'admin.settings.edit'],
                ['ok' => setting('legal_company_name') !== 'Dream Trips Ireland' || filled(setting('legal_company_confirmed')), 'label' => 'Legal company name confirmed', 'hint' => 'The consent text uses the placeholder "Dream Trips Ireland".', 'route' => 'admin.settings.edit'],
            ],
            'recent' => Enquiry::latest('id')->take(8)->get(),
        ]);
    }

    /** "google / cpc", "facebook", "google / cpc" for click ids, the referring site, or "direct": latest touch first. */
    public static function sourceLabel(Enquiry $e): string
    {
        $first = array_filter($e->first_touch ?? []);
        $last = array_filter($e->latest_touch ?? []);
        $get = fn ($k) => ($last[$k] ?? null) ?: ($first[$k] ?? null);

        if ($src = $get('utm_source')) {
            return strtolower($src).(($m = $get('utm_medium')) ? ' / '.strtolower($m) : '');
        }
        if ($get('gclid') || $get('gbraid') || $get('wbraid')) {
            return 'google / cpc';
        }
        if ($ref = $get('referrer')) {
            return preg_replace('/^www\./', '', (string) parse_url($ref, PHP_URL_HOST) ?: $ref);
        }

        return 'direct';
    }
}
