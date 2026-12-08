<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\PageController as PublicPages;
use App\Models\Media;
use App\Models\Page;
use App\Models\PageRevision;
use App\Support\PageSchema;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

/**
 * Admin > Pages: page builder (from the GoAustriaTours admin). Section blocks with add / duplicate / move / hide /
 * delete, photo picker, live preview of unsaved changes, version history with restore, new pages and duplicates.
 * Built-in pages (from the original site) cannot be deleted; the home page keeps its fixed sections.
 */
class PageAdminController extends Controller
{
    public function index(): View
    {
        $pages = Page::orderByRaw("slug = 'home' desc")->orderBy('title')->get();

        return view('admin.pages.index', [
            'groups' => [
                'Home page' => $pages->where('slug', 'home'),
                'Your pages' => $pages->where('is_system', false),
                'Built-in pages' => $pages->where('is_system', true)->where('slug', '!=', 'home'),
            ],
            'templates' => Page::NEW_TEMPLATES,
        ]);
    }

    public function create(Request $request): View
    {
        $template = array_key_exists($request->query('template'), Page::NEW_TEMPLATES) ? $request->query('template') : 'info';
        $page = new Page(['template' => $template, 'title' => '', 'slug' => '', 'is_system' => false, 'is_published' => false, 'content' => ['blocks' => []]]);

        return $this->form($page);
    }

    public function store(Request $request): RedirectResponse
    {
        $request->validate(['template' => ['required', Rule::in(array_keys(Page::NEW_TEMPLATES))]]);
        $page = new Page(['template' => $request->input('template'), 'is_system' => false, 'content' => ['blocks' => []]]);
        $this->fill($request, $page);
        $page->save();

        return redirect()->route('admin.pages.edit', $page)->with('status', $page->is_published ? 'Page created and published.' : 'Page created as a draft.');
    }

    public function edit(Page $page): View
    {
        return $this->form($page);
    }

    public function update(Request $request, Page $page): RedirectResponse
    {
        $page->snapshot($request->user('admin')?->id);
        $this->fill($request, $page);
        $page->save();

        return redirect()->route('admin.pages.edit', $page)->with('status', 'Page saved. The previous version is in the history.');
    }

    /** Puts an earlier version back (the current one is kept in the history first, so a restore can be undone). */
    public function restore(Request $request, Page $page, PageRevision $revision): RedirectResponse
    {
        abort_unless($revision->page_id === $page->id, 404);
        $page->snapshot($request->user('admin')?->id, 'Before restoring '.$revision->created_at->format('M j, H:i'));
        $snap = $revision->snapshot;
        foreach (array_intersect_key($snap, array_flip(Page::REVISION_FIELDS)) as $k => $v) {
            $page->{$k} = $v;
        }
        // Never break a built-in page's address, and never take an address another page now uses.
        if ($page->is_system || Page::where('slug', $page->slug)->whereKeyNot($page->id)->exists()) {
            $page->slug = $page->getOriginal('slug');
        }
        $page->save();

        return redirect()->route('admin.pages.edit', $page)->with('status', 'Version from '.$revision->created_at->timezone(config('app.timezone'))->format('M j, Y H:i').' restored. The version you replaced is in the history.');
    }

    public function destroy(Page $page): RedirectResponse
    {
        abort_if($page->is_system, 403, 'Built-in pages cannot be deleted.');
        $page->delete();

        return redirect()->route('admin.pages.index')->with('status', 'Page deleted.');
    }

    public function duplicate(Page $page): RedirectResponse
    {
        abort_if($page->slug === 'home', 403, 'The home page cannot be duplicated.');
        $copy = $page->replicate(['is_system']);
        $copy->is_system = false;
        $copy->title = $page->title.' (copy)';
        $copy->slug = $this->uniqueSlug($page->slug.'-copy');
        $copy->is_published = false;
        $copy->save();

        return redirect()->route('admin.pages.edit', $copy)->with('status', 'Copy created as a draft.');
    }

    /** Live preview of UNSAVED changes with the real public templates. Nothing is written to the database. */
    public function preview(Request $request, ?Page $page = null): Response
    {
        $request->validate(['blocks_json' => ['nullable', 'string', 'max:1000000'], 'title' => ['nullable', 'string', 'max:190'], 'template' => ['nullable', Rule::in(array_keys(Page::NEW_TEMPLATES))]]);
        $p = $page ? $page->replicate() : new Page(['slug' => 'preview', 'template' => $request->input('template', 'info'), 'is_system' => false]);
        $p->title = (string) $request->input('title', $p->title ?? '');
        $p->is_published = true;
        $p->layout = array_key_exists((string) $request->input('layout'), Page::LAYOUTS) ? $request->input('layout') : ($p->layout ?: 'default');
        $family = PageSchema::family($p);
        if ($family) {
            $raw = json_decode((string) $request->input('blocks_json', '[]'), true) ?: [];
            $p->content = PageSchema::contentFrom($p, PageSchema::clean($raw, $family, $family === 'home'));
        } elseif ($request->has('body')) {
            $p->body = app(ResourceController::class)->sanitizeHtmlPublic((string) $request->input('body'));
        }

        $html = $family === 'home'
            ? app(HomeController::class)->render($p, true)->render()
            : app(PublicPages::class)->render($p, true)->render();
        $labels = $family ? collect(PageSchema::types($family))->map(fn ($t) => $t['label'])->all() : [];
        $overlay = view('admin.pages._preview-overlay', ['labels' => $labels])->render();

        return response(str_replace('</body>', $overlay.'</body>', $html))->header('X-Robots-Tag', 'noindex');
    }

    private function form(Page $page): View
    {
        $family = PageSchema::family($page);
        $types = $family ? PageSchema::types($family) : [];
        $blocks = json_decode((string) old('blocks_json', ''), true) ?: PageSchema::blocksOf($page);

        return view('admin.pages.edit', [
            'page' => $page,
            'family' => $family,
            'types' => $types,
            'revisions' => $page->exists ? $page->revisions()->with('author')->get(['id', 'admin_user_id', 'note', 'created_at']) : collect(),
            'builder' => [
                'types' => collect($types)->map(fn ($t) => ['label' => $t['label'], 'fields' => $t['fields'], 'example' => $t['example']])->all(),
                'blocks' => $blocks,
                'fixed' => $family === 'home',
                'previewUrl' => $page->exists ? route('admin.pages.preview', $page) : route('admin.pages.preview.new'),
                'library' => Media::latest('id')->get()->map(fn ($m) => ['ref' => $m->path, 'label' => $m->alt ?: $m->original_name, 'alt' => $m->alt, 'thumb' => asset(preg_replace('/\.webp$/', '-480w.webp', $m->path))])->values()->all(),
                'site' => PageSchema::siteImages(),
                'uploadUrl' => route('admin.media.store'),
                'base' => asset(''),
            ],
        ]);
    }

    private function fill(Request $request, Page $page): void
    {
        $custom = ! $page->is_system;
        if ($custom && blank($request->input('slug'))) {
            $request->merge(['slug' => Str::slug((string) $request->input('title'))]);
        }
        $data = $request->validate([
            'title' => ['required', 'string', 'max:190'],
            'slug' => $custom ? ['required', 'string', 'max:80', 'regex:/^[a-z0-9]+(?:-[a-z0-9]+)*$/', Rule::notIn(Page::RESERVED), Rule::unique('pages', 'slug')->ignore($page->id)] : ['nullable'],
            'seo_title' => ['nullable', 'string', 'max:190'],
            'meta_description' => ['nullable', 'string', 'max:300'],
            'og_image' => ['nullable', 'string', 'max:255'],
            'body' => ['nullable', 'string', 'max:300000'],
            'blocks_json' => ['nullable', 'string', 'max:1000000'],
        ], [
            'slug.not_in' => 'That address is already used by the site. Choose another one.',
            'slug.regex' => 'Use lowercase letters, numbers and dashes only (for example: winter-in-ireland).',
            'slug.unique' => 'Another page already uses that address.',
        ]);

        $page->title = $data['title'];
        if ($custom) {
            $page->slug = $data['slug'];
        }
        $page->seo_title = $data['seo_title'] ?? null;
        $page->meta_description = $data['meta_description'] ?? null;
        $page->og_image = PageSchema::cleanImage($data['og_image'] ?? '') ?: null;
        $page->noindex = $request->boolean('noindex');
        $page->layout = array_key_exists((string) $request->input('layout'), Page::LAYOUTS) ? $request->input('layout') : 'default';
        $page->is_published = $page->slug === 'home' ? true : $request->boolean('is_published');

        $family = PageSchema::family($page);
        if ($family) {
            $raw = json_decode((string) ($data['blocks_json'] ?? '[]'), true) ?: [];
            $page->content = PageSchema::contentFrom($page, PageSchema::clean($raw, $family, $family === 'home'));
        } elseif ($request->has('body')) {
            $page->body = app(ResourceController::class)->sanitizeHtmlPublic($data['body'] ?? '');
        }
    }

    private function uniqueSlug(string $base): string
    {
        $slug = $base;
        for ($n = 2; Page::where('slug', $slug)->exists() || in_array($slug, Page::RESERVED, true); $n++) {
            $slug = $base.'-'.$n;
        }

        return $slug;
    }
}
