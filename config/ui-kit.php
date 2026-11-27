<?php

return [

    /*
    | Entry points passed to @vite() by the kit layouts. The app's own app.css / app.js
    | import the kit's ui-kit.css / ui-kit.js (see README).
    */
    'vite' => ['resources/css/app.css', 'resources/js/app.js'],

    'fonts_url' => 'https://fonts.bunny.net/css?family=inter:400,500,600,700|sarabun:400,500,600,700',

    /*
    | Brand shown in the sidebar, public nav and page loader. A `brand_name` / `logo_path`
    | in the shared $globalSystemSettings view variable wins over these values.
    */
    'brand' => [
        'name' => null, // null → config('app.name')
        'initials' => 'LS',
        'home_url' => '/dashboard',
    ],

    /*
    | Locale switcher in the top bar and public nav. `{locale}` in url is replaced by the code.
    | An empty list hides the switcher.
    */
    'locales' => [
        'th' => 'TH',
        'en' => 'EN',
        'zh' => 'ZH',
        'ja' => 'JA',
    ],
    'locale_url' => '/lang/{locale}',

    // POST target of the logout button in the top bar; null hides the button.
    'logout_url' => '/logout',

    'badge' => [
        // Extra <x-ui.badge variant="..."> styles, name => Tailwind classes. Tailwind finds the
        // class names because it scans the app's config/ directory.
        'variants' => [],
    ],

    'table' => [
        // Default for <x-ui.table :mobile-cards>: stack rows as label/value cards below 640px.
        'mobile_cards' => false,
    ],

];
