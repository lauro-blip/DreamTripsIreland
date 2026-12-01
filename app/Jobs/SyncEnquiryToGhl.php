<?php

namespace App\Jobs;

use App\Models\Enquiry;
use App\Services\GoHighLevel;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;

class SyncEnquiryToGhl implements ShouldQueue
{
    use Queueable;

    public int $tries = 5;

    public function __construct(public int $enquiryId) {}

    /** Exponential-ish backoff between retries (seconds). */
    public function backoff(): array
    {
        return [30, 120, 600, 1800];
    }

    public function handle(GoHighLevel $ghl): void
    {
        $enquiry = Enquiry::find($this->enquiryId);
        if (! $enquiry || ! GoHighLevel::configured()) {
            return;
        }
        $enquiry->increment('ghl_attempts');
        try {
            $contactId = $ghl->syncEnquiry($enquiry);
            $enquiry->update(['ghl_status' => 'synced', 'ghl_contact_id' => $contactId, 'ghl_error' => null, 'ghl_synced_at' => now()]);
        } catch (\Throwable $e) {
            $enquiry->update(['ghl_status' => 'failed', 'ghl_error' => Str::limit($e->getMessage(), 1000)]);
            Log::warning('GHL sync failed', ['enquiry' => $enquiry->id, 'attempt' => $enquiry->ghl_attempts, 'error' => $e->getMessage()]);
            // With the sync queue driver this would surface to the visitor — never rethrow there.
            if (config('queue.default') !== 'sync') {
                throw $e;
            }
        }
    }
}
