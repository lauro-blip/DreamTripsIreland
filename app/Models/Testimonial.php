<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

class Testimonial extends Model
{
    protected $fillable = ['name', 'location', 'date_label', 'rating', 'title', 'body', 'avatar', 'source', 'is_verified', 'is_published', 'show_on', 'sort_order'];

    protected function casts(): array
    {
        return ['show_on' => 'array', 'is_verified' => 'boolean', 'is_published' => 'boolean'];
    }

    /** Only verified, published reviews are ever shown publicly. */
    public function scopeVisible(Builder $q, ?string $placement = null): Builder
    {
        $q->where('is_published', true)->where('is_verified', true)->orderBy('sort_order')->orderBy('id');
        if ($placement) {
            $q->whereJsonContains('show_on', $placement);
        }

        return $q;
    }
}
