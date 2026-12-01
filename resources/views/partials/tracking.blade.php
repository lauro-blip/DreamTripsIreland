{{--
    Optional trackers set in Admin > Trust & tracking (ported from the GoAustriaTours admin). Each loads only when its ID
    is filled in. Consent (Irish/EU site): Google Ads obeys Consent Mode v2 (defaults set above); Microsoft Clarity waits
    for analytics consent and the Meta Pixel for marketing consent (cookie banner -> window.dtiTrackers.consent()).
--}}
@php
    $adsId = setting('google_ads_id');
    $adsId = $adsId && preg_match('/^AW-[0-9]{6,14}$/', $adsId) ? $adsId : null;
    $pixel = setting('meta_pixel_id');
    $pixel = $pixel && preg_match('/^[0-9]{8,20}$/', $pixel) ? $pixel : null;
    $clarity = setting('clarity_id');
    $clarity = $clarity && preg_match('/^[a-z0-9]{6,20}$/', $clarity) ? $clarity : null;
@endphp
@if ($adsId)
    <script async src="https://www.googletagmanager.com/gtag/js?id={{ $adsId }}"></script>
    <script>window.dataLayer = window.dataLayer || []; function gtag(){ dataLayer.push(arguments); } gtag('js', new Date()); gtag('config', @js($adsId));</script>
@endif
@if ($pixel || $clarity)
<script>
(function () {
    var loaded = {};
    function load(kind) {
        if (loaded[kind]) return; loaded[kind] = true;
        @if ($pixel)
        if (kind === 'marketing') {
            !function(f,b,e,v,n,t,s){if(f.fbq)return;n=f.fbq=function(){n.callMethod?n.callMethod.apply(n,arguments):n.queue.push(arguments)};if(!f._fbq)f._fbq=n;n.push=n;n.loaded=!0;n.version='2.0';n.queue=[];t=b.createElement(e);t.async=!0;t.src=v;s=b.getElementsByTagName(e)[0];s.parentNode.insertBefore(t,s)}(window,document,'script','https://connect.facebook.net/en_US/fbevents.js');
            fbq('init', @js($pixel)); fbq('track', 'PageView');
            (window.dtiTrackers.queue || []).forEach(function (fn) { fn(); });
        }
        @endif
        @if ($clarity)
        if (kind === 'analytics') {
            (function(c,l,a,r,i,t,y){c[a]=c[a]||function(){(c[a].q=c[a].q||[]).push(arguments)};t=l.createElement(r);t.async=1;t.src="https://www.clarity.ms/tag/"+i;y=l.getElementsByTagName(r)[0];y.parentNode.insertBefore(t,y);})(window,document,"clarity","script",@js($clarity));
        }
        @endif
    }
    window.dtiTrackers = {
        queue: [],
        consent: function (analytics, marketing) { if (analytics) load('analytics'); if (marketing) load('marketing'); },
        // run fn once the Meta Pixel is allowed (e.g. the Lead event on the thank-you page)
        whenMarketing: function (fn) { if (loaded.marketing) fn(); else this.queue.push(fn); },
    };
    try {
        var c = JSON.parse(decodeURIComponent((document.cookie.match(/(?:^|; )dti_consent=([^;]*)/) || [])[1] || 'null'));
        if (c) window.dtiTrackers.consent(!!c.analytics, !!c.marketing);
    } catch (e) {}
})();
</script>
@endif
