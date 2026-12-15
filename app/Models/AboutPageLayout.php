<?php

namespace App\Models;

final class AboutPageLayout
{
    public const BLOCKS = [
        'story' => 'Présentation de D&G',
        'categories' => 'Catégories mises en avant',
        'benefits' => 'Pourquoi choisir D&G',
    ];

    public const VISUALS = [
        'story_first' => ['Présentation · photo 1', '/assets/images/about-us-image-1.jpg'],
        'story_second' => ['Présentation · photo 2', '/assets/images/about-us-image-2.jpg'],
        'category_first' => ['Première catégorie', '/assets/images/category-highlighted-item-image-1.jpg'],
        'category_second' => ['Deuxième catégorie', '/assets/images/category-highlighted-item-image-2.jpg'],
    ];

    public const CATEGORIES = ['category_first' => 'cuisine-table', 'category_second' => 'maison-decoration'];

    public static function settings(): array
    {
        $data = json_decode((string) Setting::get('about_page_layout', '{}'), true);
        $data = is_array($data) ? $data : [];
        $order = array_intersect($data['order'] ?? [], array_keys(self::BLOCKS));

        return [
            'order' => array_values(array_unique([...$order, ...array_keys(self::BLOCKS)])),
            'visuals' => $data['visuals'] ?? [],
            'categories' => ($data['categories'] ?? []) + self::CATEGORIES,
        ];
    }
}
