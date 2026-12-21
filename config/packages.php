<?php

/*
|--------------------------------------------------------------------------
| Packages: Basic / Medium / Professional
|--------------------------------------------------------------------------
| One admin panel serves all three packages. A package is a second filter on
| top of role permissions: a permission slug is only usable when its module is
| open in the current package (App\Support\CurrentPackage).
|
| Module key = permission slug without its action suffix:
|   blog-category-view -> blog-category, f-a-q-edit -> f-a-q
| Slugs that don't follow that pattern are mapped in 'aliases'.
|
| A module that is not listed anywhere is open only in Professional ('*'),
| so every new module from docs/Command.txt starts as Professional-only.
*/

// Landing-page sections of the single-product page (Basic only)
$landing = [
    'at-a-glance-stat', 'combo-price', 'faq-header', 'how-to-get', 'order-form', 'order-guide',
    'price-highlight', 'product-detail', 'product-gallery', 'product-use-benefit', 'trust-strip-item',
    'video-bottom-text', 'why-from-us', 'content-management-setting',
];

return [

    // Header package select. Only works when APP_ENV=local as well; never enable in production.
    'switcher' => (bool) env('PACKAGE_SWITCHER', false),

    // Package used when no shop plan and no preview decides it
    'default' => env('APP_PACKAGE', 'pro'),

    // Storefront => Inertia page (resources/js/frontend/Pages/Themes)
    'storefronts' => [
        'single_product' => 'Themes/SingleProduct/Index',
        'multi_product'  => 'Themes/MultiProduct/Index',
        'business'       => 'Themes/Business/Home',
    ],

    // Upgrade order: a closed module is offered with the first later package that opens it
    'order' => ['basic', 'medium', 'pro'],

    // Plans of the two old apps => the package their shops move to (saas:import-tenant)
    'legacy_plans' => [
        'single' => ['starter' => 'basic', 'growth' => 'basic', 'pro' => 'basic'],
        'multi'  => ['starter' => 'medium', 'growth' => 'medium', 'pro' => 'medium'],
    ],

    // Action suffixes stripped from a permission slug to get its module key
    'actions' => ['view', 'details', 'create', 'edit', 'delete', 'import'],

    // Permission slugs whose module can't be derived from the slug itself
    'aliases' => [
        'role-permission-manage' => 'role',
        'blog-publish'           => 'blog',
        'billing-manage'         => 'billing',
    ],

    // Open in every package
    'common' => [
        'dashboard', 'user', 'role', 'settings', 'billing',
        'product', 'order', 'customer', 'delivery-area', 'promo-code', 'review', 'f-a-q',
        'hero-section', 'banner', 'benefit-card', 'how-it-works-step', 'testimonial',
    ],

    'packages' => [
        'basic' => [
            'label'      => 'Basic',
            'storefront' => 'single_product',
            'modules'    => $landing,
        ],
        'medium' => [
            'label'      => 'Medium',
            'storefront' => 'multi_product',
            'modules'    => ['product-category', 'attribute'],
        ],
        'pro' => [
            'label'      => 'Professional',
            'storefront' => 'business',
            'modules'    => ['*'],
            'except'     => $landing,
        ],
    ],
];
