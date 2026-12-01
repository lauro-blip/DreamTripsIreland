<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PackageItineraryDay extends Model
{
    protected $fillable = ['package_id', 'day_number', 'title', 'description', 'overnight'];
}
