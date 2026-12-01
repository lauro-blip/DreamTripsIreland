<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class QuizOption extends Model
{
    protected $fillable = ['quiz_step_id', 'label', 'value', 'icon', 'is_active', 'sort_order'];

    protected $casts = ['is_active' => 'boolean'];
}
