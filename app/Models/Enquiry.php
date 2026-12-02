<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Enquiry extends Model
{
    public const STATUSES = ['new' => 'New', 'contacted' => 'Contacted', 'quoted' => 'Quoted', 'won' => 'Won', 'lost' => 'Lost'];

    protected $fillable = [
        'form_key', 'form_name', 'status', 'first_name', 'last_name', 'email', 'phone_country_code', 'phone_raw', 'phone_e164',
        'travel_date', 'group_size', 'tour_type', 'travel_period', 'destination_country', 'nights', 'budget', 'second_quote',
        'special_requests', 'quiz_answers', 'package_id', 'package_name', 'cta_button', 'cta_location',
        'consent_given', 'consent_text', 'consent_version', 'consent_at', 'ip_address', 'user_agent', 'page_url',
        'first_touch', 'latest_touch', 'ghl_status', 'ghl_contact_id', 'ghl_error', 'ghl_attempts', 'ghl_synced_at', 'actioned_at',
        'sheet_status', 'sheet_error', 'sheet_synced_at',
    ];

    /** CRM tag for the popup button the visitor clicked, e.g. "button: header - enquire". Null when the form wasn't opened from a button. */
    public function ctaTag(): ?string
    {
        if (! $this->cta_button) {
            return null;
        }
        $parts = array_filter([$this->cta_location, $this->cta_button]);

        return \Illuminate\Support\Str::lower(\Illuminate\Support\Str::limit('button: '.implode(' - ', $parts), 100, ''));
    }

    protected function casts(): array
    {
        return [
            'travel_date' => 'date',
            'quiz_answers' => 'array',
            'first_touch' => 'array',
            'latest_touch' => 'array',
            'consent_given' => 'boolean',
            'consent_at' => 'datetime',
            'ghl_synced_at' => 'datetime',
            'sheet_synced_at' => 'datetime',
            'actioned_at' => 'datetime',
        ];
    }

    public function package(): BelongsTo
    {
        return $this->belongsTo(Package::class);
    }

    public function notes(): HasMany
    {
        return $this->hasMany(EnquiryNote::class)->latest();
    }

    public function fullName(): string
    {
        return trim($this->first_name.' '.$this->last_name);
    }
}
