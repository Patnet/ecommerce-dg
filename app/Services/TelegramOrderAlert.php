<?php

namespace App\Services;

use App\Models\OrderItem;

final class TelegramOrderAlert
{
    public static function configured(): bool
    {
        return preg_match('/\A[0-9]+:[A-Za-z0-9_-]+\z/', (string) config('telegram.bot_token'))
            && preg_match('/\A-?[1-9][0-9]{0,18}\z/', (string) config('telegram.chat_id'));
    }

    public static function paid(array $order): void
    {
        try {
            if (!self::configured()) {
                return;
            }
            $id = (int) $order['id'];
            $total = number_format((int) $order['total_cents'] / 100, 2, '.', ',');
            $marker = config('app.env') === 'production' ? '' : '🧪 <b>[TEST]</b> ';
            $heading = "🛍 {$marker}<b>D&amp;G · Commande n° {$id} payée</b>";
            $url = config('app.url') . "/admin/commandes/{$id}";
            $host = strtolower(trim((string) parse_url($url, PHP_URL_HOST), '[]'));
            $local = in_array($host, ['localhost', '127.0.0.1', '::1'], true);
            $linkButton = $local
                ? ['text' => '🔗 Copier le lien MAMP', 'copy_text' => ['text' => $url]]
                : ['text' => "🔗 Voir la commande n° {$id}", 'url' => $url];
            $summary = "💰 <b>Total : £{$total}</b>"
                . ($local ? "\n<i>Lien MAMP à ouvrir dans Chrome sur ce Mac :</i>\n" . self::escape($url) : '');
            $divider = '────────────';
            $lines = [];
            $length = strlen($heading) + strlen($divider) + strlen($summary) + 8;
            foreach (OrderItem::detailsForOrder($id) as $item) {
                $variant = trim((string) $item['variant_value']);
                $line = '▪️ <b>' . (int) $item['quantity'] . '×</b> ' . self::escape($item['product_name']);
                if ($variant !== '') {
                    $line .= ' <i>· ' . self::escape($variant) . '</i>';
                }

                if ($lines !== [] && $length + strlen($line) + 1 > 4000) {
                    if (!self::send($heading . "\n{$divider}\n" . implode("\n", $lines) . "\n{$divider}\n" . $summary, $linkButton)) {
                        throw new \RuntimeException('Envoi Telegram incomplet.');
                    }
                    $lines = [];
                    $length = strlen($heading) + strlen($divider) + strlen($summary) + 8;
                }
                $lines[] = $line;
                $length += strlen($line) + 1;
            }

            $items = $lines === [] ? '' : implode("\n", $lines) . "\n{$divider}\n";
            if (self::send($heading . "\n{$divider}\n" . $items . $summary, $linkButton)) return;
        } catch (\Throwable) {
            // A notification failure must not undo the payment or expose credentials.
        }
        error_log('Telegram : notification échouée pour la commande ' . (int) $order['id']);
    }

    public static function send(string $text, ?array $linkButton = null): bool
    {
        if (!self::configured()) {
            return false;
        }
        $fields = ['chat_id' => config('telegram.chat_id'), 'text' => $text, 'parse_mode' => 'HTML'];
        if ($linkButton !== null) {
            $fields['reply_markup'] = json_encode(['inline_keyboard' => [[$linkButton]]], JSON_THROW_ON_ERROR);
        }
        return self::call('sendMessage', $fields) !== null;
    }

    public static function discoverChatIds(): array
    {
        $updates = self::call('getUpdates', []);
        if ($updates === null) {
            throw new \InvalidArgumentException('Telegram ne répond pas à la recherche. Vérifiez le jeton et utilisez un bot dédié sans webhook Telegram.');
        }

        $ids = [];
        foreach ($updates as $update) {
            $message = $update['message'] ?? [];
            if (preg_match('/\A\/dg_chat(?:@[A-Za-z0-9_]+)?\z/', (string) ($message['text'] ?? ''))) {
                $id = (string) ($message['chat']['id'] ?? '');
                if (preg_match('/\A-?[1-9][0-9]{0,18}\z/', $id)) {
                    $ids[] = $id;
                }
            }
        }
        return array_values(array_unique($ids));
    }

    private static function escape(string $text): string
    {
        return str_replace(['&', '<', '>'], ['&amp;', '&lt;', '&gt;'], $text);
    }

    private static function call(string $method, array $fields): ?array
    {
        $token = (string) config('telegram.bot_token');
        if (!preg_match('/\A[0-9]+:[A-Za-z0-9_-]+\z/', $token)) {
            return null;
        }
        $curl = curl_init('https://api.telegram.org/bot' . $token . '/' . $method);
        try {
            curl_setopt_array($curl, [
                CURLOPT_POST => true,
                CURLOPT_POSTFIELDS => http_build_query($fields),
                CURLOPT_RETURNTRANSFER => true,
                CURLOPT_CONNECTTIMEOUT => 2,
                CURLOPT_TIMEOUT => 4,
            ]);
            $body = curl_exec($curl);
            $result = is_string($body) ? json_decode($body, true, flags: JSON_BIGINT_AS_STRING) : null;
            return curl_getinfo($curl, CURLINFO_HTTP_CODE) === 200 && ($result['ok'] ?? false) === true
                && is_array($result['result'] ?? null) ? $result['result'] : null;
        } finally {
            curl_close($curl);
        }
    }
}
