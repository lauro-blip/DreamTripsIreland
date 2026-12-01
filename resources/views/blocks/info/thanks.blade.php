{{-- Thank You page. Fires the conversion event once per successful submission (flash data). --}}
@if (! empty($submitted))
    @push('datalayer')
        <script>window.dataLayer = window.dataLayer || []; window.dataLayer.push({!! json_encode(['event' => 'generate_lead', 'enquiry_id' => $submitted['id'], 'form_key' => $submitted['form'], 'form_name' => $submitted['form_name'], 'package_name' => $submitted['package'], 'tour_type' => $submitted['tour_type']], JSON_UNESCAPED_SLASHES) !!});</script>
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
