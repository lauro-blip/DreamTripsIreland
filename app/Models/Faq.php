<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

class Faq extends Model
{
    protected $fillable = ['group', 'question', 'answer', 'sort_order', 'is_published'];

    protected function casts(): array
    {
        return ['is_published' => 'boolean'];
    }

    public function scopeFor(Builder $q, string $group): Builder
    {
        return $q->where('group', $group)->where('is_published', true)->orderBy('sort_order')->orderBy('id');
    }
}
