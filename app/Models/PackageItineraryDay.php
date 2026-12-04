<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PackageItineraryDay extends Model
{
    protected function casts(): array
    {
        return ['is_show_first' => 'boolean'];
    }

    /** Content as safe HTML: editor HTML is kept (it is sanitised on save), plain text from the original import gets paragraph breaks. */
    public function contentHtml(): string
    {
        $t = (string) $this->description;

        return $t === strip_tags($t) ? nl2br(e($t)) : $t;
    }

    protected $fillable = ['package_id', 'day_number', 'day_label', 'title', 'description', 'overnight', 'content_title', 'image_one', 'image_two', 'is_show_first'];
}
