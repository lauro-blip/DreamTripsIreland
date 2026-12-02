<?php

namespace App\Console\Commands;

use App\Services\GoHighLevel;
use Illuminate\Console\Command;

class GhlSetup extends Command
{
    protected $signature = 'ghl:setup';

    protected $description = 'Create the GoHighLevel custom contact fields this site uses (safe to run repeatedly).';

    public function handle(GoHighLevel $ghl): int
    {
        if (! GoHighLevel::configured()) {
            $this->error('Set the token and Location ID in Admin > GoHighLevel (or GHL_API_TOKEN and GHL_LOCATION_ID in .env) first.');

            return self::FAILURE;
        }
        try {
            [$created, $existing] = $ghl->ensureCustomFields();
        } catch (\Throwable $e) {
            $this->error('GoHighLevel request failed: '.$e->getMessage());

            return self::FAILURE;
        }
        $this->info(count($created).' field(s) created, '.count($existing).' already existed.');
        foreach ($created as $name) {
            $this->line("  <fg=green>+ created</> {$name}");
        }
        foreach ($existing as $name) {
            $this->line("  <fg=gray>= exists</>  {$name}");
        }
        $this->info('Field IDs saved to settings (ghl_field_map).');

        return self::SUCCESS;
    }
}
