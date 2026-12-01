<?php

namespace App\Console\Commands;

use App\Jobs\SyncEnquiryToSheet;
use App\Models\Enquiry;
use App\Services\GoogleSheet;
use Illuminate\Console\Command;

/** Sends enquiries to the Google Sheet log (all, or only ones not yet synced). Safe to re-run: the script skips known Enquiry IDs. */
class SheetsSync extends Command
{
    protected $signature = 'sheets:sync {--all : Also re-send enquiries already marked as synced}';

    protected $description = 'Add existing enquiries to the Google Sheet log';

    public function handle(): int
    {
        if (! GoogleSheet::enabled()) {
            $this->error('Google Sheet is not configured (Admin > Google Sheet, or GOOGLE_SHEET_WEBHOOK_URL / GOOGLE_SHEET_SECRET).');

            return self::FAILURE;
        }
        $q = Enquiry::query()->orderBy('id');
        if (! $this->option('all')) {
            $q->where('sheet_status', '!=', 'synced');
        }
        $n = 0;
        $q->each(function (Enquiry $e) use (&$n) {
            SyncEnquiryToSheet::dispatchSync($e->id);
            $n++;
        });
        $this->info("Sent {$n} enquiries.");

        return self::SUCCESS;
    }
}
