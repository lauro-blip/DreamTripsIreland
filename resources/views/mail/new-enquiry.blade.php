<!DOCTYPE html>
<html lang="en"><body style="font-family:Arial,sans-serif;color:#222;font-size:14px">
<h2 style="color:#13331e">New website enquiry #{{ $enquiry->id }}</h2>
<table cellpadding="6" style="border-collapse:collapse">
    @foreach ([
        'Form' => $enquiry->form_name,
        'Name' => $enquiry->fullName(),
        'Email' => $enquiry->email,
        'Phone' => $enquiry->phone_e164 ?: $enquiry->phone_raw,
        'Package' => $enquiry->package_name,
        'Tour type' => $enquiry->tour_type,
        'Destination' => $enquiry->destination_country,
        'Travel date' => $enquiry->travel_date?->toFormattedDateString(),
        'Travel period' => $enquiry->travel_period,
        'Group size' => $enquiry->group_size,
        'Nights' => $enquiry->nights,
        'Budget' => $enquiry->budget,
        'Button clicked' => $enquiry->cta_button ? $enquiry->cta_button.($enquiry->cta_location ? ' ('.$enquiry->cta_location.')' : '') : null,
        'Second quote' => $enquiry->second_quote,
        'Special requests' => $enquiry->special_requests,
    ] as $label => $value)
        @if ($value)
            <tr><th align="left" style="border-bottom:1px solid #eee">{{ $label }}</th><td style="border-bottom:1px solid #eee">{{ $value }}</td></tr>
        @endif
    @endforeach
</table>
<p><a href="{{ url('/admin/enquiries/'.$enquiry->id) }}">Open in admin</a></p>
</body></html>
