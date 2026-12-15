<?php

namespace App\Services;

use RuntimeException;

final class ProductTranslation
{
    public static function toFrench(string $name, string $description): array
    {
        $key = trim((string) config('translation.api_key'));
        if ($key === '') {
            throw new RuntimeException('Configurez DEEPL_API_KEY pour générer une traduction.');
        }

        $host = str_ends_with($key, ':fx') ? 'api-free.deepl.com' : 'api.deepl.com';
        $texts = $description === '' ? [$name] : [$name, $description];
        $request = curl_init("https://$host/v2/translate");
        curl_setopt_array($request, [
            CURLOPT_POST => true,
            CURLOPT_HTTPHEADER => ['Authorization: DeepL-Auth-Key ' . $key, 'Content-Type: application/json'],
            CURLOPT_POSTFIELDS => json_encode(['text' => $texts, 'source_lang' => 'EN', 'target_lang' => 'FR'], JSON_THROW_ON_ERROR),
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_CONNECTTIMEOUT => 4,
            CURLOPT_TIMEOUT => 15,
        ]);
        $body = curl_exec($request);
        $status = curl_getinfo($request, CURLINFO_RESPONSE_CODE);
        $response = is_string($body) ? json_decode($body, true) : null;
        $title = $response['translations'][0]['text'] ?? null;
        $details = $response['translations'][1]['text'] ?? ($description === '' ? '' : null);
        if ($status !== 200 || !is_string($title) || trim($title) === '' || !is_string($details)) {
            throw new RuntimeException('DeepL est indisponible ou a refusé la demande.');
        }
        if (mb_strlen($title) > 190 || mb_strlen($details) > 12000) {
            throw new RuntimeException('La traduction dépasse la longueur autorisée pour la fiche.');
        }
        return ['name_fr' => $title, 'description_fr' => $details];
    }
}
