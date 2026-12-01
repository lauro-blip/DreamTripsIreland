<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="robots" content="noindex, nofollow">
    <title>@yield('title', 'Admin') · {{ setting('brand_name', config('app.name')) }}</title>
    <link rel="icon" href="{{ asset('favicon-32.png') }}">
    @vite(['resources/css/admin.css', 'resources/js/admin.js'])
</head>
<body>
@auth('admin')
@php
    $nav = [
        ['Overview', null],
        ['Dashboard', 'admin.dashboard', []],
        ['Enquiries', 'admin.enquiries.index', []],
        ['Content', null],
        ['Packages', 'admin.resource.index', ['packages']],
        ['Tour categories', 'admin.resource.index', ['categories']],
        ['Destinations', 'admin.resource.index', ['destinations']],
        ['Pages', 'admin.pages.index', []],
        ['FAQs', 'admin.resource.index', ['faqs']],
        ['Testimonials', 'admin.resource.index', ['testimonials']],
        ['Blog posts', 'admin.resource.index', ['posts']],
        ['Media library', 'admin.media.index', []],
        ['System', null],
        ['Site settings', 'admin.settings.edit', []],
    ];
    $current = url()->current();
@endphp
<div class="a-shell">
    <aside class="a-side">
        <a class="a-side__brand" href="{{ route('admin.dashboard') }}">{{ setting('brand_name', config('app.name')) }} admin</a>
        <nav aria-label="Admin">
            @foreach ($nav as $item)
                @if ($item[1] === null)
                    <div class="a-side__group">{{ $item[0] }}</div>
                @else
                    @php
                        $href = route($item[1], $item[2]);
                        $active = $item[1] === 'admin.dashboard' ? $current === $href : str_starts_with($current, $href);
                    @endphp
                    <a href="{{ $href }}" @if ($active) aria-current="page" @endif>{{ $item[0] }}</a>
                @endif
            @endforeach
            <a href="{{ u('/') }}" target="_blank" rel="noopener">View site ↗</a>
        </nav>
        <form method="post" action="{{ route('admin.logout') }}">
            @csrf
            <button class="a-btn a-btn--ghost a-btn--sm" style="color:#cdd6df;border-color:#4b5d6e">Log out {{ auth('admin')->user()->name }}</button>
        </form>
    </aside>
    <main class="a-main" id="main">
        @if (session('status'))<div class="a-flash" role="status">{{ session('status') }}</div>@endif
        @if (session('error'))<div class="a-flash a-flash--error" role="alert">{{ session('error') }}</div>@endif
        @if ($errors->any())
            <div class="a-flash a-flash--error" role="alert">
                <strong>Please fix the following:</strong>
                <ul style="margin:.25rem 0 0">@foreach ($errors->all() as $err)<li>{{ $err }}</li>@endforeach</ul>
            </div>
        @endif
        @yield('content')
    </main>
</div>
@else
    @yield('content')
@endauth
</body>
</html>
