<?php

return [
    // Flat, zone-based rates per spec §8 ("start with flat/weight-based zones").
    // Keys are matched case-insensitively against the shipping address province.
    'zone_rates' => [
        'punjab' => 250,
        'sindh' => 400,
        'islamabad' => 350,
        'islamabad capital territory' => 350,
        'khyber pakhtunkhwa' => 450,
        'balochistan' => 650,
        'gilgit-baltistan' => 750,
        'azad jammu and kashmir' => 650,
    ],

    'default_rate' => 500,

    'free_shipping_threshold' => 15000,
];
