<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/** A saved copy of a page (Admin > Pages > History). "snapshot" holds Page::REVISION_FIELDS. */
class PageRevision extends Model
{
    public const KEEP = 30;

    protected $fillable = ['page_id', 'admin_user_id', 'snapshot', 'note'];

    protected $casts = ['snapshot' => 'array'];

    public function page(): BelongsTo
    {
        return $this->belongsTo(Page::class);
    }

    public function author(): BelongsTo
    {
        return $this->belongsTo(AdminUser::class, 'admin_user_id');
    }
}
