<?php

/*
|--------------------------------------------------------------------------
| Home page templates (Basic, Medium and Professional)
|--------------------------------------------------------------------------
| Five looks for the HOME PAGE of every package; no other page changes. The shop owner activates one under
| Settings → Website Template; the storefront reads it through App\Support\HomeTemplate and puts the class
| "tpl-{key}" on the home page (CSS: each theme's Templates.css). "classic" is the original design.
|
| A template never changes the shop's brand colour (Pro) or the content: only layout, section order,
| typography, shapes and spacing. "swatch" feeds the preview card in the admin panel.
*/
return [

    'default' => 't1',

    'templates' => [
        't1' => [
            'name'   => 'Classic',
            'tagline' => 'The original look: clean, balanced, ready to use.',
            'best_for' => 'Any shop',
            'swatch' => ['#ffffff', '#f3f4f6', '#111827', '#e11d48'],
            'layout' => 'hero-top',
        ],
        't2' => [
            'name'   => 'Boutique',
            'tagline' => 'Soft cream colours, serif headings, rounded cards.',
            'best_for' => 'Fashion, borka, jewellery, gifts',
            'swatch' => ['#fbf6ef', '#f1e4d3', '#3b2a20', '#b4572c'],
            'layout' => 'categories-first',
        ],
        't3' => [
            'name'   => 'Minimal',
            'tagline' => 'Lots of white space, thin lines, sharp corners.',
            'best_for' => 'Premium and single-brand shops',
            'swatch' => ['#ffffff', '#f5f5f5', '#000000', '#6b7280'],
            'layout' => 'products-first',
        ],
        't4' => [
            'name'   => 'Bold',
            'tagline' => 'Dark header and hero, strong type, high contrast.',
            'best_for' => 'Offers, electronics, men\'s wear',
            'swatch' => ['#0f1115', '#1f2430', '#ffffff', '#f59e0b'],
            'layout' => 'hero-top',
        ],
        't5' => [
            'name'   => 'Market',
            'tagline' => 'Dense and fast: categories on top, many products per row.',
            'best_for' => 'Big catalogues, daily-needs, deals',
            'swatch' => ['#f4f6fb', '#e4e9f5', '#1d2433', '#2563eb'],
            'layout' => 'categories-first',
        ],
    ],
];
