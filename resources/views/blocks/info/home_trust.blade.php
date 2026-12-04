{{-- Homepage trust bar reused on inner pages. --}}
@include('home.trustbar', ['trust' => $b['items'] ?? []])
