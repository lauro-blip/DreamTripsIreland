<?php

namespace Database\Seeders;

use App\Models\TourCategory;
use Illuminate\Database\Seeder;

class TourCategorySeeder extends Seeder
{
    public function run(): void
    {
        $selfDrive = ['Rental Car With Insurance', 'Explore at Your Pace', 'Boutique Accommodations', '7 Days a Week Support'];
        $chauffeur = ['Expert Local Guide', 'Dedicated Local Driver', 'Boutique Accommodations', '7 Days a Week Support'];
        $coach = ['Expert Local Guide', 'Coach transport & luggage service', 'Curated sightseeing & free time', '7 Days a Week Support'];

        $top = [
            ['name' => 'Self Drive', 'slug' => 'self-drive', 'tagline' => 'Explore at your own pace', 'icon' => 'car-2', 'landing_path' => '/self-drive/', 'default_inclusions' => $selfDrive, 'image' => 'images/wp/2026/05/Rectangle-3069-2.webp', 'sort_order' => 1],
            ['name' => 'Chauffeur Driven', 'slug' => 'chauffeur-driven', 'tagline' => 'Luxury & Exclusivity', 'icon' => 'car11', 'landing_path' => '/private-escorted/', 'default_inclusions' => $chauffeur, 'image' => 'images/wp/2026/05/Rectangle-3069-4.webp', 'sort_order' => 2],
            ['name' => 'Coach Tours', 'slug' => 'coach-tours', 'tagline' => 'Guided Group experiences', 'icon' => 'svg:bus', 'landing_path' => '/coach-tours/', 'default_inclusions' => $coach, 'image' => 'images/wp/2026/05/Rectangle-3069-3.webp', 'sort_order' => 3],
        ];
        foreach ($top as $c) {
            TourCategory::updateOrCreate(['slug' => $c['slug']], $c);
        }

        $coachId = TourCategory::where('slug', 'coach-tours')->value('id');
        $children = [
            ['name' => 'Small Group Coach Tours', 'slug' => 'small-coach-tours', 'landing_path' => '/coach-tours-small-group/', 'sort_order' => 1],
            ['name' => 'Large Group Coach Tours', 'slug' => 'large-coach-tours', 'landing_path' => '/coach-tours-large-group/', 'sort_order' => 2],
            ['name' => 'New Coach Tours', 'slug' => 'new-coach-tours', 'landing_path' => '/new-coach-tours/', 'sort_order' => 3],
        ];
        foreach ($children as $c) {
            TourCategory::updateOrCreate(['slug' => $c['slug']], $c + ['parent_id' => $coachId, 'default_inclusions' => $coach, 'icon' => 'svg:bus', 'tagline' => 'Guided Group experiences']);
        }
    }
}
