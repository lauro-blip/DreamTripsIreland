@extends('admin.layout')
@section('title', 'Enquiries')
@section('content')
<div class="a-top">
    <h1>Enquiries <small style="font-weight:400;color:var(--a-muted)">({{ $enquiries->total() }})</small></h1>
    <a class="a-btn a-btn--ghost" href="{{ route('admin.enquiries.export', request()->query()) }}">Export CSV</a>
</div>

<form class="a-filters a-panel" method="get" role="search">
    <label>Search<input type="search" name="q" value="{{ request('q') }}" placeholder="Name, email, phone, package"></label>
    <label>Status
        <select name="status"><option value="">All</option>
            @foreach (\App\Models\Enquiry::STATUSES as $k => $v)<option value="{{ $k }}" @selected(request('status') === $k)>{{ $v }}</option>@endforeach
        </select>
    </label>
    <label>Form
        <select name="form_key"><option value="">All</option>
            @foreach ($forms as $k => $v)<option value="{{ $k }}" @selected(request('form_key') === $k)>{{ $v }}</option>@endforeach
        </select>
    </label>
    <label>CRM sync
        <select name="ghl_status"><option value="">All</option>
            @foreach (['pending', 'synced', 'failed', 'skipped'] as $s)<option value="{{ $s }}" @selected(request('ghl_status') === $s)>{{ ucfirst($s) }}</option>@endforeach
        </select>
    </label>
    <label>From<input type="date" name="from" value="{{ request('from') }}"></label>
    <label>To<input type="date" name="to" value="{{ request('to') }}"></label>
    <button class="a-btn">Filter</button>
    @if (request()->hasAny(['q', 'status', 'form_key', 'ghl_status', 'from', 'to']))<a href="{{ route('admin.enquiries.index') }}">Clear</a>@endif
</form>

@include('admin.enquiries._table')
<div class="a-pager">{{ $enquiries->links() }}</div>
@endsection
