<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Enquiry;
use App\Models\Package;
use App\Services\GoHighLevel;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function __invoke(): View
    {
        return view('admin.dashboard', [
            'thisWeek' => Enquiry::where('created_at', '>=', now()->startOfWeek())->count(),
            'newCount' => Enquiry::where('status', 'new')->count(),
            'unactioned' => Enquiry::whereNull('actioned_at')->where('created_at', '<=', now()->subDay())->count(),
            'ghlFailed' => Enquiry::where('ghl_status', 'failed')->count(),
            'recent' => Enquiry::latest()->limit(10)->get(),
            'packages' => Package::count(),
            'ghlConfigured' => GoHighLevel::configured(),
            'recaptchaTestKeys' => app(\App\Services\Recaptcha::class)->usingTestKeys(),
        ]);
    }
}
