<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Media extends Model
{
    protected $table = 'media';

    protected $fillable = ['path', 'original_name', 'mime', 'size', 'width', 'height', 'variants', 'alt', 'uploaded_by'];

    protected function casts(): array
    {
        return ['variants' => 'array'];
    }

    public function url(): string
    {
        return asset($this->path);
    }
}
