@extends('admin.layout')
@section('title', 'Media library')
@section('content')
@php $in = 'w-full rounded-lg border border-line bg-white px-3 py-2'; @endphp
<section class="mb-6 rounded-xl border border-line bg-white p-5 sm:p-6">
    <h2 class="text-2xl">Upload a photo</h2>
    <form method="POST" action="{{ route('admin.media.store') }}" enctype="multipart/form-data" class="mt-4 grid gap-4 sm:grid-cols-[1fr_1fr_auto] sm:items-end">
        @csrf
        <div>
            <label for="file" class="mb-1 block text-sm font-medium">Photo file</label>
            <input type="file" id="file" name="file" accept="image/jpeg,image/png,image/webp,image/gif" required class="text-sm">
            @error('file')<p class="mt-1 text-sm text-red-700">{{ $message }}</p>@enderror
        </div>
        <div>
            <label for="alt" class="mb-1 block text-sm font-medium">Describe the photo (alt text)</label>
            <input type="text" id="alt" name="alt" value="{{ old('alt') }}" required minlength="3" maxlength="190" placeholder="e.g. Cliffs of Moher at sunset" class="{{ $in }}">
            @error('alt')<p class="mt-1 text-sm text-red-700">{{ $message }}</p>@enderror
        </div>
        <x-admin.button type="submit" variant="secondary">Upload</x-admin.button>
    </form>
    <p class="mt-3 text-xs text-muted">JPG, PNG, WebP or GIF up to 10 MB. Converted to WebP, resized to max 2400px, with 480 / 960 / 1600px versions so phones download less. Photos from the original site live in <code>public/images/wp</code> and are available in the page builder's "Site photos" tab.</p>
</section>

<form method="GET" class="mb-4 flex gap-3" role="search">
    <input type="search" name="q" value="{{ request('q') }}" placeholder="Search alt text or file name" aria-label="Search" class="{{ $in }} max-w-md">
    <x-admin.button type="submit" variant="secondary" class="!py-2">Search</x-admin.button>
</form>

<div class="grid grid-cols-2 gap-4 sm:grid-cols-3 lg:grid-cols-4 2xl:grid-cols-6">
    @forelse ($media as $m)
        <figure class="flex flex-col overflow-hidden rounded-xl border border-line bg-white">
            <img src="{{ asset($m->path) }}" alt="{{ $m->alt }}" loading="lazy" width="{{ $m->width }}" height="{{ $m->height }}" class="aspect-[4/3] w-full bg-sand object-cover">
            <figcaption class="flex flex-1 flex-col gap-2 p-3 text-xs">
                <input type="text" value="{{ $m->path }}" readonly aria-label="Photo path (click to select)" onclick="this.select()" class="w-full rounded border border-line bg-sand/30 px-2 py-1 font-mono text-[11px]">
                <span class="text-muted">{{ $m->width }}×{{ $m->height }} · {{ number_format(($m->size ?? 0) / 1024) }} KB</span>
                <form id="alt-{{ $m->id }}" method="POST" action="{{ route('admin.media.update', $m) }}">@csrf @method('PATCH')
                    <label for="alt-in-{{ $m->id }}" class="sr-only">Alt text</label>
                    <input id="alt-in-{{ $m->id }}" type="text" name="alt" value="{{ $m->alt }}" required minlength="3" class="w-full rounded border border-line px-2 py-1 text-xs">
                </form>
                <div class="mt-auto flex gap-2">
                    <button form="alt-{{ $m->id }}" class="rounded border border-line px-2 py-1">Save alt</button>
                    <form method="POST" action="{{ route('admin.media.destroy', $m) }}" data-confirm="Delete this photo? Pages still using it will show a broken image.">@csrf @method('DELETE')<button class="rounded border border-red-300 px-2 py-1 text-red-800">Delete</button></form>
                </div>
            </figcaption>
        </figure>
    @empty
        <p class="col-span-full rounded-xl border border-line bg-white p-6 text-center text-muted">No uploads yet.</p>
    @endforelse
</div>
<div class="adm-pager mt-4">{{ $media->links() }}</div>
@endsection
