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
    protected $fillable = ['slug', 'title', 'template', 'is_system', 'content', 'body', 'seo_title', 'meta_description', 'og_image', 'noindex', 'is_published', 'layout'];

    /** Templates new pages can be built from in Admin > Pages (each has its own section blocks). */
    public const NEW_TEMPLATES = ['info' => 'Info page (About / Contact style)', 'style' => 'Travel-style page (Solo / Women style)', 'landing' => 'Landing page (Self Drive / Coach style)'];

    /** Page layouts the admin can pick (like WordPress "Default / Full Width / Canvas" templates). */
    public const LAYOUTS = [
        'default' => ['Default', 'Header and footer, content in the normal site width.'],
        'full_width' => ['Full Width', 'Header and footer, content stretched edge to edge.'],
        'canvas' => ['Canvas', 'Blank page: no header, footer or call-to-action bar. For landing pages.'],
    ];

    /** Addresses the site already uses; new pages cannot take them. */
    public const RESERVED = ['admin', 'all-tours', 'tours', 'package', 'blogs', 'blog-archive', 'category', 'enquiries', 'sitemap', 'robots', 'home', 'build', 'images', 'storage', 'up', 'thank-you'];

    /** Fields stored in each revision (Admin > Pages > History). */
    public const REVISION_FIELDS = ['title', 'slug', 'content', 'body', 'seo_title', 'meta_description', 'og_image', 'noindex', 'is_published', 'layout'];

    protected function casts(): array
    {
        return ['content' => 'array', 'noindex' => 'boolean', 'is_published' => 'boolean', 'is_system' => 'boolean'];
    }

    public function revisions(): \Illuminate\Database\Eloquent\Relations\HasMany
    {
        return $this->hasMany(PageRevision::class)->latest('id');
    }

    /** Saves the CURRENT (database) version to the history before it is overwritten; keeps the newest PageRevision::KEEP. */
    public function snapshot(?int $adminId, ?string $note = null): void
    {
        if (! $this->exists) {
            return;
        }
        $fresh = static::find($this->id);
        $this->revisions()->create(['admin_user_id' => $adminId, 'note' => $note, 'snapshot' => collect(self::REVISION_FIELDS)->mapWithKeys(fn ($f) => [$f => $fresh->{$f}])->all()]);
        $keep = $this->revisions()->limit(PageRevision::KEEP)->pluck('id');
        $this->revisions()->whereNotIn('id', $keep)->delete();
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
