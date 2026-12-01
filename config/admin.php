<?php

/*
| Generic admin CRUD definitions. Each resource maps to a model and a list of fields.
| Field types: text, textarea, html, number, money, select, checkbox, image, lines (one item per line → array),
| json (raw JSON → array), date, datetime, relation_many.
*/

use App\Models\Destination;
use App\Models\Faq;
use App\Models\Package;
use App\Models\Post;
use App\Models\TourCategory;
use App\Models\Testimonial;

return [
    'resources' => [
        'packages' => [
            'model' => Package::class, 'label' => 'Packages', 'singular' => 'Package', 'order' => ['sort_order', 'asc'],
            'list' => ['title', 'category.name', 'price', 'is_published', 'is_featured'],
            'search' => ['title', 'slug'], 'reorder' => true, 'duplicate' => true, 'toggles' => ['is_published', 'is_featured'],
            'filters' => ['tour_category_id' => 'Category'],
            'fields' => [
                ['title', 'text', 'Title', 'required|string|max:190'],
                ['slug', 'text', 'URL slug (/package/<slug>/)', 'required|alpha_dash|max:190|unique:packages,slug,{id}'],
                ['tour_category_id', 'select', 'Primary tour category', 'nullable|exists:tour_categories,id', 'options' => 'categories'],
                ['categories', 'relation_many', 'Also list under', 'nullable|array', 'options' => 'categories'],
                ['destination_id', 'select', 'Destination', 'nullable|exists:destinations,id', 'options' => 'destinations'],
                ['duration_days', 'number', 'Duration (days)', 'nullable|integer|min:1|max:60'],
                ['nights', 'number', 'Nights', 'nullable|integer|min:0|max:60'],
                ['original_price', 'money', 'Original ("was") price', 'nullable|numeric|min:0'],
                ['price', 'money', 'Price (from)', 'nullable|numeric|min:0'],
                ['currency', 'select', 'Currency', 'required|in:USD,EUR,GBP', 'options' => ['USD' => 'USD', 'EUR' => 'EUR', 'GBP' => 'GBP']],
                ['discount_label', 'text', 'Discount label (e.g. "13% OFF")', 'nullable|string|max:40'],
                ['show_original_price', 'checkbox', 'Show the struck-through original price', 'boolean'],
                ['rating', 'number', 'Star rating shown on card (0–5)', 'required|integer|min:0|max:5'],
                ['short_description', 'textarea', 'Short description', 'nullable|string|max:2000'],
                ['description', 'html', 'Full description (HTML allowed)', 'nullable|string|max:50000'],
                ['highlights', 'lines', 'Highlights (one per line)', 'nullable|string'],
                ['inclusions', 'lines', 'Card inclusions (one per line — blank = category default)', 'nullable|string'],
                ['exclusions', 'lines', 'Exclusions (one per line)', 'nullable|string'],
                ['what_to_expect', 'lines', '"What to expect" list (one per line)', 'nullable|string'],
                ['overnights', 'json', 'Overnights (JSON: [{"place":"Dublin","nights":"2"}])', 'nullable|json'],
                ['card_image', 'image', 'Card image', 'nullable|string|max:255'],
                ['hero_image', 'image', 'Hero image', 'nullable|string|max:255'],
                ['itinerary_image', 'image', 'Itinerary image', 'nullable|string|max:255'],
                ['map_image', 'image', 'Route map image', 'nullable|string|max:255'],
                ['image_alt', 'text', 'Image alt text', 'nullable|string|max:190'],
                ['seo_title', 'text', 'SEO title', 'nullable|string|max:190'],
                ['meta_description', 'textarea', 'Meta description', 'nullable|string|max:300'],
                ['og_image', 'image', 'Social sharing image', 'nullable|string|max:255'],
                ['is_published', 'checkbox', 'Published', 'boolean'],
                ['is_featured', 'checkbox', 'Featured (homepage carousel)', 'boolean'],
                ['sort_order', 'number', 'Display order', 'nullable|integer'],
            ],
        ],
        'categories' => [
            'model' => TourCategory::class, 'label' => 'Tour categories', 'singular' => 'Category', 'order' => ['sort_order', 'asc'],
            'list' => ['name', 'slug', 'parent.name', 'is_active'], 'search' => ['name'], 'reorder' => true, 'toggles' => ['is_active'],
            'fields' => [
                ['name', 'text', 'Name', 'required|string|max:120'],
                ['slug', 'text', 'Slug', 'required|alpha_dash|max:120|unique:tour_categories,slug,{id}'],
                ['parent_id', 'select', 'Parent category', 'nullable|exists:tour_categories,id', 'options' => 'categories'],
                ['tagline', 'text', 'Tagline', 'nullable|string|max:190'],
                ['description', 'textarea', 'Description', 'nullable|string|max:3000'],
                ['image', 'image', 'Image', 'nullable|string|max:255'],
                ['default_inclusions', 'lines', 'Default card inclusions (one per line)', 'nullable|string'],
                ['landing_path', 'text', 'Landing page path (e.g. /self-drive/)', 'nullable|string|max:190'],
                ['sort_order', 'number', 'Order', 'nullable|integer'],
                ['is_active', 'checkbox', 'Active', 'boolean'],
            ],
        ],
        'destinations' => [
            'model' => Destination::class, 'label' => 'Destinations', 'singular' => 'Destination', 'order' => ['sort_order', 'asc'],
            'list' => ['name', 'country', 'is_active'], 'search' => ['name'], 'reorder' => true, 'toggles' => ['is_active'],
            'fields' => [
                ['name', 'text', 'Name', 'required|string|max:120'],
                ['slug', 'text', 'Slug', 'required|alpha_dash|max:120|unique:destinations,slug,{id}'],
                ['country', 'text', 'Country', 'required|string|max:120'],
                ['sort_order', 'number', 'Order', 'nullable|integer'],
                ['is_active', 'checkbox', 'Active', 'boolean'],
            ],
        ],
        'faqs' => [
            'model' => Faq::class, 'label' => 'FAQs', 'singular' => 'FAQ', 'order' => ['sort_order', 'asc'],
            'list' => ['question', 'group', 'is_published'], 'search' => ['question', 'answer'], 'reorder' => true, 'toggles' => ['is_published'],
            'filters' => ['group' => 'Group'],
            'fields' => [
                ['group', 'select', 'Where it appears', 'required|in:home,general', 'options' => ['home' => 'Homepage', 'general' => 'FAQs page']],
                ['question', 'text', 'Question', 'required|string|max:255'],
                ['answer', 'textarea', 'Answer', 'required|string|max:5000'],
                ['sort_order', 'number', 'Order', 'nullable|integer'],
                ['is_published', 'checkbox', 'Published', 'boolean'],
            ],
        ],
        'testimonials' => [
            'model' => Testimonial::class, 'label' => 'Testimonials', 'singular' => 'Testimonial', 'order' => ['sort_order', 'asc'],
            'list' => ['name', 'source', 'is_verified', 'is_published'], 'search' => ['name', 'body'], 'reorder' => true, 'toggles' => ['is_verified', 'is_published'],
            'fields' => [
                ['name', 'text', 'Reviewer name', 'required|string|max:120'],
                ['location', 'text', 'Location', 'nullable|string|max:120'],
                ['date_label', 'text', 'Date label (e.g. "4 months ago")', 'nullable|string|max:60'],
                ['rating', 'number', 'Rating (1–5)', 'required|integer|min:1|max:5'],
                ['title', 'text', 'Review title', 'nullable|string|max:190'],
                ['body', 'textarea', 'Review text', 'required|string|max:5000'],
                ['avatar', 'image', 'Avatar', 'nullable|string|max:255'],
                ['source', 'select', 'Source', 'required|in:google,direct', 'options' => ['google' => 'Google review', 'direct' => 'Direct / email']],
                ['show_on', 'relation_many', 'Show on', 'nullable|array', 'options' => ['home' => 'Homepage', 'landing' => 'Landing pages', 'package' => 'Package pages', 'testimonials' => 'Testimonials page']],
                ['is_verified', 'checkbox', 'Verified genuine review (required to display)', 'boolean'],
                ['is_published', 'checkbox', 'Published', 'boolean'],
                ['sort_order', 'number', 'Order', 'nullable|integer'],
            ],
        ],
        'posts' => [
            'model' => Post::class, 'label' => 'Blog posts', 'singular' => 'Post', 'order' => ['published_at', 'desc'],
            'list' => ['title', 'published_at', 'is_published'], 'search' => ['title', 'slug'], 'toggles' => ['is_published'],
            'fields' => [
                ['title', 'text', 'Title', 'required|string|max:190'],
                ['slug', 'text', 'URL slug (/<slug>/)', 'required|alpha_dash|max:190|unique:posts,slug,{id}'],
                ['categories', 'relation_many', 'Categories', 'nullable|array', 'options' => 'post_categories'],
                ['excerpt', 'textarea', 'Excerpt', 'nullable|string|max:1000'],
                ['body', 'html', 'Body (HTML)', 'nullable|string|max:200000'],
                ['featured_image', 'image', 'Featured image', 'nullable|string|max:255'],
                ['image_alt', 'text', 'Image alt text', 'nullable|string|max:190'],
                ['published_at', 'datetime', 'Publish date', 'nullable|date'],
                ['is_published', 'checkbox', 'Published', 'boolean'],
                ['seo_title', 'text', 'SEO title', 'nullable|string|max:190'],
                ['meta_description', 'textarea', 'Meta description', 'nullable|string|max:300'],
            ],
        ],
    ],
];
