@extends('admin.layout')
@section('title', 'Pages')
@section('content')
<div class="a-top"><h1>Pages</h1></div>
<p class="a-help" style="margin-bottom:1rem">Edit the text, images and SEO of each page. Packages, FAQs, testimonials and blog posts shown on these pages are managed in their own sections.</p>
<div class="a-table-wrap">
<table class="a-table">
    <thead><tr><th>Page</th><th>URL</th><th>Type</th><th>Published</th><th>Indexed</th></tr></thead>
    <tbody>
    @foreach ($pages as $p)
        <tr>
            <td><a href="{{ route('admin.pages.edit', $p) }}">{{ $p->title }}</a></td>
            <td><a href="{{ $p->slug === 'home' ? u('/') : u('/'.$p->slug) }}" target="_blank" rel="noopener">/{{ $p->slug === 'home' ? '' : $p->slug.'/' }} ↗</a></td>
            <td>{{ ucfirst($p->template) }}</td>
            <td><span class="a-badge a-badge--{{ $p->is_published ? 'yes' : 'no' }}">{{ $p->is_published ? 'Yes' : 'No' }}</span></td>
            <td><span class="a-badge a-badge--{{ $p->noindex ? 'no' : 'yes' }}">{{ $p->noindex ? 'noindex' : 'Yes' }}</span></td>
        </tr>
    @endforeach
    </tbody>
</table>
</div>
@endsection
