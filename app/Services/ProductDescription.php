<?php

namespace App\Services;

use DOMDocument;
use DOMElement;
use DOMNode;
use DOMText;

final class ProductDescription
{
    public const PREFIX = '<!-- dg:rich -->';

    public static function forStorage(string $description): string
    {
        if (!str_starts_with($description, self::PREFIX)) {
            return $description;
        }

        $html = self::clean(substr($description, strlen(self::PREFIX)));

        return self::plainHtml($html) === '' ? '' : self::PREFIX . $html;
    }

    public static function editorHtml(string $description): string
    {
        return str_starts_with($description, self::PREFIX)
            ? self::clean(substr($description, strlen(self::PREFIX)))
            : '';
    }

    public static function render(string $description): string
    {
        if (str_starts_with($description, self::PREFIX)) {
            return self::editorHtml($description);
        }

        $paragraphs = explode("\n", wordwrap($description, 600, "\n", false));
        $html = '';
        foreach ($paragraphs as $paragraph) {
            if (trim($paragraph) !== '') {
                $html .= '<p>' . htmlspecialchars($paragraph) . '</p>';
            }
        }

        return $html;
    }

    public static function plainText(string $description): string
    {
        return str_starts_with($description, self::PREFIX)
            ? self::plainHtml(self::editorHtml($description))
            : $description;
    }

    private static function plainHtml(string $html): string
    {
        $text = html_entity_decode(strip_tags(str_replace(
            ['</p>', '</li>', '<br>'],
            ["\n", "\n", "\n"],
            $html
        )), ENT_QUOTES | ENT_HTML5, 'UTF-8');

        return trim(preg_replace('/[\p{Z}\s]+/u', ' ', $text) ?? '');
    }

    private static function clean(string $html): string
    {
        $document = new DOMDocument();
        $document->loadHTML('<!doctype html><html><head><meta charset="utf-8"></head><body>' . $html . '</body></html>',
            LIBXML_NONET | LIBXML_NOERROR | LIBXML_NOWARNING);
        $body = $document->getElementsByTagName('body')->item(0);

        return $body === null ? '' : self::children($body);
    }

    private static function children(DOMNode $parent): string
    {
        $html = '';
        foreach ($parent->childNodes as $node) {
            if ($node instanceof DOMText) {
                $html .= htmlspecialchars($node->nodeValue, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
            } elseif ($node instanceof DOMElement) {
                $tag = match ($node->tagName) {
                    'b' => 'strong',
                    'i' => 'em',
                    default => $node->tagName,
                };
                if (in_array($tag, ['script', 'style', 'iframe', 'object', 'template', 'svg', 'math'], true)) {
                    continue;
                }

                $content = self::children($node);
                $href = trim($node->getAttribute('href'));
                $html .= match ($tag) {
                    'p', 'strong', 'em', 'ul', 'ol', 'li' => '<' . $tag . '>' . $content . '</' . $tag . '>',
                    'br' => '<br>',
                    'a' => filter_var($href, FILTER_VALIDATE_URL) !== false && preg_match('~\Ahttps?://~i', $href)
                        ? '<a href="' . htmlspecialchars($href, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') . '">' . $content . '</a>'
                        : $content,
                    default => $content,
                };
            }
        }

        return $html;
    }
}
