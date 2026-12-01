<?php

namespace App\Http\Controllers;

use App\Http\Requests\EnquiryRequest;
use App\Services\EnquiryService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;

class EnquiryController extends Controller
{
    public function store(EnquiryRequest $request, EnquiryService $service): JsonResponse|RedirectResponse
    {
        $enquiry = $service->create($request->validated(), $request);

        // One-time token lets the Thank You page fire the conversion event exactly once.
        session()->flash('enquiry_submitted', [
            'id' => $enquiry->id,
            'form' => $enquiry->form_key,
            'form_name' => $enquiry->form_name,
            'package' => $enquiry->package_name,
            'tour_type' => $enquiry->tour_type,
        ]);

        $redirect = url('/thank-you/');

        return $request->expectsJson()
            ? response()->json(['ok' => true, 'redirect' => $redirect])
            : redirect()->to($redirect);
    }
}
