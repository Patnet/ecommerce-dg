<?php

namespace App\Models;

final class HomepageLayout
{
    public const BLOCKS = [
        'categories' => 'Catégories',
        'campaign' => 'Offre limitée',
        'discount' => 'Remises',
        'arrivals' => 'Nouveautés',
        'collections' => 'Collections',
        'essentials' => 'Essentiels du quotidien',
        'help' => 'Questions fréquentes',
    ];

    public const ESSENTIALS = [
        'euthymol-whitening-toothpaste-75ml-2-packs-f',
        '3-piece-stainless-steel-kitchen-bottle-opener-set-multi-function-can-opener-corkscrew',
        'torc-candle-luxury-collection-diffuser-900ml',
        'snickers-chocolate-bars-48g-48-units-100-cocoa',
    ];

    public static function settings(): array
    {
        $data = json_decode((string) Setting::get('homepage_layout', '{}'), true);
        $data = is_array($data) ? $data : [];
        $order = array_values(array_intersect($data['order'] ?? [], array_keys(self::BLOCKS)));

        return [
            'order' => array_values(array_unique([...$order, ...array_keys(self::BLOCKS)])),
            'essentials' => $data['essentials'] ?? self::ESSENTIALS,
            'visuals' => $data['visuals'] ?? [],
        ];
    }
}
