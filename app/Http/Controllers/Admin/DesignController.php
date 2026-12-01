<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Setting;
use App\Support\Design;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

/** Admin > Design (from the GoAustriaTours admin): colours, fonts, buttons. Preview before saving; reset to the brand. */
class DesignController extends Controller
{
    public function edit(): View
    {
        // Coming back from a preview: load the previewed values into the form (not saved yet) and stop previewing.
        $preview = session()->pull('design_preview');
        if (is_array($preview)) {
            session()->now('status', 'Your previewed design is loaded below. Save it to publish, or change it further.');
        }

        return view('admin.design', [
            'design' => is_array($preview) ? Design::clean($preview) : Design::current(),
            'defaults' => Design::DEFAULTS,
            'presets' => Design::PRESETS,
        ]);
    }

    public function update(Request $request): RedirectResponse
    {
        $d = Design::clean($this->input($request));
        // Store only what differs from the brand, so later brand updates still reach untouched values.
        Setting::put(collect($d)->mapWithKeys(fn ($v, $k) => ['design_'.$k => $v === Design::DEFAULTS[$k] ? null : $v])->all());
        session()->forget('design_preview');

        return redirect()->route('admin.design.edit')->with('status', Design::isDefault($d) ? 'Design saved (brand defaults).' : 'Design saved. The site now uses it.');
    }

    /** Shows the unsaved design on the site to this admin only (session), then they come back here to save or discard. */
    public function preview(Request $request): RedirectResponse
    {
        session(['design_preview' => Design::clean($this->input($request))]);

        return redirect(u('/'));
    }

    public function reset(): RedirectResponse
    {
        Setting::put(collect(Design::DEFAULTS)->mapWithKeys(fn ($v, $k) => ['design_'.$k => null])->all());
        session()->forget('design_preview');

        return redirect()->route('admin.design.edit')->with('status', 'Design reset to the Dream Trips Ireland brand.');
    }

    private function input(Request $request): array
    {
        $request->validate(collect(Design::COLORS)->mapWithKeys(fn ($v, $k) => [$k => ['required', 'regex:/^#[0-9a-fA-F]{6}$/']])->all(), [
            'regex' => 'Colours must be a hex value like #11311c.',
        ]);

        return $request->only(array_keys(Design::DEFAULTS));
    }
}
