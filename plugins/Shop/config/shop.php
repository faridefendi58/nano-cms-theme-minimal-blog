<?php

return [
    /*
    |--------------------------------------------------------------------------
    | Shop Plugin Configuration
    |--------------------------------------------------------------------------
    |
    | Default settings for the Shop plugin. These can be overridden per-site
    | via config/platform.php under the 'plugins.shop' key.
    |
    */

    // Number of products shown per page on the storefront listing.
    'per_page' => 12,

    // Default currency code (ISO 4217).
    'currency' => 'USD',

    // Currency symbol displayed in the UI.
    'currency_symbol' => '$',

    // Whether guest (unauthenticated) users may place orders.
    'guest_checkout' => true,

    // Free shipping threshold. Set to null to always charge shipping.
    'free_shipping_threshold' => null,

    // Flat shipping rate applied when below the free shipping threshold.
    'shipping_rate' => 0.00,
];
