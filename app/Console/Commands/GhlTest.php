<?php

namespace App\Console\Commands;

use App\Services\GoHighLevel;
use Illuminate\Console\Command;

class GhlTest extends Command
{
    protected $signature = 'ghl:test {--email=website-test@dreamtripsireland.invalid : Email for the test contact}';

    protected $description = 'Verify the GoHighLevel connection and create/update a clearly labelled test contact.';

    public function handle(GoHighLevel $ghl): int
    {
        if (! GoHighLevel::configured()) {
            $this->error('GHL_API_TOKEN and GHL_LOCATION_ID must be set in .env first.');

            return self::FAILURE;
        }
        try {
            $location = $ghl->ping();
            $this->info('Connected to location: '.($location['name'] ?? config('site.ghl.location_id')));

            $id = $ghl->upsertContact([
                'locationId' => config('site.ghl.location_id'),
                'firstName' => 'TEST',
                'lastName' => 'Website Integration (safe to delete)',
                'email' => $this->option('email'),
                'source' => 'Website: ghl:test',
                'tags' => ['website test'],
            ]);
            $this->info("Test contact created/updated: {$id}");
        } catch (\Throwable $e) {
            $this->error('GoHighLevel request failed: '.$e->getMessage());

            return self::FAILURE;
        }

        return self::SUCCESS;
    }
}
