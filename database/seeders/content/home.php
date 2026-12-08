<?php

/*
| Homepage copy, imported verbatim from the live site (2026-12-01).
| Stored in pages.content (slug "home") and editable in /admin/pages/home.
| Statistics marked CONFIRM are unverified — see docs/reference/CONTENT_TO_CONFIRM.md.
*/

return [
    'hero' => [
        'review_pill' => 'Excellent • 213 + Reviews on Google', // CONFIRM review count
        'title' => 'Discover the Best Value',
        'title_highlight' => 'Vacation to Ireland',
        'subtitle' => 'Explore 100s of Deals Today',
        'image' => 'images/wp/2026/06/moher.webp',
        // shown at the bottom of the quiz box (client request 2026-12-01; on the live site they sit under the quiz in the hero)
        'quiz_points' => [
            ['icon' => 'padlock-1', 'text' => 'Zero Obligation'],
            ['icon' => 'shield', 'text' => '100% Free'],
            ['icon' => 'hours-support', 'text' => '24hr Response'],
        ],
    ],
    'trust' => [
        'items' => [
            ['icon' => 'map-marker1', 'title' => 'Prioritizing Your Safety', 'text' => 'Highest safety standards', 'mobile' => true, 'desktop' => true],
            ['icon' => 'badge', 'title' => 'Local Travel Experts', 'text' => 'Expert local knowledge', 'mobile' => false, 'desktop' => true],
            ['icon' => 'badge', 'title' => 'Certified Guides', 'text' => 'First-aid trained & licensed', 'mobile' => true, 'desktop' => false],
            ['icon' => 'clock-1', 'title' => '15+ Years Experience', 'text' => 'Since 2010', 'mobile' => true, 'desktop' => true], // CONFIRM
            ['icon' => 'svg:headset', 'title' => '24/7 Support', 'text' => 'Always here for you', 'mobile' => true, 'desktop' => true],
        ],
    ],
    'why_book' => [
        'eyebrow' => 'Why Book with Dream trips ireland',
        'title' => 'Ireland Getaways,',
        'title_highlight' => 'Vacation Packages & Tours',
        'paragraphs' => [
            'Dream Trips Ireland is a travel company specializing in tailor-made package trips across Ireland. Our team, made up of Irish natives, has unmatched insider knowledge of Ireland’s hidden gems and must-see destinations.',
            'With their deep understanding of Irish culture, history, and landscapes, you’ll experience the true essence of Ireland like a local. From Malin Head to Mizen Head, our tours cover every base imaginable.',
        ],
        'image' => 'images/wp/2026/06/day-71.webp',
        'image_alt' => 'Dublin’s River Liffey quays at sunset',
        'features' => [
            ['icon' => 'clipboard11', 'title' => 'Irish-Owned Since 2010', 'text' => 'Trusted local experts with years of experience creating unforgettable Irish journeys.'],
            ['icon' => 'Safe-house', 'title' => '100% Customizable Itineraries', 'text' => 'Every trip is tailored to your interests, travel style, and budget.'],
            ['icon' => 'phone-handset', 'title' => '7 Days a Week Support', 'text' => 'Travel with confidence knowing help is available whenever you need it.'],
        ],
        'button' => 'Get a free quote',
    ],
    'experience' => [
        'eyebrow' => 'Travel your way',
        'title' => 'Choose Your Irish Experience',
        'text' => 'Whether you crave independence or prefer the comfort of a guide, we have the perfect way for you to discover Ireland.',
        'cards' => [
            ['title' => 'Self Drive Trips', 'tagline' => 'Explore at your own pace', 'icon' => 'car-2', 'image' => 'images/wp/2026/05/Rectangle-3069-2.webp', 'url' => '/self-drive/', 'quote_modal' => 'self_drive_quote', 'question_modal' => 'self_drive_question',
                'text' => 'A self drive vacation with 7 days a week back up and peace of mind! A self drive vacation to Ireland allows you the freedom to explore Ireland at your pace…'],
            ['title' => 'Coach Tours', 'tagline' => 'Guided Group experiences', 'icon' => 'svg:bus', 'image' => 'images/wp/2026/05/Rectangle-3069-3.webp', 'url' => '/coach-tours/', 'quote_modal' => 'coach_quote', 'question_modal' => 'coach_question',
                'text' => 'Our coach tours are renowned for the newest line of buses with the best guides Ireland has to offer. Luxury comfort with breathtaking landscapes…'],
            ['title' => 'Chauffeur Driven', 'tagline' => 'Luxury & Exclusivity', 'icon' => 'car11', 'image' => 'images/wp/2026/05/Rectangle-3069-4.webp', 'url' => '/private-escorted/', 'quote_modal' => 'chauffeur_quote', 'question_modal' => 'chauffeur_question',
                'text' => 'Sit back and relax. Our escorted tours include a tour guide who will drive you to all of Ireland’s best tourist attractions. A great way to see Ireland from a…'],
        ],
    ],
    'featured' => [
        'eyebrow' => 'Handpicked itineraries',
        'title' => 'Featured Packages',
        'text' => 'Every journey is fully customizable. These are our most loved itineraries, perfected over years of delighting travellers.',
        'rows' => [
            ['category' => 'self-drive', 'eyebrow' => 'Drive Ireland Your Way', 'title' => 'Self-Drive Tours Packages', 'bg' => 'beige', 'modal' => 'self_drive_quote',
                'text' => 'Experience Ireland on your own terms with a self-drive vacation. Enjoy the freedom to travel at your own pace, backed by expert support seven days a week for complete peace of mind.',
                'stats' => [['value' => 15, 'suffix' => '+', 'label' => 'Routes Available'], ['value' => 'Bespoke', 'suffix' => '', 'label' => 'Handpicked Stays'], ['value' => 100, 'suffix' => '%', 'label' => 'Customizable']]],
            ['category' => 'chauffeur-driven', 'eyebrow' => 'Luxury. Comfort. Effortless.', 'title' => 'Chauffeur Driven Packages', 'bg' => 'white', 'modal' => 'chauffeur_quote',
                'text' => 'Explore Ireland without the hassle of driving. Our chauffeur-driven packages combine luxury, flexibility, and expert local knowledge for a truly effortless travel experience.',
                'stats' => [['value' => 15, 'suffix' => '+', 'label' => 'Private Tours'], ['value' => 'Bespoke', 'suffix' => '', 'label' => 'Handpicked Stays'], ['value' => 100, 'suffix' => '%', 'label' => 'Customizable']]],
            ['category' => 'coach-tours', 'eyebrow' => 'Guided. Comfortable. Memorable.', 'title' => 'Coach Tours Packages', 'bg' => 'beige', 'modal' => 'coach_quote',
                'text' => 'Discover the best of Ireland on a fully guided coach tour. Travel in comfort, visit iconic landmarks and hidden gems, and enjoy a stress-free journey with expert guides and like-minded travelers.',
                'stats' => [['value' => 20, 'suffix' => '+', 'label' => 'Tour Options'], ['value' => 'Bespoke', 'suffix' => '', 'label' => 'Handpicked Stays'], ['value' => 98, 'suffix' => '%', 'label' => 'Guest Satisfaction']]], // CONFIRM 98%
        ],
    ],
    'why_choose' => [
        'eyebrow' => 'The Dream Trips Difference',
        'title' => 'Why Choose Us',
        'text' => 'Enjoy a seamless Irish getaway with expertly planned journeys, handpicked stays, and personalized service from start to finish.',
        'cards' => [
            ['icon' => 'svg:headphones', 'title' => "7 Days a Week\nSupport", 'text' => 'Our team is available around the clock, ensuring seamless travel from departure to return.'],
            ['icon' => 'map1', 'title' => "Customizable\nItineraries", 'text' => 'Every trip is tailored to your interests, pace, and budget — no cookie-cutter tours here.'],
            ['icon' => 'shield', 'title' => "Safety-First\nApproach", 'text' => 'Your comfort and peace of mind guide every journey.'],
            ['icon' => 'users', 'title' => "Experienced Local\nGuides", 'text' => 'Our Irish-born guides share insider knowledge you simply won’t find in any guidebook.'],
        ],
        'button' => 'Get Instant Quote',
    ],
    'lifetime' => [
        'title' => 'A Lifetime Experience.',
        'subtitle' => 'Fulfill Your Bucket List',
        'image' => 'images/wp/2026/02/embark1.webp',
        'stats' => [ // CONFIRM all four figures
            ['icon' => 'map-marker1', 'value' => 214, 'label' => 'Irish Locations'],
            ['icon' => 'car11', 'value' => 149, 'label' => 'Tours'],
            ['icon' => 'svg:user-tie', 'value' => 12, 'label' => 'Personal Advisors'],
            ['icon' => 'hours-support', 'value' => 7, 'label' => 'Days Support'],
        ],
        'button' => 'Get Free Quote',
    ],
    'easy' => [
        'eyebrow' => 'Every detail expertly handled.',
        'title' => 'What Makes Traveling With Us So Easy',
        'text' => 'Travel Ireland without the worry. Dream Trips Ireland handles the details, locks in great rates, and expertly arranges everything from transportation to accommodations—so you can focus on the moments that make the journey unforgettable.',
        'with' => [
            'kicker' => '213+ Satisfied Travelers', // CONFIRM
            'title' => 'With Dream Trips Ireland',
            'image' => 'images/wp/2023/11/group-tour-photo-683996700c667.webp',
            'items' => [
                ['title' => 'Expert Planning', 'text' => 'Carefully crafted itineraries by Ireland specialists'],
                ['title' => 'Insider Access', 'text' => 'Local guides and exclusive venue partnerships'],
                ['title' => 'Transparent Pricing', 'text' => 'Fast quotes with no hidden surprises'],
                ['title' => 'Total Flexibility', 'text' => 'Tours designed for any group size'],
            ],
            'button' => 'Start Your Journey Now',
        ],
        'diy' => [
            'kicker' => 'Common DIY Challenges',
            'title' => 'Doing it',
            'title_highlight' => 'Yourself',
            'items' => [
                ['title' => 'Hours of Planning', 'text' => 'Hours spent researching routes and availability'],
                ['title' => 'No Priority Access', 'text' => 'Miss out on pre-booked slots at popular sites'],
                ['title' => 'Schedule Chaos', 'text' => 'Risk cramming too much into limited time'],
                ['title' => 'Limited Connections', 'text' => 'Fewer options without supplier relationships'],
            ],
            'button' => 'Let Us Handle It Instead',
        ],
    ],
    'faq' => [
        'eyebrow' => 'Good to know','title' => 'Frequently Asked Questions'],
    'testimonials' => [
        'eyebrow' => 'Traveler stories',
        'title' => 'What Our Travelers Say',
        'summary' => 'Excellent • 213+ Reviews on Google', // CONFIRM
        'image' => 'images/wp/2026/02/hero-clifss2.webp',
    ],
    'steps' => [
        'title' => "3 Easy Steps to Book\nYour Ireland Tour",
        'text' => 'Enjoy a stress-free Irish journey with every detail expertly arranged.',
        'items' => [
            ['number' => '01', 'icon' => 'clipboard11', 'title' => 'Get Your Free Quote', 'text' => 'Share your travel plans and preferences—we’ll craft a quote just for you.'],
            ['number' => '02', 'icon' => 'map1', 'title' => 'Review Your Itinerary', 'text' => 'Receive a personalized itinerary with pricing, tailored to your unique journey.'],
            ['number' => '03', 'icon' => 'shield', 'title' => 'Travel With Confidence', 'text' => 'We manage your hotels, transport, and experiences—so you can simply arrive and enjoy Ireland.'],
        ],
        'button' => 'Start Your Ireland Dream Trip',
    ],
    'discover' => [
        'title' => 'Discover the Best of Ireland',
        'text' => 'An inside look at the landscapes, culture, and unforgettable experiences that await you on our expertly guided journeys.',
        'tiles' => [
            ['region' => 'CO. Clare', 'title' => 'Cliffs of Moher', 'image' => 'images/wp/2026/12/gallery-cliffs-of-moher.webp'],
            ['region' => 'West Coast', 'title' => 'Wild Atlantic Way', 'image' => 'images/wp/2026/12/gallery-wild-atlantic-way.webp'],
            ['region' => 'N. Ireland', 'title' => 'Giant\'s Causeway', 'image' => 'images/wp/2026/12/gallery-giants-causeway.webp'],
            ['region' => 'CO. Kerry', 'title' => 'Ring of Kerry', 'image' => 'images/wp/2026/12/gallery-ring-of-kerry.webp'],
            ['region' => 'CO. Mayo', 'title' => 'Ashford Castle', 'image' => 'images/wp/2026/02/gallery5.webp'],
            ['region' => 'Ireland', 'title' => 'Loughcrew Cairns', 'image' => 'images/wp/2026/12/gallery-loughcrew-cairns.webp'],
        ],
    ],
    'payments' => [
        'title' => "Easy Group Payments\nNo More Headaches",
        'text' => 'Planning a group trip shouldn’t mean chasing everyone for payments. Our easy-to-use online payment system removes the hassle of collecting money from your group.',
        'cards' => [
            ['icon' => 'save-money', 'title' => 'No More Payment Headaches', 'text' => 'Let each traveler pay securely online—no more chasing or managing group payments.'],
            ['icon' => 'padlock-1', 'title' => "Secure &\nConvenient", 'text' => 'Fast, safe, and hassle-free transactions.'],
            ['icon' => 'stopwatch', 'title' => 'Instant Booking Confirmation', 'text' => 'Once your group is set, bookings are confirmed immediately.'],
            ['icon' => 'wallet', 'title' => 'Flexible Payment Options', 'text' => 'Choose the payment method that works best, making it easier for everyone.'],
        ],
        'button' => 'Get Quote Now!',
    ],
    'featured_in' => [
        'title' => 'We Are Featured In', // CONFIRM: logos appear to be sister brands, not press
        'logos' => [
            'images/wp/2026/05/Layer_1-3.webp',
            'images/wp/2026/05/Go-Irish-Tours-Logo-min-1-1-1-2-3-1.webp',
            'images/wp/2026/05/logo.webp',
            'images/wp/2026/05/Go-Irish-Tours-Logo-min-1-1-1-2-3.webp',
            'images/wp/2026/05/grt-white.webp',
            'images/wp/2026/05/white-logo-1.webp',
            'images/wp/2026/05/Go-Irish-Tours-Logo-min-1-1-1-2-2-1.webp',
            'images/wp/2026/05/gold-logo-1-2.webp',
            'images/wp/2026/05/Go-Irish-Tours-Logo-min-1-1-1-2-1.webp',
        ],
    ],
    'blog' => [
        'eyebrow' => 'Plan your trip','title' => 'Explore Our Travel Guide'],
];
