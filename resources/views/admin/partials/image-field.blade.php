{{-- Image path field with preview and optional direct upload (stored via the media library as WebP + sizes). --}}
@php $iid = 'f_'.$name; @endphp
<fieldset style="border:0;padding:0;margin:0">
    <legend class="a-label">{{ $label }}</legend>
    <div style="display:flex;gap:1rem;align-items:flex-start;flex-wrap:wrap">
        @if ($value)
            <img class="a-thumb" src="{{ img_url($value) }}" alt="" loading="lazy">
        @else
            <span class="a-thumb" aria-hidden="true"></span>
        @endif
        <div style="flex:1;min-width:240px">
            <label for="{{ $iid }}" class="a-help" style="margin:0 0 .2rem">Image path (from the media library, e.g. images/uploads/2026/12/photo.webp)</label>
            <input type="text" id="{{ $iid }}" name="{{ $name }}" value="{{ $value }}">
            <div class="a-two" style="margin-top:.5rem">
                <div>
                    <label for="{{ $iid }}_upload" class="a-help" style="margin:0 0 .2rem">…or upload a new image (JPG, PNG, WebP, max 10 MB)</label>
                    <input type="file" id="{{ $iid }}_upload" name="{{ $name }}_upload" accept="image/jpeg,image/png,image/webp,image/gif">
                </div>
                <div>
                    <label for="{{ $iid }}_alt" class="a-help" style="margin:0 0 .2rem">Alt text for the upload (required with an upload)</label>
                    <input type="text" id="{{ $iid }}_alt" name="{{ $name }}_alt" value="{{ old($name.'_alt') }}">
                </div>
            </div>
            @error($name.'_upload')<p class="a-error">{{ $message }}</p>@enderror
            @error($name.'_alt')<p class="a-error">{{ $message }}</p>@enderror
        </div>
    </div>
</fieldset>
