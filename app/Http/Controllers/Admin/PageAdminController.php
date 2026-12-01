<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Page;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

/**
 * Edit page copy. Every text value inside a page's structured content is shown as a labelled
 * field (structure is preserved); an "advanced" raw-JSON box allows adding/removing blocks.
 */
class PageAdminController extends Controller
{
    public function index(): View
    {
        return view('admin.pages.index', ['pages' => Page::orderByRaw("slug = 'home' desc")->orderBy('title')->get()]);
    }

    public function edit(Page $page): View
    {
        return view('admin.pages.edit', ['page' => $page]);
    }

    public function update(Request $request, Page $page): RedirectResponse
    {
        // "Advanced" form: replace the whole content structure from raw JSON
        if ($request->has('raw_json')) {
            $data = $request->validate(['raw_json' => ['required', 'json']]);
            $decoded = json_decode($data['raw_json'], true);
            if (! is_array($decoded)) {
                return back()->withErrors(['raw_json' => 'The content must be a JSON object or array.']);
            }
            $page->content = $decoded;
            $page->save();

            return back()->with('status', 'Page structure saved.');
        }

        $data = $request->validate([
            'title' => ['required', 'string', 'max:190'],
            'seo_title' => ['nullable', 'string', 'max:190'],
            'meta_description' => ['nullable', 'string', 'max:300'],
            'og_image' => ['nullable', 'string', 'max:255'],
            'noindex' => ['boolean'],
            'is_published' => ['boolean'],
            'body' => ['nullable', 'string', 'max:300000'],
            'content' => ['nullable', 'array'],
        ]);

        $page->fill([
            'title' => $data['title'],
            'seo_title' => $data['seo_title'] ?? null,
            'meta_description' => $data['meta_description'] ?? null,
            'og_image' => $data['og_image'] ?? null,
            'noindex' => $request->boolean('noindex'),
            'is_published' => $request->boolean('is_published'),
        ]);
        if ($page->template === 'text') {
            $page->body = app(ResourceController::class)->sanitizeHtmlPublic($data['body'] ?? '');
        }

        if (isset($data['content'])) {
            $page->content = $this->merge($page->content ?? [], $data['content']);
        }
        $page->save();

        return back()->with('status', 'Page saved.');
    }

    /** Write submitted strings back into the original structure, keeping numeric/boolean types. */
    protected function merge(mixed $orig, mixed $new): mixed
    {
        if (is_array($orig) && is_array($new)) {
            foreach ($orig as $k => $v) {
                if (array_key_exists($k, $new)) {
                    $orig[$k] = $this->merge($v, $new[$k]);
                }
            }

            return $orig;
        }
        if ($new === null) { // emptied field (ConvertEmptyStringsToNull)
            return is_string($orig) ? '' : $orig;
        }
        if (is_int($orig)) {
            return (int) $new;
        }
        if (is_bool($orig)) {
            return (bool) $new;
        }

        return is_string($new) ? $new : $orig;
    }
}
