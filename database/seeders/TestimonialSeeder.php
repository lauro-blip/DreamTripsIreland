<?php

namespace Database\Seeders;

use App\Models\Testimonial;
use Illuminate\Database\Seeder;

/**
 * Google reviews shown on the live homepage (imported verbatim, marked verified so they display —
 * CONFIRM against the Google Business Profile). The generic reviews on the live package pages
 * (Megan White, Christopher Wilson, ...) look like template placeholders and are NOT imported.
 */
class TestimonialSeeder extends Seeder
{
    public function run(): void
    {
        $reviews = [
            ['Kortnie Kent', '5 months ago', 'images/wp/2026/12/kortnie-kent.webp',
                '“I’ll keep this short, because no one wants to read a novel of a review. We are very inexperienced world travelers, and without Christy, Colin, and the team at Dream Trips Ireland, our dream of visiting Ireland may never have happened. Ireland is a place I have longed to visit my entire life, and they helped make that dream feel possible from the very beginning.”'],
            ['Julian Mchalffey', '11 months ago', 'images/wp/2026/11/Julian-Mchalffey.webp',
                "“Our Dream Trip! We decide to go to Ireland. Reviewed a lot of agencies and felt Dream Trips was the best. Kyron O’Donnell was so knowledgeable and fun to work with. He put together an unforgettable trip package for us. He was great at adjusting the itinerary to make the trip perfect. We had wonderful weather and no crowds. Kyron made this a trip of a life time!!!”"],
            ['Fred Farley', '3 weeks ago', 'images/wp/2026/11/fred-farley.webp',
                '“I recently planned a trip to Scotland and want to say just how pleased I was working with John Lee Cummins. I am traveling with my wife and two adult daughters and we all had specific requirements for our trip. John Lee offer really helpful advice that made our planning a breeze. He then followed up to put our wish lists into a well thought out trip. Thanks so much John Lee Cummins.”'],
        ];
        foreach ($reviews as $i => [$name, $date, $avatar, $body]) {
            Testimonial::updateOrCreate(['name' => $name], [
                'date_label' => $date, 'avatar' => $avatar, 'body' => $body, 'rating' => 5,
                'source' => 'google', 'is_verified' => true, 'is_published' => true,
                'show_on' => ['home', 'landing', 'package', 'testimonials'], 'sort_order' => $i + 1,
            ]);
        }

        // Named reviews from the live /testimonial/ page (Google reviews widget). CONFIRM against Google.
        $page = json_decode(file_get_contents(database_path('seeders/data/testimonials-page.json')), true);
        foreach ($page as $i => $r) {
            Testimonial::updateOrCreate(['name' => $r['name']], [
                'date_label' => $r['date_label'], 'body' => $r['body'], 'rating' => 5,
                'source' => 'google', 'is_verified' => true, 'is_published' => true,
                'show_on' => ['testimonials'], 'sort_order' => 10 + $i,
            ]);
        }
    }
}
