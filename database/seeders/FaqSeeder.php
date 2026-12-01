<?php

namespace Database\Seeders;

use App\Models\Faq;
use Illuminate\Database\Seeder;

/** Homepage FAQs, verbatim from the live site. */
class FaqSeeder extends Seeder
{
    public function run(): void
    {
        $faqs = [
            ['What makes DreamTrips Ireland different from other tour companies?', 'We’re Irish-founded and Irish-run. Our team of local experts crafts bespoke itineraries that go beyond the tourist trail. With 15+ years of experience and 213+ five-star reviews, we offer authentic experiences you won’t find elsewhere.'],
            ['Can I customize my tour itinerary?', 'Absolutely! Every tour is fully customizable. Tell us your interests, pace, and budget, and we’ll design a tailor-made journey that’s perfect for you — from castle stays to coastal drives.'],
            ['What\'s included in the tour packages?', 'Our packages typically include accommodation, transport (chauffeur, rental car, or coach), curated activities, and 24/7 support. Flights and meals can be added based on your preference.'],
            ['How far in advance should I book?', 'We recommend booking 3-6 months in advance for peak season (May–September). However, we can often accommodate shorter notice bookings. Contact us and we’ll make it work!'],
            ['Do you offer group tours or just private?', 'We offer both! Choose from private chauffeur-driven tours, self-drive adventures, small guided group tours, or fully bespoke experiences for families, couples, and corporate groups.'],
            ['Is Ireland safe for tourists?', 'Ireland is one of the safest countries in the world for tourists. Our guides are certified in first aid and safety protocols, and we maintain 24/7 support throughout your trip.'],
        ];
        foreach ($faqs as $i => [$q, $a]) {
            Faq::updateOrCreate(['group' => 'home', 'question' => $q], ['answer' => $a, 'sort_order' => $i + 1]);
        }
    }
}
