{{-- Package grid. Either a list of package slugs, or `cards` = [{package, title?, features?, description?}] when the page shows its own
     card title / inclusions / short description for a package (flagged in CONTENT_TO_CONFIRM.md). Falls back to the page category's packages. --}}
@php
    $cards = $b['cards'] ?? [];
    $slugs = $cards ? array_column($cards, 'package') : ($b['packages'] ?? []);
    if ($slugs) {
        $found = \App\Models\Package::published()->whereIn('slug', $slugs)->with('category')->get()->keyBy('slug');
        $entries = $cards ?: array_map(fn ($s) => ['package' => $s], $slugs);
        $items = collect($entries)
            ->map(fn ($c) => ['pkg' => $found[$c['package']] ?? null, 'over' => array_intersect_key($c, array_flip(['title', 'features', 'description']))])
            ->filter(fn ($x) => $x['pkg'])
            ->values();
    } else {
        $items = ($packages ?? collect())->map(fn ($p) => ['pkg' => $p, 'over' => []]);
    }
@endphp
<section class="lpp sec-pad-x" aria-labelledby="lpp-{{ $i }}">
    <div class="wrap-wide">
        <h2 class="lp-h2 {{ ! empty($b['title_small']) ? 'lp-h2--small' : '' }}" id="lpp-{{ $i }}">{{ accent($b['title']) }}</h2>
        @if (! empty($b['text']))<p class="lp-lead">{{ $b['text'] }}</p>@endif
        <ul class="lpp__grid">
            @foreach ($items as $it)
                <li><x-package-card :package="$it['pkg']" :modal="$b['modal'] ?? 'quote'" :override="$it['over']" /></li>
            @endforeach
        </ul>
    </div>
</section>
