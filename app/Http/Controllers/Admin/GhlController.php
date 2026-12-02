<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Enquiry;
use App\Models\Setting;
use App\Services\GoHighLevel;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Crypt;
use Illuminate\View\View;
use Throwable;

/**
 * Admin > GoHighLevel. The Private Integration Token (stored encrypted, never shown again) and the Location ID can be
 * saved here; values saved here override GHL_API_TOKEN / GHL_LOCATION_ID in .env. Also tests the connection (read-only),
 * checks the custom fields and can create the missing ones.
 */
class GhlController extends Controller
{
    public function edit(): View
    {
        $savedToken = GoHighLevel::savedToken();

        return view('admin.ghl', [
            'on' => GoHighLevel::configured(),
            'locationId' => (string) Setting::get('ghl_location_id', ''),
            'locationFromEnv' => filled(config('site.ghl.location_id')),
            'tokenHint' => $savedToken ? '...'.substr($savedToken, -4) : null,
            'tokenFromEnv' => filled(config('site.ghl.token')),
            'hasSaved' => filled(Setting::get('ghl_location_id')) || filled(Setting::get('ghl_token')),
            'fields' => GoHighLevel::FIELDS,
            'mapped' => array_keys(json_decode((string) setting('ghl_field_map', '{}'), true) ?: []),
            'failed' => Enquiry::where('ghl_status', 'failed')->count(),
            'synced' => Enquiry::where('ghl_status', 'synced')->count(),
        ]);
    }

    /** Saves the Location ID and/or token (the token only when a new one is typed); "clear" removes the saved values. */
    public function update(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'ghl_location_id' => ['nullable', 'string', 'regex:/^[A-Za-z0-9]{10,40}$/'],
            'ghl_token' => ['nullable', 'string', 'min:20', 'max:400', 'regex:/^\S+$/'],
        ], [
            'ghl_location_id.regex' => 'The Location ID is letters and numbers only (10 to 40 characters), for example 8VhGLxxxxxxxxxxxxxx. Find it under Settings, Business Profile in GoHighLevel.',
            'ghl_token.regex' => 'The token must not contain spaces.',
            'ghl_token.min' => 'That looks too short for a Private Integration Token.',
        ]);

        $before = GoHighLevel::currentLocationId();

        if ($request->boolean('clear')) {
            Setting::put(['ghl_location_id' => null, 'ghl_token' => null]);
            $message = 'Saved GoHighLevel values removed. The .env values (if any) are used again.';
        } else {
            Setting::put(['ghl_location_id' => filled($data['ghl_location_id'] ?? null) ? $data['ghl_location_id'] : null]);
            if (filled($data['ghl_token'] ?? null)) {
                Setting::put(['ghl_token' => Crypt::encryptString($data['ghl_token'])]);
            }
            $message = 'GoHighLevel connection saved. Use "Test connection" to check it.';
        }

        // custom field IDs belong to one location: forget them when the location changes so "Create missing fields" re-checks
        if (GoHighLevel::currentLocationId() !== $before) {
            Setting::put(['ghl_field_map' => null]);
        }

        return back()->with('status', $message);
    }

    /** Read-only check: reads the location and its custom fields. Creates nothing. */
    public function test(GoHighLevel $ghl): RedirectResponse
    {
        if (! GoHighLevel::configured()) {
            return back()->withErrors(['ghl' => 'Save the Private Integration Token and Location ID above first.']);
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
            return back()->withErrors(['ghl' => 'Save the Private Integration Token and Location ID above first.']);
        }
        try {
            [$created, $found] = $ghl->ensureCustomFields();
        } catch (Throwable $e) {
            return back()->withErrors(['ghl' => 'Could not create the fields: '.$e->getMessage()]);
        }

        return back()->with('status', count($created).' fields created, '.count($found).' already existed.');
    }
}
