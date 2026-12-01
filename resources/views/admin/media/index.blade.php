@extends('admin.layout')
@section('title', 'Media library')
@section('content')
<div class="a-top"><h1>Media library</h1></div>

<section class="a-panel">
    <h2>Upload an image</h2>
    <form method="post" action="{{ route('admin.media.store') }}" enctype="multipart/form-data" class="a-two">
        @csrf
        <div class="a-field">
            <label for="file">Image file</label>
            <input type="file" id="file" name="file" accept="image/jpeg,image/png,image/webp,image/gif" required>
            <small>JPG, PNG, WebP or GIF, up to 10 MB. Converted to WebP, resized to max 2400px, plus 480/960/1600px versions for fast loading.</small>
            @error('file')<p class="a-error">{{ $message }}</p>@enderror
        </div>
        <div class="a-field">
            <label for="alt">Alt text (describe the image)</label>
            <input type="text" id="alt" name="alt" value="{{ old('alt') }}" required minlength="3" maxlength="190" placeholder="e.g. Cliffs of Moher at sunset">
            @error('alt')<p class="a-error">{{ $message }}</p>@enderror
            <button class="a-btn" style="margin-top:.75rem">Upload</button>
        </div>
    </form>
</section>

<form class="a-filters" method="get" role="search">
    <label>Search<input type="search" name="q" value="{{ request('q') }}" placeholder="Alt text or file name"></label>
    <button class="a-btn">Search</button>
</form>

<p class="a-help" style="margin-bottom:1rem">Copy an image's path into any image field. Images that came with the original site live in <code>public/images/wp</code> and aren't listed here.</p>

<div class="a-media-grid">
    @forelse ($media as $m)
        <figure>
            <img src="{{ asset($m->path) }}" alt="{{ $m->alt }}" loading="lazy" width="{{ $m->width }}" height="{{ $m->height }}">
            <figcaption>
                <input type="text" value="{{ $m->path }}" readonly aria-label="Image path" onclick="this.select()" style="font-size:.75rem;padding:.2rem .35rem">
                {{ $m->width }}×{{ $m->height }} · {{ number_format(($m->size ?? 0) / 1024) }} KB
            </figcaption>
            <form id="alt-form-{{ $m->id }}" method="post" action="{{ route('admin.media.update', $m) }}">
                @csrf @method('patch')
                <label for="alt{{ $m->id }}" class="sr-only">Alt text</label>
                <input type="text" id="alt{{ $m->id }}" name="alt" value="{{ $m->alt }}" required minlength="3" style="font-size:.85rem">
            </form>
            <div class="a-actions" style="margin-top:.4rem">
                <button form="alt-form-{{ $m->id }}" class="a-btn a-btn--ghost a-btn--sm">Save alt</button>
                <form class="a-inline" method="post" action="{{ route('admin.media.destroy', $m) }}" data-confirm="Delete this image? Any page still using it will show a broken image.">
                    @csrf @method('delete')
                    <button class="a-btn a-btn--danger a-btn--sm">Delete</button>
                </form>
            </div>
        </figure>
    @empty
        <p>No uploads yet.</p>
    @endforelse
</div>
<div class="a-pager">{{ $media->links() }}</div>
@endsection
