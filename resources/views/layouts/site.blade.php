@php
    /** @var array $seo  title, description, canonical, image, noindex, type */
    $seo = $seo ?? [];
    $title = $seo['title'] ?? setting('default_seo_title');
    $description = $seo['description'] ?? setting('default_meta_description');
    $canonical = $seo['canonical'] ?? url()->current().(str_ends_with(url()->current(), '/') || request()->is('/') ? '' : '/');
    $ogImage = img_url($seo['image'] ?? setting('default_og_image'));
    $gtm = setting('gtm_id');
    $gtmValid = $gtm && preg_match('/^GTM-[A-Z0-9]{4,10}$/', $gtm);
    $headerVariant = $headerVariant ?? 'solid';
    // Admin-chosen page layout: default | full_width | canvas (canvas hides the header, footer and call-to-action bar)
    $pageLayout = $pageLayout ?? (isset($page) && $page instanceof \App\Models\Page ? $page->layout : null) ?: 'default';
    $canvas = $pageLayout === 'canvas';
@endphp
<!DOCTYPE html>
<html lang="en-US">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $title }}</title>
    <meta name="description" content="{{ $description }}">
    {{-- staging/local copies are never indexable, whatever the host's robots.txt says --}}
    @if (! empty($seo['noindex']) || ! app()->isProduction())
        <meta name="robots" content="noindex, nofollow">
    @else
        <meta name="robots" content="index, follow, max-image-preview:large, max-snippet:-1, max-video-preview:-1">
    @endif
    <link rel="canonical" href="{{ $canonical }}">
    <meta property="og:locale" content="en_US">
    <meta property="og:type" content="{{ $seo['type'] ?? 'website' }}">
    <meta property="og:title" content="{{ $title }}">
    <meta property="og:description" content="{{ $description }}">
    <meta property="og:url" content="{{ $canonical }}">
    <meta property="og:site_name" content="{{ setting('brand_name') }}">
    @if ($ogImage)<meta property="og:image" content="{{ $ogImage }}">@endif
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:title" content="{{ $title }}">
    <meta name="twitter:description" content="{{ $description }}">
    @if ($ogImage)<meta name="twitter:image" content="{{ $ogImage }}">@endif
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <link rel="icon" href="{{ asset('favicon-32.png') }}" sizes="32x32">
    <link rel="icon" href="{{ asset('favicon-192.png') }}" sizes="192x192">
    <link rel="apple-touch-icon" href="{{ asset('apple-touch-icon.png') }}">
    @stack('preload')

    {{-- Consent Mode v2 defaults: analytics/ads storage denied until the visitor accepts cookies. --}}
    <script>
        window.dataLayer = window.dataLayer || [];
        function gtag(){dataLayer.push(arguments);}
        gtag('consent', 'default', {ad_storage: 'denied', ad_user_data: 'denied', ad_personalization: 'denied', analytics_storage: 'denied', wait_for_update: 500});
        try { var c = JSON.parse(decodeURIComponent((document.cookie.match(/(?:^|; )dti_consent=([^;]*)/) || [])[1] || 'null'));
            if (c) gtag('consent', 'update', {analytics_storage: c.analytics ? 'granted' : 'denied', ad_storage: c.marketing ? 'granted' : 'denied', ad_user_data: c.marketing ? 'granted' : 'denied', ad_personalization: c.marketing ? 'granted' : 'denied'}); } catch (e) {}
    </script>
    @if ($gtmValid)
        <script>(function(w,d,s,l,i){w[l]=w[l]||[];w[l].push({'gtm.start':new Date().getTime(),event:'gtm.js'});var f=d.getElementsByTagName(s)[0],j=d.createElement(s),dl=l!='dataLayer'?'&l='+l:'';j.async=true;j.src='https://www.googletagmanager.com/gtm.js?id='+i+dl;f.parentNode.insertBefore(j,f);})(window,document,'script','dataLayer','{{ $gtm }}');</script>
    @endif
    @include('partials.tracking')
    @stack('datalayer')

    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @php $designCss = \App\Support\Design::css(); @endphp
    @if ($designCss)<style id="design-overrides">{!! $designCss !!}</style>@endif

    <script type="application/ld+json">{!! json_encode(\App\Support\Schema::organization(), JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) !!}</script>
    @isset($breadcrumbs)
        <script type="application/ld+json">{!! json_encode(\App\Support\Schema::breadcrumbs($breadcrumbs), JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) !!}</script>
    @endisset
    @stack('schema')
</head>
<body class="{{ trim(($bodyClass ?? '').' layout-'.str_replace('_', '-', $pageLayout)) }}">
@if (setting('maintenance_mode') === 'on' && auth('admin')->check())
    <p style="margin:0;padding:6px 12px;background:#a34700;color:#fff;font:600 14px/20px system-ui,sans-serif;text-align:center">Maintenance mode is ON: visitors see a "back soon" page. You can see the site because you are signed in to the admin. <a href="{{ route('admin.settings.edit') }}" style="color:#fff;text-decoration:underline">Turn it off</a></p>
@endif
    @if (\App\Support\Design::isPreview())
        <div style="position:fixed;inset:auto 0 0 0;z-index:9999;background:#11311c;color:#fff;padding:10px 16px;font:600 14px/1.4 system-ui;text-align:center">Design preview (only you see this, not saved). <a href="{{ route('admin.design.edit') }}" style="color:#ff9e0d;text-decoration:underline">Back to Design to save or change it</a></div>
    @endif
    @if ($gtmValid)
        <noscript><iframe src="https://www.googletagmanager.com/ns.html?id={{ $gtm }}" height="0" width="0" style="display:none;visibility:hidden"></iframe></noscript>
    @endif
    <a class="skip-link" href="#main">Skip to content</a>

    @unless ($canvas)@include('partials.header', ['variant' => $headerVariant])@endunless

    {{-- x-data gives every content block an Alpine scope, so @click="$store.modal.open(...)" works anywhere --}}
    <main id="main" x-data>
        @yield('content')
    </main>

    @unless ($canvas)
        @include('partials.footer')
        @include('partials.sticky-cta')
    @endunless
    @include('partials.modals')
    @include('partials.cookie-banner')

    @stack('scripts')
</body>
</html>
