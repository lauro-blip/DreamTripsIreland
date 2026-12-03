<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Setting;
use App\Services\GoHighLevel;
use App\Services\ImageService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

/**
 * Admin > Settings (GoAustriaTours admin structure: grouped fields, one save). TrustController reuses this with
 * the trust & tracking groups. group => [key => [label, type]]; a group title "Name (hint)" shows the hint below it.
 */
class SettingsController extends Controller
{
    public const GROUPS = [
        'Brand (name, legal name and footer)' => [
            'brand_name' => ['Brand name', 'text'],
            'legal_company_name' => ['Legal company name (used in the SMS / Terms consent text on every form)', 'text'],
            'logo' => ['Footer logo', 'image'],
            'footer_blurb' => ['Footer text', 'textarea'],
            'copyright' => ['Copyright line ({year} = current year)', 'text'],
        ],
        'Maintenance mode (take the public site offline while you work on it)' => [
            'maintenance_mode' => ['Maintenance mode', 'select'],
            'maintenance_message' => ['Message shown to visitors (optional)', 'textarea'],
        ],
        'Enquiries (who is told about new enquiries)' => [
            'notify_emails' => ['Staff notification emails (comma separated)', 'text'],
        ],
        'SEO (used where a page has no own SEO title or description)' => [
            'default_seo_title' => ['Default SEO title', 'text'],
            'default_meta_description' => ['Default meta description', 'textarea'],
            'default_og_image' => ['Default social sharing image', 'image'],
        ],
        'Downloads (the "Download our free travel magazines" buttons)' => [
            'magazine_pdf' => ['Travel magazine PDF path (blank = the buttons open the enquiry form)', 'text'],
        ],
    ];

    /** Required keys (the site cannot work without them). */
    protected const REQUIRED = ['brand_name', 'legal_company_name', 'phone', 'email', 'address'];

    protected function groups(): array
    {
        return self::GROUPS;
    }

    protected function page(): array
    {
        return ['title' => 'Settings', 'heading' => 'Site settings', 'action' => route('admin.settings.update'), 'ghl' => true];
    }

    public function edit(): View
    {
        $keys = collect($this->groups())->flatMap(fn ($g) => array_keys($g));

        return view('admin.settings', [
            'groups' => $this->groups(),
            'values' => $keys->mapWithKeys(fn ($k) => [$k => setting($k)])->all(),
            'ghlOn' => GoHighLevel::configured(),
            'page' => $this->page(),
        ]);
    }

    public function update(Request $request, ImageService $images): RedirectResponse
    {
        $rules = [];
        foreach ($this->groups() as $keys) {
            foreach ($keys as $key => [, $type]) {
                $rules[$key] = $type === 'image'
                    ? ['nullable', 'file', 'image', 'mimes:jpg,jpeg,png,webp', 'max:10240']
                    : [in_array($key, self::REQUIRED, true) ? 'required' : 'nullable', 'string', 'max:2000'];
            }
        }
        foreach (array_keys($rules) as $key) {
            if (str_ends_with($key, '_url')) {
                $rules[$key] = ['nullable', 'url:http,https', 'max:500'];
            }
        }
        $special = [
            'gtm_id' => ['nullable', 'regex:/^GTM-[A-Z0-9]{4,10}$/'],
            'clarity_id' => ['nullable', 'regex:/^[a-z0-9]{6,20}$/'],
            'google_ads_id' => ['nullable', 'regex:/^AW-[0-9]{6,14}$/'],
            'google_ads_conversion_label' => ['nullable', 'regex:/^[A-Za-z0-9_-]{6,40}$/'],
            'meta_pixel_id' => ['nullable', 'regex:/^[0-9]{8,20}$/'],
            'email' => ['required', 'email', 'max:190'],
            'google_rating' => ['nullable', 'numeric', 'between:0,5'],
            'google_review_count' => ['nullable', 'integer', 'min:0'],
        ];
        foreach ($special as $key => $r) {
            if (array_key_exists($key, $rules)) {
                $rules[$key] = $r;
            }
        }
        if (array_key_exists('notify_emails', $rules)) {
            $rules['notify_emails'] = ['nullable', 'string', 'max:1000', function ($attr, $value, $fail) {
                foreach (array_filter(array_map('trim', explode(',', (string) $value))) as $email) {
                    if (! filter_var($email, FILTER_VALIDATE_EMAIL)) {
                        $fail("\"$email\" is not a valid email address.");
                    }
                }
            }];
        }
        $request->validate($rules, [
            'gtm_id.regex' => 'GTM IDs look like GTM-ABC1234.',
            'clarity_id.regex' => 'The Clarity project ID is lowercase letters and numbers only (6 to 20 characters).',
            'google_ads_id.regex' => 'The Google Ads tag ID looks like AW-123456789.',
            'google_ads_conversion_label.regex' => 'Paste only the label, for example AbC-D_efG (without the AW id and slash).',
            'meta_pixel_id.regex' => 'The Meta Pixel ID is digits only.',
        ]);

        $save = [];
        foreach ($this->groups() as $keys) {
            foreach ($keys as $key => [, $type]) {
                if ($type === 'image') {
                    if ($request->boolean($key.'_remove')) {
                        $save[$key] = null;
                    } elseif ($request->hasFile($key)) {
                        $save[$key] = $images->store($request->file($key), setting('brand_name', 'Dream Trips Ireland').' '.strtolower(strtok($this->label($key), '(')), $request->user('admin')?->id)->path;
                    }
                } elseif ($type === 'password' && blank($request->input($key))) {
                    continue; // keep the stored secret when the field is left blank
                } else {
                    $save[$key] = strip_tags((string) $request->input($key)) ?: null;
                }
            }
        }
        Setting::put($save);

        return back()->with('status', $this->page()['title'].' saved.');
    }

    private function label(string $key): string
    {
        foreach ($this->groups() as $keys) {
            if (isset($keys[$key])) {
                return $keys[$key][0];
            }
        }

        return $key;
    }
}
