@php $f = $page->c('featured'); @endphp
<section class="featured-intro sec-pad-x" aria-labelledby="featured-title">
    <div class="wrap">
        <h2 class="h-caps featured-intro__title" id="featured-title">{{ $f['title'] }}</h2>
        <p class="lead featured-intro__text">{{ $f['text'] }}</p>
    </div>
</section>
@foreach ($f['rows'] as $row)
    <x-package-row :row="$row" :packages="$packageRows[$row['category']] ?? collect()" />
@endforeach
