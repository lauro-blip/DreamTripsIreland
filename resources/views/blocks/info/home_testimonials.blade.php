{{-- Homepage section reused on inner pages; content comes from this block. --}}
@php $testimonials = \App\Models\Testimonial::visible($b['placement'] ?? 'home')->get(); @endphp
@include('home.testimonials', ['blk' => $b])
