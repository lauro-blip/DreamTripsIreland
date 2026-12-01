{{-- Image path field with preview and optional direct upload (stored via the media library as WebP + sizes). --}}
@php $iid = 'f_'.$name; @endphp
<fieldset>
    <legend class="mb-1 block text-sm font-medium">{{ $label }}</legend>
    <div class="flex flex-wrap items-start gap-4">
        @if ($value)
            <img class="h-20 w-28 rounded border border-line bg-sand object-cover" src="{{ img_url($value) }}" alt="" loading="lazy">
        @else
            <span class="grid h-20 w-28 place-items-center rounded border border-dashed border-secondary bg-sand/50 text-xs text-muted" aria-hidden="true">No image</span>
        @endif
        <div class="min-w-60 flex-1 space-y-2">
            <div>
                <label for="{{ $iid }}" class="mb-0.5 block text-xs text-muted">Image path (from Media, e.g. images/uploads/2026/12/photo.webp)</label>
                <input type="text" id="{{ $iid }}" name="{{ $name }}" value="{{ $value }}" class="w-full rounded-lg border border-line bg-white px-3 py-2 font-mono text-sm">
            </div>
            <div class="grid gap-2 sm:grid-cols-2">
                <div>
                    <label for="{{ $iid }}_upload" class="mb-0.5 block text-xs text-muted">…or upload a new image (JPG, PNG, WebP, max 10 MB)</label>
                    <input type="file" id="{{ $iid }}_upload" name="{{ $name }}_upload" accept="image/jpeg,image/png,image/webp,image/gif" class="text-sm">
                </div>
                <div>
                    <label for="{{ $iid }}_alt" class="mb-0.5 block text-xs text-muted">Alt text for the upload (required with an upload)</label>
                    <input type="text" id="{{ $iid }}_alt" name="{{ $name }}_alt" value="{{ old($name.'_alt') }}" class="w-full rounded-lg border border-line bg-white px-3 py-2 text-sm">
                </div>
            </div>
            @error($name.'_upload')<p class="text-sm text-red-700">{{ $message }}</p>@enderror
            @error($name.'_alt')<p class="text-sm text-red-700">{{ $message }}</p>@enderror
        </div>
    </div>
</fieldset>
