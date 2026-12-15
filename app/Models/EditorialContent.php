<?php

namespace App\Models;

use App\Core\Database;
use App\Core\Lang;

class EditorialContent
{
    /** @var array<string, array<string, string>> */
    private static array $content = [];

    public const GROUPS = [
        'accueil' => ['Accueil', 'home.'],
        'a-propos' => ['À propos', 'about.'],
        'faq' => ['FAQ', 'faq.'],
        'contact' => ['Contact', 'contact.'],
        'livraison' => ['Livraison', 'delivery.'],
        'retours' => ['Retours', 'returns.'],
        'cgv' => ['CGV', 'legal.terms.'],
        'confidentialite' => ['Confidentialité', 'legal.privacy.'],
        'elements-communs' => ['En-tête, pied de page et newsletter', 'topbar.', 'footer.', 'newsletter.'],
    ];

    public static function defaults(string $group, string $language): array
    {
        if (!isset(self::GROUPS[$group]) || !in_array($language, Lang::SUPPORTED, true)) {
            return [];
        }

        $prefixes = array_slice(self::GROUPS[$group], 1);
        $messages = require __DIR__ . '/../Lang/' . $language . '.php';
        return array_filter($messages, static function (string $key) use ($prefixes): bool {
            foreach ($prefixes as $prefix) {
                if (str_starts_with($key, $prefix)) return true;
            }
            return false;
        }, ARRAY_FILTER_USE_KEY);
    }

    public static function text(string $key): string
    {
        $language = Lang::current();
        if (!isset(self::$content[$language])) {
            $stmt = Database::connection()->prepare(
                'SELECT content_key, body FROM editorial_content WHERE language = :language'
            );
            $stmt->execute(['language' => $language]);
            self::$content[$language] = $stmt->fetchAll(\PDO::FETCH_KEY_PAIR);
        }

        return self::$content[$language][$key] ?? Lang::t($key);
    }
}
