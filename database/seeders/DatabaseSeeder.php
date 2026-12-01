<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /** Seeds the site with content imported from the live dreamtripsireland.com (2026-12-01). */
    public function run(): void
    {
        $this->call([
            AdminUserSeeder::class,
            TourCategorySeeder::class,
            DestinationSeeder::class,
            PackageSeeder::class,
            PageSeeder::class,
            FaqSeeder::class,
            TestimonialSeeder::class,
            PostSeeder::class,
            QuizSeeder::class,
        ]);
    }
}
