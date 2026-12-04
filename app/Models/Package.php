<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Package extends Model
{
    protected $fillable = [
        'tour_category_id', 'destination_id', 'title', 'slug', 'legacy_wp_id', 'duration_days', 'nights',
        'original_price', 'price', 'currency', 'discount_label', 'badge', 'people_booked', 'scarcity', 'reviews_text', 'review_link', 'show_original_price', 'rating',
        'short_description', 'description', 'highlights', 'inclusions', 'inclusions_detail', 'exclusions', 'what_to_expect', 'overnights',
        'card_image', 'hero_image', 'itinerary_image', 'map_image', 'image_alt',
        'seo_title', 'meta_description', 'og_image', 'is_published', 'is_featured', 'sort_order',
    ];

    protected function casts(): array
    {
        return [
            'highlights' => 'array',
            'inclusions' => 'array',
            'inclusions_detail' => 'array',
            'exclusions' => 'array',
            'what_to_expect' => 'array',
            'overnights' => 'array',
            'original_price' => 'decimal:2',
            'price' => 'decimal:2',
            'show_original_price' => 'boolean',
            'is_published' => 'boolean',
            'is_featured' => 'boolean',
        ];
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(TourCategory::class, 'tour_category_id');
    }

    public function categories(): BelongsToMany
    {
        return $this->belongsToMany(TourCategory::class);
    }

    public function destination(): BelongsTo
    {
        return $this->belongsTo(Destination::class);
    }

    public function itineraryDays(): HasMany
    {
        return $this->hasMany(PackageItineraryDay::class)->orderBy('day_number');
    }

    public function images(): HasMany
    {
        return $this->hasMany(PackageImage::class)->orderBy('sort_order');
    }

    public function faqs(): HasMany
    {
        return $this->hasMany(PackageFaq::class)->orderBy('sort_order');
    }

    public function scopePublished(Builder $q): Builder
    {
        return $q->where('is_published', true);
    }

    public function scopeOrdered(Builder $q): Builder
    {
        return $q->orderBy('sort_order')->orderBy('id');
    }

    /** Packages belonging to a category or any of its sub-categories. */
    public function scopeInCategory(Builder $q, TourCategory|string $category): Builder
    {
        $cat = $category instanceof TourCategory ? $category : TourCategory::where('slug', $category)->first();
        if (! $cat) {
            return $q->whereRaw('1 = 0');
        }
        $ids = $cat->selfAndChildIds();

        return $q->where(fn ($w) => $w->whereIn('tour_category_id', $ids)
            ->orWhereHas('categories', fn ($c) => $c->whereIn('tour_categories.id', $ids)));
    }

    /** The struck-through "was" price is only shown when it is genuinely higher than the current price. */
    public function hasValidDiscount(): bool
    {
        return $this->show_original_price && $this->original_price && $this->price && $this->original_price > $this->price;
    }

    public function formatPrice(?string $amount): string
    {
        if ($amount === null) {
            return '';
        }
        $symbol = ['USD' => '$', 'EUR' => '€', 'GBP' => '£'][$this->currency] ?? '$';

        // the reference prints prices without thousands separators ("$1299")
        return $symbol.number_format((float) $amount, 0, '.', '');
    }

    public function url(): string
    {
        return u('/package/'.$this->slug);
    }

    public function cardInclusions(): array
    {
        return $this->inclusions ?: ($this->category?->default_inclusions ?? []);
    }

    /** "9 days · 8 nights" for the phone card; uses only the stored figures. */
    public function durationLabel(): ?string
    {
        $parts = [];
        if ($this->duration_days) {
            $parts[] = $this->duration_days.' '.\Illuminate\Support\Str::plural('day', (int) $this->duration_days);
        }
        if ($this->nights) {
            $parts[] = $this->nights.' '.\Illuminate\Support\Str::plural('night', (int) $this->nights);
        }

        return $parts ? implode(' · ', $parts) : null;
    }

    /** Overnight places in order, only when they are stored as plain place names (not hotel descriptions). */
    public function routePlaces(): array
    {
        $o = $this->overnights;
        if (! is_array($o) || ! $o || collect($o)->contains(fn ($r) => empty($r['nights']))) {
            return [];
        }

        return array_values(array_unique(array_column($o, 'place')));
    }
}
