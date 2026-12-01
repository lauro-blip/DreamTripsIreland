<?php

/*
| Main navigation + mega menus (content mirrors the live site's ElementsKit menu).
| Images are local converted paths under public/.
*/

return [

    'main' => [
        ['label' => 'Home', 'url' => '/'],
        ['label' => 'Self Drive', 'url' => '/self-drive/'],
        ['label' => 'Chauffeur Driven', 'url' => '/private-escorted/'],
        ['label' => 'Coach Tours', 'url' => '/coach-tours/', 'mega' => 'coach'],
        ['label' => 'Travel Styles', 'url' => null, 'mega' => 'styles'],
        ['label' => 'About Us', 'url' => '/about-us/', 'mega' => 'about'],
        ['label' => 'Contact Us', 'url' => '/contact-us/'],
    ],

    'mega' => [
        'coach' => [
            'feature' => [
                'title' => 'Coach Tours',
                'url' => '/coach-tours/',
                'text' => 'Discover Ireland’s beauty and culture with Dream Trips Ireland’s luxury coach tours. Enjoy breathtaking scenery, iconic landmarks, and authentic experiences, all while travelling in comfort and style.',
                'image' => 'images/wp/2026/06/coach1-scaled-1.webp',
                'button' => 'Coach Tours',
            ],
            'items' => [
                ['title' => 'Small Group', 'url' => '/coach-tours-small-group/', 'image' => 'images/wp/2026/06/Small-Group-Escorted.webp', 'text' => 'Enjoy a more personal way to explore Ireland with smaller groups, expert local guides, and carefully planned journeys.'],
                ['title' => 'Large Group', 'url' => '/coach-tours-large-group/', 'image' => 'images/wp/2026/06/coach.webp', 'text' => 'Explore Ireland together with family, friends, or larger groups, enjoying scenic journeys, iconic attractions, and comfortable coach travel.'],
                ['title' => 'New Coach Tours', 'url' => '/new-coach-tours/', 'image' => 'images/wp/2026/05/Rectangle-3069-3.webp', 'text' => 'Discover our latest coach tour packages, featuring exciting itineraries and unforgettable experiences across Ireland.'],
            ],
        ],
        'styles' => [
            'items' => [
                ['title' => 'Small Group Tour', 'url' => '/small-group-tours/', 'image' => 'images/wp/2026/05/1-6a01d3f5e2d56-1.webp', 'text' => 'Discover breathtaking scenery and authentic local culture on expertly guided small group journeys.'],
                ['title' => 'Tours for Women', 'url' => '/tours-for-women/', 'image' => 'images/wp/2026/07/tours-for-women-photo-2-683996717aefe.webp', 'text' => 'Our women’s group tours are built on what matters most: connection, comfort, culture, and care.'],
                ['title' => 'Group Tour', 'url' => '/the-ultimate-ireland-group-trip-limited-spots-available/', 'image' => 'images/wp/2023/11/group-tour-photo-683996700c667.webp', 'text' => 'Nothing beats the joy of exploring Ireland with your friends, family, loved ones or groups!'],
                ['title' => 'Tours for Seniors', 'url' => '/tours-for-seniors/', 'image' => 'images/wp/2026/07/an-old-couple-on-tramore-beach-06-social-media-1-1-6839966fb9bb7.webp', 'text' => 'Enjoy the perfect blend of comfort, companionship, and cultural discovery.'],
            ],
        ],
        'about' => [
            'items' => [
                ['title' => 'About Us', 'url' => '/about-us/', 'image' => 'images/wp/2025/10/rectangle-120-5-67f9080095cf6-68ecedb303db1-1.webp', 'text' => 'We take pride in crafting unforgettable adventures that bring Ireland’s beauty, culture, and history to life.'],
                ['title' => 'Testimonials', 'url' => '/testimonial/', 'image' => 'images/wp/2025/10/Loughcrew-Cairns-16-1-1.webp', 'text' => 'Discover what our clients have to say about their experiences with us.'],
                ['title' => 'Meet The Team', 'url' => '/travel-agents/', 'image' => 'images/wp/2025/10/dti-group.webp', 'text' => 'Our passionate travel experts, local guides, and customer care specialists work together to craft seamless, memorable experiences across Ireland and beyond.', 'wide' => true],
                ['title' => 'Terms and Conditions', 'url' => '/terms-and-conditions/', 'image' => 'images/wp/2025/10/Rectangle-3089-1-2.webp', 'text' => 'You must be aware that on payment of any deposit or fee(s) you are agreeing to our T&C on behalf of every person in your group travelling.'],
            ],
        ],
    ],

    'footer_quick_links' => [
        ['label' => 'Home', 'url' => '/'],
        ['label' => 'Solo Tours', 'url' => '/solo-tours/'],
        ['label' => 'Group Tours', 'url' => '/the-ultimate-ireland-group-trip-limited-spots-available/'],
        ['label' => 'Tours for Women', 'url' => '/tours-for-women/'],
        ['label' => 'Tours for Seniors', 'url' => '/tours-for-seniors/'],
        ['label' => 'About Us', 'url' => '/about-us/'],
    ],

    'mobile_tagline' => "From Green Fields to Great Stories — Discover\nIreland Your Way",
    'mobile_consultant_title' => 'Travel Consultant',
    'mobile_consultant_text' => 'Our insider knowledge of Ireland is the foundation of our tours and trips. Our Travel Consultant – Travel Consultancy service is personalized and tailored to each customer and their chosen adventure, ensuring the most authentic Irish experience.',
];
