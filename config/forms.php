<?php

/*
| Enquiry forms. Every form on the site posts to the same endpoint (EnquiryController)
| and is rendered by the same Blade component (<x-enquiry-form>). A "form key" selects
| the presentation (modal heading, layout) — the field set and validation are shared.
*/

return [

    'options' => [
        // ISO region => label. Client request 2026-12-02: Australia, Canada, US Virgin Islands, United States only.
        'country_codes' => [
            'AU' => 'Australia +61',
            'CA' => 'Canada +1',
            'VI' => 'US Virgin Islands +1 340',
            'US' => 'United States +1',
        ],
        // dial prefix put in the phone field when a country is chosen (see forms.js)
        'dial_prefix' => ['AU' => '+61 ', 'CA' => '+1 ', 'VI' => '+1 340 ', 'US' => '+1 '],
        'tour_type' => [
            'By coach with other travellers',
            'Driving yourself',
            'With a tour guide driving',
            'Don\'t know',
        ],
        'destination_country' => ['Ireland', 'Scotland'],
        'travel_period' => ['Spring', 'Summer', 'Autumn', 'Winter'],
        'group_size' => [...array_map('strval', range(1, 20)), '21+'],
        'nights' => [...array_map('strval', range(1, 20)), '21+'],
        // CONFIRM: wording of the "second quote" question (see CONTENT_TO_CONFIRM.md)
        'second_quote' => [
            'No, one quote is fine',
            'Yes – compare a different tour style',
            'Yes – compare a different budget',
        ],
        'flights_booked' => ['Yes', 'No'],
        'budget' => ['1k pp', '2k pp', '3k pp'],
        'likelihood' => ['I\'m 80% sure I\'m going', 'I\'m 50/50', 'Unsure just researching'],
    ],

    /*
    | Presentation per form key. `label` is the pill, `title` is plain text with the highlighted part
    | wrapped in [[double brackets]]; `|` is a line break. `framed` adds the 10px orange frame.
    */
    'forms' => [
        'hero_quiz' => ['name' => 'Homepage Quiz', 'framed' => false],
        'enquire' => ['name' => 'Header Enquire Modal', 'label' => 'Save $1000', 'title' => 'On Your Next [[Ireland Trip]]', 'framed' => false],
        'quote' => ['name' => 'Get A Quote Modal', 'label' => 'Get A Quote', 'title' => 'Fill out this Form|[[Save Up to 37%]] on Your Ireland Trip', 'framed' => true],
        'question' => ['name' => 'Ask Us A Question', 'label' => 'Get in Touch with Dream Trips Ireland', 'title' => 'To Customize Your [[Ideal Trip.]]', 'framed' => true],
        'self_drive_quote' => ['name' => 'Self Drive Quote', 'label' => 'Self-Drive', 'title' => 'Fill out this Form|[[Save Up to 37%]] on Your Ireland Trip', 'framed' => true, 'tour_type' => 'Driving yourself'],
        'chauffeur_quote' => ['name' => 'Chauffeur Driven Quote', 'label' => 'Chauffeur-Driven', 'title' => 'Enjoy a Seamless [[Chauffeur Driven]] Journey', 'framed' => true, 'tour_type' => 'With a tour guide driving'],
        'coach_quote' => ['name' => 'Coach Tours Quote', 'label' => 'Coach Tours', 'title' => 'Find Your Ideal [[Ireland]] Coach Tour', 'framed' => true, 'tour_type' => 'By coach with other travellers'],
        'self_drive_question' => ['name' => 'Self Drive Question', 'label' => 'Self Drive Tours', 'title' => 'Your Ideal [[Self-Drive Holiday]]', 'framed' => true, 'tour_type' => 'Driving yourself'],
        'chauffeur_question' => ['name' => 'Chauffeur Driven Question', 'label' => 'Chauffeur Driven Tours', 'title' => 'Fill up [[the form below]]', 'framed' => true, 'tour_type' => 'With a tour guide driving'],
        'coach_question' => ['name' => 'Coach Tours Question', 'label' => 'Coach Tours', 'title' => 'Fill up [[the form below]]', 'framed' => true, 'tour_type' => 'By coach with other travellers'],
        'group' => ['name' => 'Group Tours Quote', 'label' => 'Limited-Time Group Deal', 'title' => 'Travel With [[Family & Friends!]]', 'framed' => true],
        'package' => ['name' => 'Package Enquiry', 'framed' => true],
        'contact' => ['name' => 'Contact Page', 'framed' => false],
    ],

    // Modals rendered once per page (opened via $store.modal.open('<key>', {package_id, package_name}))
    'modals' => ['enquire', 'quote', 'question', 'self_drive_quote', 'chauffeur_quote', 'coach_quote', 'self_drive_question', 'chauffeur_question', 'coach_question', 'group'],
];
