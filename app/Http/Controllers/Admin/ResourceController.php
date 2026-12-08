<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Destination;
use App\Models\PostCategory;
use App\Models\Setting;
use App\Models\TourCategory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\View\View;

/** Config-driven CRUD for packages, categories, destinations, FAQs, testimonials and posts (config/admin.php). */
class ResourceController extends Controller
{
    protected function def(string $resource): array
    {
        $def = config('admin.resources.'.$resource);
        abort_unless($def, 404);

        return $def + ['key' => $resource];
    }

    protected function options(string|array $source): array
    {
        if (is_array($source)) {
            return $source;
        }

        return match ($source) {
            'categories' => TourCategory::orderBy('sort_order')->get()->mapWithKeys(fn ($c) => [$c->id => ($c->parent_id ? '— ' : '').$c->name])->all(),
            'destinations' => Destination::orderBy('sort_order')->pluck('name', 'id')->all(),
            'post_categories' => PostCategory::orderBy('name')->pluck('name', 'id')->all(),
            default => [],
        };
    }

    public function index(Request $request, string $resource): View
    {
        $def = $this->def($resource);
        $query = $def['model']::query();
        if (($q = trim((string) $request->query('q'))) !== '') {
            $query->where(fn ($w) => collect($def['search'])->each(fn ($col) => $w->orWhere($col, 'like', '%'.$q.'%')));
        }
        foreach ($def['filters'] ?? [] as $col => $label) {
            if ($request->filled($col)) {
                $query->where($col, $request->query($col));
            }
        }
        [$col, $dir] = $def['order'];
        $items = $query->orderBy($col, $dir)->orderBy('id')->paginate(50)->withQueryString();

        return view('admin.resource.index', ['def' => $def, 'items' => $items, 'filterOptions' => $this->filterOptions($def)]);
    }

    protected function filterOptions(array $def): array
    {
        $out = [];
        foreach ($def['filters'] ?? [] as $col => $label) {
            $field = collect($def['fields'])->firstWhere(0, $col);
            $out[$col] = ['label' => $label, 'options' => $this->options($field['options'] ?? [])];
        }

        return $out;
    }

    public function create(string $resource): View
    {
        $def = $this->def($resource);

        return $this->form($def, new $def['model']);
    }

    public function edit(string $resource, int $id): View
    {
        $def = $this->def($resource);

        return $this->form($def, $def['model']::findOrFail($id));
    }

    protected function form(array $def, Model $item): View
    {
        $fields = collect($def['fields'])->map(fn ($f) => [
            'name' => $f[0], 'type' => $f[1], 'label' => $f[2], 'rules' => $f[3] ?? '', 'help' => $f['help'] ?? null, 'zone' => $f['zone'] ?? null, 'columns' => $f['columns'] ?? [],
            'options' => isset($f['options']) ? $this->options($f['options']) : [],
        ]);

        return view('admin.resource.form', ['def' => $def, 'item' => $item, 'fields' => $fields]);
    }

    public function store(Request $request, string $resource): RedirectResponse
    {
        $def = $this->def($resource);
        $item = new $def['model'];
        $this->save($request, $def, $item);

        return redirect()->route('admin.resource.edit', [$resource, $item->id])->with('status', $def['singular'].' created.');
    }

    public function update(Request $request, string $resource, int $id): RedirectResponse
    {
        $def = $this->def($resource);
        $item = $def['model']::findOrFail($id);
        $this->save($request, $def, $item);

        return back()->with('status', $def['singular'].' saved.');
    }

    protected function save(Request $request, array $def, Model $item): void
    {
        $rules = [];
        foreach ($def['fields'] as $f) {
            if ($f[1] === 'heading') {
                continue;
            }
            $rules[$f[0]] = str_replace('{id}', (string) ($item->id ?? 'NULL'), $f[3] ?? 'nullable');
            if ($f[1] === 'rows') {
                $rules[$f[0].'.*'] = 'array';
                foreach (array_keys($f['columns']) as $col) {
                    $rules[$f[0].'.*.'.$col] = 'nullable|string|max:190';
                }
            } elseif ($f[1] === 'children') {
                $rules[$f[0].'.*'] = 'array';
                foreach (['title' => 'max:190', 'content_title' => 'max:190', 'description' => 'max:50000', 'overnight' => 'max:190', 'image_one' => 'max:255', 'image_two' => 'max:255'] as $col => $max) {
                    $rules[$f[0].'.*.'.$col] = 'nullable|string|'.$max;
                }
                $rules[$f[0].'.*.is_show_first'] = 'nullable|boolean';
            }
        }
        // optional direct uploads for image fields: <name>_upload (+ <name>_alt)
        foreach ($def['fields'] as [$name, $type]) {
            if ($type === 'image') {
                $rules[$name.'_upload'] = 'nullable|file|image|mimes:jpg,jpeg,png,webp,gif|max:10240';
                $rules[$name.'_alt'] = 'nullable|required_with:'.$name.'_upload|string|min:3|max:190';
            }
        }
        $data = $request->validate($rules, [], collect($def['fields'])->mapWithKeys(fn ($f) => [$f[0].'_alt' => 'alt text for '.strtolower($f[2])])->all());
        foreach ($def['fields'] as [$name, $type]) {
            if ($type === 'image' && $request->hasFile($name.'_upload')) {
                $media = app(\App\Services\ImageService::class)->store($request->file($name.'_upload'), $data[$name.'_alt'], $request->user('admin')?->id);
                $data[$name] = $media->path;
            }
        }

        $relations = [];
        $children = [];
        foreach ($def['fields'] as $fdef) {
            [$name, $type] = $fdef;
            $value = $data[$name] ?? null;
            if ($type === 'heading') {
                continue;
            }
            if ($type === 'children') {
                $children[$name] = array_values(array_filter((array) $value, fn ($r) => filled($r['title'] ?? null) || filled($r['description'] ?? null) || filled($r['content_title'] ?? null)));

                continue;
            }
            if ($type === 'rows') {
                $cols = array_keys($fdef['columns']);
                $value = array_values(array_filter(array_map(fn ($r) => array_map(fn ($c) => trim((string) ($r[$c] ?? '')), array_combine($cols, $cols)), (array) $value), fn ($r) => filled($r[$cols[0]])));
                $item->{$name} = $value ?: null;

                continue;
            }
            if ($type === 'checkbox') {
                $value = $request->boolean($name);
            } elseif ($type === 'lines') {
                $value = $value === null ? null : array_values(array_filter(array_map('trim', preg_split('/\R/', $value))));
                $value = $value ?: null;
            } elseif ($type === 'json') {
                $value = $value ? json_decode($value, true) : null;
            } elseif ($type === 'relation_many') {
                if (method_exists($item, $name)) {
                    $relations[$name] = array_values($value ?? []);

                    continue;
                }
                $value = array_values($value ?? []);
            } elseif ($type === 'html') {
                $value = $this->sanitizeHtml($value);
            } elseif ($name === 'sort_order' && $value === null) {
                // blank order → add to the end of the list
                $value = $item->exists ? (int) $item->sort_order : ((int) $item->newQuery()->max('sort_order')) + 1;
            }
            $item->{$name} = $value;
        }
        if ($item->isFillable('slug') && blank($item->slug)) {
            $item->slug = Str::slug($item->title ?? $item->name ?? Str::random(8));
        }

        DB::transaction(function () use ($item, $relations, $children) {
            $item->save();
            foreach ($children as $rel => $rows) {
                $item->{$rel}()->delete();
                foreach ($rows as $n => $r) {
                    $item->{$rel}()->create([
                        'day_number' => $n + 1,
                        'day_label' => trim((string) ($r['day_label'] ?? '')) ?: null,
                        'title' => trim((string) ($r['title'] ?? '')),
                        'content_title' => trim((string) ($r['content_title'] ?? '')) ?: null,
                        'description' => $this->sanitizeHtml(trim((string) ($r['description'] ?? ''))) ?: null,
                        'overnight' => trim((string) ($r['overnight'] ?? '')) ?: null,
                        'image_one' => trim((string) ($r['image_one'] ?? '')) ?: null,
                        'image_two' => trim((string) ($r['image_two'] ?? '')) ?: null,
                        'is_show_first' => ! empty($r['is_show_first']),
                    ]);
                }
            }
            foreach ($relations as $rel => $ids) {
                $item->{$rel}()->sync($ids);
            }
        });
        Setting::flush();
    }

    public function sanitizeHtmlPublic(?string $html): ?string
    {
        return $this->sanitizeHtml($html);
    }

    /** Allow-list HTML for editor fields (headings, paragraphs, lists, links, emphasis, images, tables). */
    protected function sanitizeHtml(?string $html): ?string
    {
        if ($html === null) {
            return null;
        }
        $html = preg_replace('#<(script|style|iframe|object|embed|form)[^>]*>.*?</\1>#is', '', $html);
        $html = strip_tags($html, '<h2><h3><h4><h5><h6><p><br><ul><ol><li><a><strong><b><em><i><img><blockquote><table><thead><tbody><tr><th><td><hr>');
        $html = preg_replace('/\son\w+\s*=\s*("[^"]*"|\'[^\']*\'|[^\s>]+)/i', '', $html);
        $html = preg_replace('/(href|src)\s*=\s*(["\'])\s*javascript:[^"\']*\2/i', '$1="#"', $html);

        return $html;
    }

    public function destroy(string $resource, int $id): RedirectResponse
    {
        $def = $this->def($resource);
        $def['model']::findOrFail($id)->delete();

        return redirect()->route('admin.resource.index', $resource)->with('status', $def['singular'].' deleted.');
    }

    public function duplicate(string $resource, int $id): RedirectResponse
    {
        $def = $this->def($resource);
        abort_unless($def['duplicate'] ?? false, 404);
        $orig = $def['model']::findOrFail($id);
        $copy = $orig->replicate();
        $copy->title = $orig->title.' (copy)';
        $copy->slug = $orig->slug.'-copy-'.Str::lower(Str::random(4));
        $copy->is_published = false;
        $copy->save();
        if (method_exists($orig, 'itineraryDays')) {
            foreach ($orig->itineraryDays as $d) {
                $copy->itineraryDays()->create($d->only(['day_number', 'day_label', 'title', 'content_title', 'description', 'overnight', 'image_one', 'image_two', 'is_show_first']));
            }
        }
        if (method_exists($orig, 'categories')) {
            $copy->categories()->sync($orig->categories()->pluck('tour_categories.id'));
        }

        return redirect()->route('admin.resource.edit', [$resource, $copy->id])->with('status', 'Duplicated — the copy is unpublished.');
    }

    public function toggle(Request $request, string $resource, int $id): RedirectResponse
    {
        $def = $this->def($resource);
        $field = $request->string('field')->value();
        abort_unless(in_array($field, $def['toggles'] ?? [], true), 422);
        $item = $def['model']::findOrFail($id);
        $item->{$field} = ! $item->{$field};
        $item->save();

        return back()->with('status', Str::headline($field).' updated.');
    }

    public function reorder(Request $request, string $resource): RedirectResponse
    {
        $def = $this->def($resource);
        abort_unless($def['reorder'] ?? false, 404);
        $ids = array_map('intval', (array) $request->input('order', []));
        DB::transaction(function () use ($def, $ids) {
            foreach ($ids as $pos => $id) {
                $def['model']::whereKey($id)->update(['sort_order' => $pos + 1]);
            }
        });

        return back()->with('status', 'Order saved.');
    }

    public static function cell(Model $item, string $path): string
    {
        $value = data_get($item, $path);
        if (is_bool($value) || in_array($path, ['is_published', 'is_featured', 'is_active', 'is_verified'], true)) {
            return $value ? 'Yes' : 'No';
        }
        if ($value instanceof \DateTimeInterface) {
            return $value->format('j M Y');
        }

        return Str::limit((string) (is_array($value) ? implode(', ', Arr::flatten($value)) : $value), 70);
    }
}
