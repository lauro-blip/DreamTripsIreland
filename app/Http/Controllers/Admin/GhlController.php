<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Enquiry;
use App\Services\GoHighLevel;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;
use Throwable;

/**
 * Admin > GoHighLevel (layout from the GoAustriaTours admin). Unlike that admin, the token and Location ID are NOT
 * editable here: this site's brief keeps CRM credentials only in the server .env file. This screen shows the status,
 * tests the connection (read-only), checks the custom fields and can create the missing ones.
 */
class GhlController extends Controller
{
    public function edit(): View
    {
        $loc = (string) config('site.ghl.location_id');

        return view('admin.ghl', [
            'on' => GoHighLevel::configured(),
            'locationHint' => $loc ? substr($loc, 0, 4).str_repeat('•', max(0, strlen($loc) - 8)).substr($loc, -4) : null,
            'tokenSet' => filled(config('site.ghl.token')),
            'fields' => GoHighLevel::FIELDS,
            'mapped' => array_keys(json_decode((string) setting('ghl_field_map', '{}'), true) ?: []),
            'failed' => Enquiry::where('ghl_status', 'failed')->count(),
            'synced' => Enquiry::where('ghl_status', 'synced')->count(),
        ]);
    }

    /** Read-only check: reads the location and its custom fields. Creates nothing. */
    public function test(GoHighLevel $ghl): RedirectResponse
    {
        if (! GoHighLevel::configured()) {
            return back()->withErrors(['ghl' => 'Set GHL_API_TOKEN and GHL_LOCATION_ID in the server .env file first.']);
        }
        try {
            $loc = $ghl->ping();
            $existing = collect($ghl->listCustomFields())->pluck('name')->map(fn ($n) => mb_strtolower((string) $n))->all();
        } catch (Throwable $e) {
            return back()->withErrors(['ghl' => 'GoHighLevel rejected the connection: '.$e->getMessage()]);
        }
        $missing = collect(GoHighLevel::FIELDS)->reject(fn ($f) => in_array(mb_strtolower($f[0]), $existing, true))->count();
        $note = $missing ? " {$missing} expected custom fields are missing: use \"Create missing fields\" below." : ' All expected custom fields exist.';

        return back()->with('status', 'Connected to "'.($loc['name'] ?? 'your location').'". Found '.count($existing).' custom fields.'.$note);
    }

    /** Same as `php artisan ghl:setup`: creates missing custom fields (idempotent) and stores their IDs. */
    public function setup(GoHighLevel $ghl): RedirectResponse
    {
        if (! GoHighLevel::configured()) {
            return back()->withErrors(['ghl' => 'Set GHL_API_TOKEN and GHL_LOCATION_ID in the server .env file first.']);
        }
        try {
            [$created, $found] = $ghl->ensureCustomFields();
        } catch (Throwable $e) {
            return back()->withErrors(['ghl' => 'Could not create the fields: '.$e->getMessage()]);
        }

        return back()->with('status', count($created).' fields created, '.count($found).' already existed.');
    }
}
