@extends('admin.layout')
@section('title', 'Edit '.$page->title)
@section('content')
<div class="a-top">
    <h1>{{ $page->title }}</h1>
    <div class="a-actions">
        <a class="a-btn a-btn--ghost" href="{{ $page->slug === 'home' ? u('/') : u('/'.$page->slug) }}" target="_blank" rel="noopener">View page ↗</a>
        <a href="{{ route('admin.pages.index') }}">← All pages</a>
    </div>
</div>

<form method="post" action="{{ route('admin.pages.update', $page) }}">
    @csrf @method('put')
    <div class="a-cols">
        <div>
            @if ($page->template === 'text')
                <section class="a-panel">
                    <h2>Page text</h2>
                    <label for="body" class="sr-only">Body HTML</label>
                    <textarea id="body" name="body" class="a-code" style="min-height:520px">{{ old('body', $page->body) }}</textarea>
                    <small class="a-help">HTML. Allowed tags: headings, paragraphs, lists, links, bold/italic, images, tables.</small>
                </section>
            @endif
            @if ($page->content)
                <section class="a-panel">
                    <h2>Page content</h2>
                    <p class="a-help" style="margin-top:-.5rem;margin-bottom:1rem">Each section of the page is listed in order. <code>[[text]]</code> marks highlighted words; <code>|</code> is a line break.</p>
                    @foreach ($page->content as $k => $v)
                        @include('admin.pages._node', ['key' => $k, 'value' => $v, 'path' => [$k], 'depth' => 0])
                    @endforeach
                </section>
            @endif
        </div>
        <div>
            <section class="a-panel">
                <h2>Page settings</h2>
                <div class="a-field"><label for="title">Title</label><input type="text" id="title" name="title" value="{{ old('title', $page->title) }}" required></div>
                <div class="a-field">
                    <input type="hidden" name="is_published" value="0">
                    <label class="a-check"><input type="checkbox" name="is_published" value="1" @checked(old('is_published', $page->is_published))> Published</label>
                </div>
            </section>
            <section class="a-panel">
                <h2>SEO</h2>
                <div class="a-field"><label for="seo_title">SEO title</label><input type="text" id="seo_title" name="seo_title" value="{{ old('seo_title', $page->seo_title) }}" maxlength="190"><small>Shown in Google results and browser tabs. Aim for 50–60 characters.</small></div>
                <div class="a-field"><label for="meta_description">Meta description</label><textarea id="meta_description" name="meta_description" maxlength="300">{{ old('meta_description', $page->meta_description) }}</textarea><small>Aim for 140–160 characters.</small></div>
                <div class="a-field"><label for="og_image">Social sharing image path</label><input type="text" id="og_image" name="og_image" value="{{ old('og_image', $page->og_image) }}"></div>
                <div class="a-field">
                    <input type="hidden" name="noindex" value="0">
                    <label class="a-check"><input type="checkbox" name="noindex" value="1" @checked(old('noindex', $page->noindex))> Hide from search engines (noindex)</label>
                </div>
            </section>
            <button class="a-btn" style="width:100%;justify-content:center">Save page</button>
        </div>
    </div>
</form>

@if ($page->content)
<details class="a-panel" style="margin-top:1.5rem">
    <summary><strong>Advanced: edit page structure (JSON)</strong></summary>
    <p class="a-help">Add, remove or reorder whole sections. Invalid JSON is rejected. Changes made above but not saved are lost when saving this.</p>
    <form method="post" action="{{ route('admin.pages.update', $page) }}" data-confirm="Replace this page's entire content structure?">
        @csrf @method('put')
        <label for="raw_json" class="sr-only">Content JSON</label>
        <textarea id="raw_json" name="raw_json" class="a-code" style="min-height:420px">{{ old('raw_json', json_encode($page->content, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE)) }}</textarea>
        @error('raw_json')<p class="a-error">{{ $message }}</p>@enderror
        <button class="a-btn a-btn--ghost" style="margin-top:.5rem">Save structure</button>
    </form>
</details>
@endif
@endsection
