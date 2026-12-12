<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Core page templates
    |--------------------------------------------------------------------------
    |
    | These templates have fixed public routes and an editable content record.
    | Any other page uses the "standard" template and is available at /p/{slug}.
    |
    */

    'core_templates' => [
        'home', 'about', 'research', 'publications', 'teaching',
        'community', 'international', 'gallery', 'contact',
    ],

    'admin_email' => env('ADMIN_EMAIL', 'widi@unram.ac.id'),

    'admin_password' => env('ADMIN_PASSWORD', 'password'),

    'navigation' => [
        ['label' => 'Home', 'template' => 'home'],
        ['label' => 'About', 'template' => 'about'],
        ['label' => 'Research', 'template' => 'research'],
        ['label' => 'Publications', 'template' => 'publications'],
        ['label' => 'Teaching', 'template' => 'teaching'],
        ['label' => 'Activities', 'children' => [
            ['label' => 'Community Engagement', 'template' => 'community'],
            ['label' => 'International Activities', 'template' => 'international'],
            ['label' => 'Gallery', 'template' => 'gallery'],
        ]],
        ['label' => 'Contact', 'template' => 'contact'],
    ],

];
