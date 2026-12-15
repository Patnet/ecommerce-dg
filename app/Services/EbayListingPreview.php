<?php

declare(strict_types=1);

namespace App\Services;

use InvalidArgumentException;
use RuntimeException;
use SimpleXMLElement;

final class EbayListingPreview
{
    public static function itemId(string $url): string
    {
        $parts = parse_url($url);
        $host = strtolower($parts['host'] ?? '');
        if (
            ($parts['scheme'] ?? '') !== 'https'
            || !in_array($host, ['ebay.co.uk', 'www.ebay.co.uk', 'm.ebay.co.uk'], true)
            || isset($parts['user']) || isset($parts['pass']) || isset($parts['port'])
            || !preg_match('~^/itm/(?:[^/]+/)?([0-9]{9,15})/?$~D', $parts['path'] ?? '', $matches)
        ) {
            throw new InvalidArgumentException('Collez une URL d’annonce eBay UK contenant /itm/ et le numéro de l’article.');
        }

        return $matches[1];
    }

    public static function fetch(string $url): array
    {
        $itemId = self::itemId($url);
        $token = trim((string) config('ebay.user_access_token'));
        if ($token === '') {
            throw new RuntimeException('Le jeton vendeur eBay doit être configuré dans MAMP avant de charger une annonce.');
        }
        if (strpbrk($token, "\r\n") !== false) {
            throw new RuntimeException('Le jeton vendeur eBay est mal configuré.');
        }

        $request = new SimpleXMLElement('<GetItemRequest xmlns="urn:ebay:apis:eBLBaseComponents"/>');
        $request->addChild('ItemID', $itemId);
        $request->addChild('DetailLevel', 'ReturnAll');

        $curl = curl_init('https://api.ebay.com/ws/api.dll');
        curl_setopt_array($curl, [
            CURLOPT_POST => true,
            CURLOPT_POSTFIELDS => $request->asXML(),
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_CONNECTTIMEOUT => 4,
            CURLOPT_TIMEOUT => 12,
            CURLOPT_HTTPHEADER => [
                'Content-Type: text/xml; charset=utf-8',
                'X-EBAY-API-CALL-NAME: GetItem',
                'X-EBAY-API-SITEID: 3',
                'X-EBAY-API-COMPATIBILITY-LEVEL: 1489',
                'X-EBAY-API-IAF-TOKEN: ' . $token,
            ],
        ]);
        $body = curl_exec($curl);
        $status = (int) curl_getinfo($curl, CURLINFO_HTTP_CODE);
        curl_close($curl);

        if ($status === 401 || $status === 403) {
            throw new RuntimeException('eBay a refusé le jeton vendeur. Vérifiez son accès et sa date d’expiration.');
        }
        if (!is_string($body) || $status !== 200) {
            throw new RuntimeException('eBay est momentanément inaccessible. Réessayez dans quelques instants.');
        }

        return self::parse($body, $itemId, (string) config('ebay.seller'));
    }

    public static function parse(string $body, string $itemId, string $seller): array
    {
        $xml = simplexml_load_string($body, SimpleXMLElement::class, LIBXML_NONET | LIBXML_NOERROR | LIBXML_NOWARNING);
        if ($xml === false) {
            throw new RuntimeException('La réponse eBay est illisible.');
        }
        $reply = $xml->children('urn:ebay:apis:eBLBaseComponents');
        if (!in_array((string) $reply->Ack, ['Success', 'Warning'], true) || !isset($reply->Item)) {
            foreach ($reply->Errors as $error) {
                if (in_array((string) $error->ErrorCode, ['21917053', '931', '932', '16110'], true)) {
                    throw new RuntimeException('eBay a refusé le jeton vendeur. Vérifiez son accès et sa date d’expiration.');
                }
            }
            throw new RuntimeException('Annonce indisponible ou inaccessible avec le jeton eBay configuré.');
        }

        $item = $reply->Item;
        if ((string) $item->ItemID !== $itemId || strcasecmp((string) $item->Seller->UserID, $seller) !== 0) {
            throw new RuntimeException('Cette annonce ne correspond pas au compte vendeur configuré.');
        }

        $title = trim((string) $item->Title);
        if ($title === '') {
            throw new RuntimeException('eBay n’a pas transmis le titre de l’annonce.');
        }

        $photos = [];
        foreach ($item->PictureDetails->PictureURL ?? [] as $url) {
            $photos[] = (string) $url;
        }
        foreach ($item->Variations->Pictures ?? [] as $pictures) {
            foreach ($pictures->VariationSpecificPictureSet as $set) {
                foreach ($set->PictureURL as $url) {
                    $photos[] = (string) $url;
                }
            }
        }
        $photos = array_values(array_unique(array_filter($photos, static function (string $url): bool {
            $parts = parse_url($url);
            $host = strtolower($parts['host'] ?? '');
            return ($parts['scheme'] ?? '') === 'https' && str_ends_with($host, '.ebayimg.com')
                && !isset($parts['user']) && !isset($parts['port']);
        })));

        $variants = [];
        foreach ($item->Variations->Variation ?? [] as $variant) {
            $options = [];
            foreach ($variant->VariationSpecifics->NameValueList ?? [] as $option) {
                $values = array_map('strval', iterator_to_array($option->Value, false));
                $options[] = (string) $option->Name . ' : ' . implode(', ', $values);
            }
            $price = $variant->SellingStatus->CurrentPrice ?? $variant->StartPrice;
            $variants[] = [
                'label' => implode(' · ', $options),
                'sku' => (string) $variant->SKU,
                'price' => self::price($price),
                'stock' => max(0, (int) $variant->Quantity - (int) $variant->SellingStatus->QuantitySold),
            ];
        }

        return [
            'id' => $itemId,
            'title' => $title,
            'description' => trim(html_entity_decode(strip_tags((string) $item->Description), ENT_QUOTES | ENT_HTML5)),
            'stock' => max(0, (int) $item->Quantity - (int) $item->SellingStatus->QuantitySold),
            'price' => self::price($item->SellingStatus->CurrentPrice ?? $item->StartPrice),
            'photos' => $photos,
            'variants' => $variants,
        ];
    }

    private static function price(?SimpleXMLElement $price): string
    {
        return $price === null || (string) $price === '' ? '—' :
            trim((string) $price . ' ' . (string) $price->attributes()->currencyID);
    }
}
