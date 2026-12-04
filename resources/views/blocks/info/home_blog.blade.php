{{-- Homepage "Explore Our Travel Guide" carousel: same posts as the homepage. --}}
@php $posts = \App\Models\Post::published()->with('categories')->whereHas('categories', fn ($q) => $q->where('slug', 'travel-style'))->limit(6)->get(); @endphp
@include('home.blog', ['blk' => $b])
