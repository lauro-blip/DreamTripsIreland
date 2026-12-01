<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Setting;
use App\Services\GoHighLevel;
use App\Services\ImageService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class SettingsController extends Controller
{
    /** key => [label, type, rules, group] */
    public const FIELDS = [
        'brand_name' => ['Brand name', 'text', 'required|string|max:120', 'Brand'],
        'legal_company_name' => ['Legal company name (used in the SMS/Terms consent text)', 'text', 'required|string|max:190', 'Brand'],
        'logo' => ['Footer logo', 'image', 'nullable|string|max:255', 'Brand'],
        'phone' => ['Phone (display)', 'text', 'required|string|max:40', 'Contact'],
        'email' => ['Email', 'text', 'required|email|max:190', 'Contact'],
        'address' => ['Address', 'text', 'required|string|max:255', 'Contact'],
        'facebook_url' => ['Facebook URL', 'text', 'nullable|url|max:255', 'Contact'],
        'instagram_url' => ['Instagram URL', 'text', 'nullable|url|max:255', 'Contact'],
        'notify_emails' => ['Send new-enquiry emails to (comma separated)', 'text', 'nullable|string|max:500', 'Enquiries'],
        'footer_blurb' => ['Footer text', 'textarea', 'nullable|string|max:1000', 'Footer'],
        'copyright' => ['Copyright line ({year} = current year)', 'text', 'nullable|string|max:190', 'Footer'],
        'review_summary' => ['Review summary line', 'text', 'nullable|string|max:120', 'Reviews'],
        'google_rating' => ['Google rating', 'text', 'nullable|string|max:10', 'Reviews'],
        'google_review_count' => ['Google review count', 'text', 'nullable|string|max:10', 'Reviews'],
        'gtm_id' => ['Google Tag Manager ID (GTM-XXXXXXX)', 'text', 'nullable|regex:/^GTM-[A-Z0-9]{4,10}$/', 'Tracking'],
        'recaptcha_site_key' => ['reCAPTCHA v2 site key', 'text', 'nullable|string|max:120', 'Tracking'],
        'recaptcha_secret_key' => ['reCAPTCHA v2 secret key', 'password', 'nullable|string|max:120', 'Tracking'],
        'default_seo_title' => ['Default SEO title', 'text', 'nullable|string|max:190', 'SEO'],
        'default_meta_description' => ['Default meta description', 'textarea', 'nullable|string|max:300', 'SEO'],
        'default_og_image' => ['Default social sharing image', 'image', 'nullable|string|max:255', 'SEO'],
        'magazine_pdf' => ['Travel magazine PDF path (Download button)', 'text', 'nullable|string|max:255', 'Downloads'],
    ];

    public function edit(): View
    {
        return view('admin.settings', ['fields' => self::FIELDS, 'ghl' => GoHighLevel::configured()]);
    }

    public function update(Request $request, ImageService $images): RedirectResponse
    {
        $rules = collect(self::FIELDS)->map(fn ($f) => $f[2])->all();
        foreach (self::FIELDS as $key => $f) {
            if ($f[1] === 'image') {
                $rules[$key.'_upload'] = 'nullable|file|image|mimes:jpg,jpeg,png,webp|max:10240';
            }
        }
        $data = $request->validate($rules);
        foreach (self::FIELDS as $key => $f) {
            if ($f[1] === 'image' && $request->hasFile($key.'_upload')) {
                $data[$key] = $images->store($request->file($key.'_upload'), $data['brand_name'].' '.$f[0], $request->user('admin')->id)->path;
            }
            // leave secrets untouched when the field is submitted empty
            if ($f[1] === 'password' && blank($data[$key] ?? null)) {
                unset($data[$key]);
            }
        }
        Setting::put(collect($data)->only(array_keys(self::FIELDS))->all());

        return back()->with('status', 'Settings saved.');
    }

    public function testGhl(GoHighLevel $ghl): RedirectResponse
    {
        if (! GoHighLevel::configured()) {
            return back()->with('error', 'Set GHL_API_TOKEN and GHL_LOCATION_ID in .env first.');
        }
        try {
            $loc = $ghl->ping();

            return back()->with('status', 'Connected to GoHighLevel location: '.($loc['name'] ?? 'OK'));
        } catch (\Throwable $e) {
            return back()->with('error', 'GoHighLevel connection failed: '.$e->getMessage());
        }
    }
}
