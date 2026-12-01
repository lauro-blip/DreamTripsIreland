<?php

namespace Database\Seeders;

use App\Models\Destination;
use Illuminate\Database\Seeder;

class DestinationSeeder extends Seeder
{
    public function run(): void
    {
        foreach ([['Ireland', 'ireland', 1], ['Scotland', 'scotland', 2]] as [$name, $slug, $order]) {
            Destination::updateOrCreate(['slug' => $slug], ['name' => $name, 'country' => $name, 'sort_order' => $order]);
        }
    }
}
