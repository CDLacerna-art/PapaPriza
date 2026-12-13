<?php

return [

    /*
    |--------------------------------------------------------------------------
    | PapaPriza product catalog shared by the menu, order validation, and AI.
    |--------------------------------------------------------------------------
    |
    | Product names, prices, and ordering availability live in one catalog
    | shared by the menu, order validation, and AI assistant.
    |
    */

    'currency' => '₱',

    'items' => [
        [
            'name' => 'Creamy Spinach Pizza',
            'category' => 'Pizzas',
            'price' => 299,
            'orderable' => true,
            'description' => 'A delicious creamy pizza topped with fresh spinach and cheese.',
            'image' => [
                'src' => 'Images/creamy-spinach-800.jpg',
                'webp' => ['Images/creamy-spinach-480.webp 480w', 'Images/creamy-spinach-800.webp 800w'],
                'jpeg' => ['Images/creamy-spinach-480.jpg 480w', 'Images/creamy-spinach-800.jpg 800w'],
                'sizes' => '(max-width: 600px) 312px, 272px',
                'width' => 800,
                'height' => 800,
                'alt' => 'Creamy Spinach Pizza topped with fresh spinach leaves and melted cheese',
            ],
        ],
        [
            'name' => 'All Meat Pizza',
            'category' => 'Pizzas',
            'price' => 349,
            'orderable' => true,
            'description' => 'A tasty pizza loaded with different kinds of savory meat.',
            'image' => [
                'src' => 'Images/all-meat-800.jpg',
                'webp' => ['Images/all-meat-480.webp 480w', 'Images/all-meat-800.webp 800w'],
                'jpeg' => ['Images/all-meat-480.jpg 480w', 'Images/all-meat-800.jpg 800w'],
                'sizes' => '(max-width: 600px) 312px, 272px',
                'width' => 800,
                'height' => 1000,
                'alt' => 'All Meat Pizza loaded with savory meats and melted cheese',
            ],
        ],
        [
            'name' => 'Garlic Shrimp',
            'category' => 'Pizzas',
            'price' => 379,
            'orderable' => true,
            'description' => 'A flavorful pizza topped with garlic shrimp and melted cheese.',
            'image' => [
                'src' => 'Images/garlic-shrimp-571.jpg',
                'webp' => ['Images/garlic-shrimp-480.webp 480w', 'Images/garlic-shrimp-571.webp 571w'],
                'jpeg' => ['Images/garlic-shrimp-480.jpg 480w', 'Images/garlic-shrimp-571.jpg 571w'],
                'sizes' => '(max-width: 600px) 312px, 272px',
                'width' => 571,
                'height' => 537,
                'alt' => 'Garlic Shrimp pizza topped with roasted garlic shrimp and cheese',
            ],
        ],
        [
            'name' => 'Bottled Water',
            'category' => 'Beverages',
            'price' => 15,
            'orderable' => true,
            'description' => 'Bottled water.',
            'image' => [
                'src' => 'Images/Water.jpg',
                'jpeg' => ['Images/Water.jpg 553w'],
                'sizes' => '(max-width: 600px) 312px, 272px',
                'width' => 553,
                'height' => 554,
                'alt' => 'Bottled drinking water',
                'fallbackIcon' => '💧',
            ],
        ],
        [
            'name' => 'Juice',
            'category' => 'Beverages',
            'price' => 20,
            'orderable' => true,
            'description' => 'Juice.',
            'image' => [
                'src' => 'Images/Juice.jpg',
                'jpeg' => ['Images/Juice.jpg 197w'],
                'sizes' => '(max-width: 600px) 312px, 272px',
                'width' => 197,
                'height' => 256,
                'alt' => 'Glass of juice',
                'fallbackIcon' => '🧃',
            ],
        ],
        [
            'name' => 'Soft Drinks',
            'category' => 'Beverages',
            'price' => 25,
            'orderable' => true,
            'description' => 'Soft drinks.',
            'image' => [
                'src' => 'Images/softdrinks.jpg',
                'jpeg' => ['Images/softdrinks.jpg 610w'],
                'sizes' => '(max-width: 600px) 312px, 272px',
                'width' => 610,
                'height' => 327,
                'alt' => 'Assorted soft drinks',
                'fallbackIcon' => '🥤',
            ],
        ],
    ],

];
