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
            $this->error('Set the token and Location ID in Admin > GoHighLevel (or GHL_API_TOKEN and GHL_LOCATION_ID in .env) first.');

            return self::FAILURE;
        }
        try {
            $location = $ghl->ping();
            $this->info('Connected to location: '.($location['name'] ?? GoHighLevel::currentLocationId()));

            $id = $ghl->upsertContact([
                'locationId' => GoHighLevel::currentLocationId(),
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
