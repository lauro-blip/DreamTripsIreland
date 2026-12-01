{{-- Package grid. Uses the page's package list (live order); falls back to every package in the page category. --}}
@php
    $slugs = $b['packages'] ?? [];
    $list = $slugs
        ? \App\Models\Package::published()->whereIn('slug', $slugs)->with('category')->get()->sortBy(fn ($p) => array_search($p->slug, $slugs))->values()
        : ($packages ?? collect());
@endphp
<section class="lpp sec-pad-x" aria-labelledby="lpp-{{ $i }}">
    <div class="wrap-wide">
        <h2 class="lp-h2" id="lpp-{{ $i }}">{{ $b['title'] }}</h2>
        @if (! empty($b['text']))<p class="lp-lead">{{ $b['text'] }}</p>@endif
        <ul class="lpp__grid">
            @foreach ($list as $pkg)
                <li><x-package-card :package="$pkg" :modal="$b['modal'] ?? 'quote'" /></li>
            @endforeach
        </ul>
    </div>
</section>
