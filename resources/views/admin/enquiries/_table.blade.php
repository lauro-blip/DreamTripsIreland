<div class="a-table-wrap">
<table class="a-table">
    <thead><tr><th>Received</th><th>Name</th><th>Contact</th><th>Form</th><th>Interest</th><th>Status</th><th>CRM</th></tr></thead>
    <tbody>
    @forelse ($enquiries as $e)
        <tr>
            <td style="white-space:nowrap">{{ $e->created_at->timezone(config('app.timezone'))->format('j M Y, H:i') }}</td>
            <td><a href="{{ route('admin.enquiries.show', $e) }}">{{ trim($e->first_name.' '.$e->last_name) }}</a></td>
            <td>{{ $e->email }}<br><small>{{ $e->phone_e164 }}</small></td>
            <td>{{ $e->form_name }}</td>
            <td>{{ $e->package_name ?: $e->tour_type }}</td>
            <td><span class="a-badge a-badge--{{ $e->status }}">{{ \App\Models\Enquiry::STATUSES[$e->status] ?? $e->status }}</span></td>
            <td><span class="a-badge a-badge--{{ $e->ghl_status }}">{{ ucfirst($e->ghl_status) }}</span></td>
        </tr>
    @empty
        <tr><td colspan="7">No enquiries yet.</td></tr>
    @endforelse
    </tbody>
</table>
</div>
