<?php

return [

    /*
    |--------------------------------------------------------------------------
    | PapaPriza Menu Items (Single Source of Truth for AI Menu Assistant)
    |--------------------------------------------------------------------------
    |
    | This configuration lists the pizzas currently offered on PapaPriza so
    | the AI menu assistant only references verified items and prices.
    |
    */

    'currency' => '₱',

    'items' => [
        [
            'name' => 'Creamy Spinach Pizza',
            'price' => 299,
            'description' => 'A delicious creamy pizza topped with fresh spinach and cheese.',
        ],
        [
            'name' => 'All Meat Pizza',
            'price' => 349,
            'description' => 'A tasty pizza loaded with different kinds of savory meat.',
        ],
        [
            'name' => 'Garlic Shrimp',
            'price' => 379,
            'description' => 'A flavorful pizza topped with garlic shrimp and melted cheese.',
        ],
    ],

];
