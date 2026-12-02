{{-- Homepage-style centred hero (+ trust bar) used by the coach sub-pages. --}}
@php $generic = str_contains(strtolower($b['title']), 'discover the best value') && ($page->slug ?? 'home') !== 'home'; @endphp
@include('home.hero', ['pageH1' => $generic ? $page->title : null, 'hero' => ['review_pill' => $b['badge'], 'title' => $b['title'], 'title_highlight' => $b['title_highlight'], 'subtitle' => $b['subtitle'], 'image' => $b['image'], 'badge_style' => true]])
