{{-- Homepage-style centred hero (+ trust bar) used by the coach sub-pages. --}}
@include('home.hero', ['hero' => ['review_pill' => $b['badge'], 'title' => $b['title'], 'title_highlight' => $b['title_highlight'], 'subtitle' => $b['subtitle'], 'image' => $b['image'], 'badge_style' => true]])
