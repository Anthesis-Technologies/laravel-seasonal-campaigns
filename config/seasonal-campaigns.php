<?php

return [
    /*
    |--------------------------------------------------------------------------
    | Admin Panel Routing & Layout
    |--------------------------------------------------------------------------
    */
    'admin_prefix' => 'admin',
    'admin_dashboard_url' => '/admin/dashboard',
    'admin_route_name_prefix' => 'admin.seasonal-campaigns.',
    'admin_middleware' => ['web', 'auth', 'admin'],

    // Host Blade layout and section name used by the package's admin views
    'admin_layout' => 'layouts.app',
    'admin_content_section' => 'content',

    /*
    |--------------------------------------------------------------------------
    | Public Tracking Route & Auto-Injection
    |--------------------------------------------------------------------------
    */
    'public_prefix' => 'seasonal-campaigns',
    'public_middleware' => ['web'],
    'auto_inject' => true,
    'preview_gate' => null,

    /*
    |--------------------------------------------------------------------------
    | Media Storage & Caching
    |--------------------------------------------------------------------------
    */
    'storage_disk' => 'public',
    'storage_directory' => 'seasonal-campaigns',
    'cache_ttl_seconds' => 300,
    'cache_key' => 'seasonal_campaigns.active_list',

    /*
    |--------------------------------------------------------------------------
    | Default Host Theme Selectors
    |--------------------------------------------------------------------------
    */
    'default_header_selector' => '#header',
    'default_logo_selector' => '#header .logo-header a',

    /*
    |--------------------------------------------------------------------------
    | Built-In Theme Presets
    |--------------------------------------------------------------------------
    */
    'presets' => [
        'christmas' => [
            'label' => 'Christmas Festive',
            'particle_type' => 'snow_crystals',
            'particle_count' => 85,
            'primary_color' => '#9e2a2b',
            'accent_color' => '#2d5f3f',
            'badge_text' => '🎄 Registered Member Christmas Perks',
            'title' => 'Christmas Gift Offers',
            'subtitle' => 'Exclusive Rewards for Registered Customers',
            'flyover_asset' => 'vendor/seasonal-campaigns/images/xmas-santa-deer.png',
            'gift_asset' => 'vendor/seasonal-campaigns/images/xmas-gift-box.png',
            'tossed_asset' => 'vendor/seasonal-campaigns/images/xmas-bouquet.png',
        ],
        'valentines' => [
            'label' => "Valentine's Day",
            'particle_type' => 'hearts',
            'particle_count' => 55,
            'primary_color' => '#be123c',
            'accent_color' => '#9f1239',
            'badge_text' => '❤️ Valentine’s Day Special',
            'title' => 'Romantic Gift Offers',
            'subtitle' => 'Celebrate Love with Exclusive Member Perks',
            'flyover_asset' => null,
            'gift_asset' => 'vendor/seasonal-campaigns/images/valentines-heart.svg',
            'tossed_asset' => 'vendor/seasonal-campaigns/images/valentines-heart.svg',
        ],
        'mothers_day' => [
            'label' => "Mother's Day",
            'particle_type' => 'petals',
            'particle_count' => 60,
            'primary_color' => '#db2777',
            'accent_color' => '#2d5f3f',
            'badge_text' => '💐 Mother’s Day Celebration',
            'title' => "Mother's Day Perks",
            'subtitle' => 'Special Floral Rewards Just for You',
            'flyover_asset' => null,
            'gift_asset' => 'vendor/seasonal-campaigns/images/mothers-day-bouquet.svg',
            'tossed_asset' => 'vendor/seasonal-campaigns/images/mothers-day-bouquet.svg',
        ],
        'easter' => [
            'label' => 'Easter & Spring',
            'particle_type' => 'petals',
            'particle_count' => 55,
            'primary_color' => '#7c3aed',
            'accent_color' => '#059669',
            'badge_text' => '🐣 Spring & Easter Offer',
            'title' => 'Easter Gift Savings',
            'subtitle' => 'Fresh Seasonal Blooms & Member Rewards',
            'flyover_asset' => null,
            'gift_asset' => 'vendor/seasonal-campaigns/images/easter-egg.svg',
            'tossed_asset' => 'vendor/seasonal-campaigns/images/easter-egg.svg',
        ],
        'new_year' => [
            'label' => 'New Year Celebration',
            'particle_type' => 'sparkles',
            'particle_count' => 70,
            'primary_color' => '#b45309',
            'accent_color' => '#1e293b',
            'badge_text' => '✨ New Year Celebration',
            'title' => 'New Year Special Offers',
            'subtitle' => 'Start the Year with Exclusive Member Savings',
            'flyover_asset' => null,
            'gift_asset' => 'vendor/seasonal-campaigns/images/new-year-firework.svg',
            'tossed_asset' => 'vendor/seasonal-campaigns/images/new-year-firework.svg',
        ],
        'custom' => [
            'label' => 'Custom Campaign',
            'particle_type' => 'confetti',
            'particle_count' => 50,
            'primary_color' => '#2d5f3f',
            'accent_color' => '#1e462d',
            'badge_text' => '🎁 Special Offer',
            'title' => 'Exclusive Member Offers',
            'subtitle' => 'Limited Time Store Rewards',
            'flyover_asset' => null,
            'gift_asset' => null,
            'tossed_asset' => null,
        ],
    ],
];
