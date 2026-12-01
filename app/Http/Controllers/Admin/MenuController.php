<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Setting;
use App\Support\Menus;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

/** Admin > Menus (from the GoAustriaTours admin): header menu, dropdown panels, mobile menu, footer links, button texts. */
class MenuController extends Controller
{
    public function edit(): View
    {
        $nav = json_decode((string) old('nav_json', ''), true) ?: Menus::get();

        return view('admin.menus', [
            'nav' => $nav,
            'panels' => Menus::PANELS,
            'choices' => Menus::linkChoices(),
            'images' => \App\Models\Media::latest()->limit(200)->get(['path', 'alt'])->map(fn ($m) => ['path' => $m->path, 'label' => $m->alt])->all(),
        ]);
    }

    public function update(Request $request): RedirectResponse
    {
        $request->validate(['nav_json' => ['required', 'string', 'max:100000']]);
        $nav = Menus::clean((array) json_decode($request->input('nav_json'), true));
        Setting::put(['menu_nav' => json_encode($nav, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE)]);
        Menus::forget();

        return redirect()->route('admin.menus.edit')->with('status', 'Menus saved.');
    }

    public function reset(): RedirectResponse
    {
        Setting::put(['menu_nav' => null]);
        Menus::forget();

        return redirect()->route('admin.menus.edit')->with('status', 'Menus reset to the original site.');
    }
}
