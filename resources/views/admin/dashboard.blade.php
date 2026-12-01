@extends('admin.layout')
@section('title', 'Dashboard')
@section('content')
<div class="a-top"><h1>Dashboard</h1></div>

@if ($recaptchaTestKeys)
    <div class="a-flash a-flash--error" role="note">reCAPTCHA is using Google's <strong>test keys</strong>, which accept everyone. Fine for local testing; on the live site forms are rejected until real v2 checkbox keys are set in Site settings or <code>.env</code>.</div>
@endif

@unless ($ghlConfigured)
    <div class="a-flash a-flash--error" role="note">GoHighLevel is not connected yet — enquiries are saved here and emailed, but not sent to the CRM. Add <code>GHL_API_TOKEN</code> and <code>GHL_LOCATION_ID</code> to <code>.env</code>, then run <code>php artisan ghl:setup</code>.</div>
@endunless

<div class="a-grid" style="margin-bottom:1.25rem">
    <a class="a-stat" href="{{ route('admin.enquiries.index', ['from' => now()->startOfWeek()->toDateString()]) }}" style="text-decoration:none;color:inherit"><b>{{ $thisWeek }}</b><span>Enquiries this week</span></a>
    <a class="a-stat" href="{{ route('admin.enquiries.index', ['status' => 'new']) }}" style="text-decoration:none;color:inherit"><b>{{ $newCount }}</b><span>Status “New”</span></a>
    <div class="a-stat {{ $unactioned ? 'a-stat--warn' : '' }}"><b>{{ $unactioned }}</b><span>Not actioned after 24 hours</span></div>
    <a class="a-stat {{ $ghlFailed ? 'a-stat--danger' : '' }}" href="{{ route('admin.enquiries.index', ['ghl_status' => 'failed']) }}" style="text-decoration:none;color:inherit"><b>{{ $ghlFailed }}</b><span>Failed CRM syncs</span></a>
    <a class="a-stat" href="{{ route('admin.resource.index', 'packages') }}" style="text-decoration:none;color:inherit"><b>{{ $packages }}</b><span>Packages</span></a>
</div>

<section class="a-panel">
    <div class="a-top"><h2 style="margin:0">Latest enquiries</h2><a href="{{ route('admin.enquiries.index') }}">View all</a></div>
    @include('admin.enquiries._table', ['enquiries' => $recent])
</section>
@endsection
