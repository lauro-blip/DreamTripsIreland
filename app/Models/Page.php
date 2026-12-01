<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Arr;

/**
 * A page's editable copy. Designed pages store section content in `content` (JSON, keyed by
 * section → field), text pages (legal) use `body` (HTML). Read in Blade with $page->c('hero.title').
 */
class Page extends Model
{
    protected $fillable = ['slug', 'title', 'template', 'content', 'body', 'seo_title', 'meta_description', 'og_image', 'noindex', 'is_published'];

    protected function casts(): array
    {
        return ['content' => 'array', 'noindex' => 'boolean', 'is_published' => 'boolean'];
    }

    public function c(string $path, mixed $default = null): mixed
    {
        return Arr::get($this->content ?? [], $path, $default);
    }

    public static function bySlug(string $slug): self
    {
        return static::query()->where('slug', $slug)->first() ?? new static(['slug' => $slug, 'title' => '', 'content' => []]);
    }
}
