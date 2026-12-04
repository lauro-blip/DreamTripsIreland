{{-- Homepage trust bar, used where a page has no stat figures of its own. --}}
@include('home.trustbar', ['trust' => \App\Models\Page::bySlug('home')?->c('trust.items', []) ?? []])
