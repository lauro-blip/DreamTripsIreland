{{-- Thank You page. Fires the conversion event once per successful submission (flash data). --}}
@if (! empty($submitted))
    @push('datalayer')
        <script>window.dataLayer = window.dataLayer || []; window.dataLayer.push({!! json_encode(['event' => 'generate_lead', 'enquiry_id' => $submitted['id'], 'form_key' => $submitted['form'], 'form_name' => $submitted['form_name'], 'package_name' => $submitted['package'], 'tour_type' => $submitted['tour_type']], JSON_UNESCAPED_SLASHES) !!});</script>
        @php
            $adsId = setting('google_ads_id'); $adsLabel = setting('google_ads_conversion_label');
            $adsOk = $adsId && $adsLabel && preg_match('/^AW-[0-9]{6,14}$/', $adsId) && preg_match('/^[A-Za-z0-9_-]{6,40}$/', $adsLabel);
        @endphp
        @if ($adsOk)<script>if (window.gtag) gtag('event', 'conversion', { send_to: @js($adsId.'/'.$adsLabel), transaction_id: @js((string) $submitted['id']) });</script>@endif
        @if (setting('meta_pixel_id'))<script>window.dtiTrackers && window.dtiTrackers.whenMarketing(function () { fbq('track', 'Lead'); });</script>@endif
    @endpush
@endif
<section class="ithx-hero"><h1>{{ $b['kicker'] }}</h1></section>
<section class="ithx">
    <div class="ithx__inner">
        <h2>{{ $b['title'] }}</h2>
        @foreach ($b['paragraphs'] as $p)<p>{{ $p }}</p>@endforeach
        <a href="{{ u('/') }}" class="st-btn-orange">Back To Homepage</a>
    </div>
</section>
@php $featured = \App\Models\Package::published()->where('is_featured', true)->with('category')->ordered()->limit(3)->get(); @endphp
<section class="lpp sec-pad-x" aria-label="Featured packages">
    <div class="wrap-wide"><ul class="lpp__grid">@foreach ($featured as $pkg)<li><x-package-card :package="$pkg" /></li>@endforeach</ul></div>
</section>
