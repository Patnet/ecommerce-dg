<?php

declare(strict_types=1);

namespace App\Services;

use RuntimeException;

final class B2Client
{
    private const AUTH_URL = 'https://api.backblazeb2.com/b2api/v4/b2_authorize_account';

    public function __construct(
        private readonly string $keyId,
        private readonly string $appKey,
        private readonly string $bucketId,
    ) {
    }

    public function verifyWriteAccess(): void
    {
        $this->uploadAuthorization();
    }

    /**
     * Envoie un fichier local vers B2 sous le chemin distant donné
     * (ex: "dg-backups/snapshot.zip").
     */
    public function upload(string $localPath, string $remotePath): void
    {
        $size = filesize($localPath);
        $hash = sha1_file($localPath);
        if ($size === false || $hash === false) {
            throw new RuntimeException('Impossible de lire le fichier local : ' . $localPath);
        }

        $uploadUrl = $this->uploadAuthorization();
        $stream = fopen($localPath, 'rb');
        if ($stream === false) {
            throw new RuntimeException('Impossible d’ouvrir le fichier local : ' . $localPath);
        }

        $ch = curl_init($uploadUrl['uploadUrl']);
        try {
            curl_setopt_array($ch, [
                CURLOPT_UPLOAD         => true,
                CURLOPT_CUSTOMREQUEST  => 'POST',
                CURLOPT_INFILE        => $stream,
                CURLOPT_INFILESIZE    => $size,
                CURLOPT_RETURNTRANSFER => true,
                CURLOPT_TIMEOUT        => 60,
                CURLOPT_HTTPHEADER     => [
                    'Authorization: ' . $uploadUrl['authorizationToken'],
                    'X-Bz-File-Name: ' . rawurlencode($remotePath),
                    'Content-Type: ' . (str_ends_with($remotePath, '.sql') ? 'application/sql' : 'application/zip'),
                    'X-Bz-Server-Side-Encryption: AES256',
                    'Content-Length: ' . $size,
                    'X-Bz-Content-Sha1: ' . $hash,
                ],
            ]);
            $response = curl_exec($ch);
            $code = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        } finally {
            curl_close($ch);
            fclose($stream);
        }

        if ($response === false || $code !== 200) {
            throw new RuntimeException('Échec de l\'envoi vers B2 (HTTP ' . $code . ').');
        }
    }

    /** @return array{uploadUrl:string, authorizationToken:string} */
    private function uploadAuthorization(): array
    {
        if ($this->keyId === '' || $this->appKey === '' || $this->bucketId === '') {
            throw new RuntimeException('Renseignez les trois identifiants Backblaze avant le test.');
        }

        $auth = $this->authorize();
        return $this->getUploadUrl($auth['apiUrl'], $auth['authorizationToken']);
    }

    /** @return array{apiUrl:string, authorizationToken:string} */
    private function authorize(): array
    {
        $ch = curl_init(self::AUTH_URL);
        curl_setopt_array($ch, [
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_TIMEOUT        => 30,
            CURLOPT_HTTPHEADER     => [
                'Authorization: Basic ' . base64_encode($this->keyId . ':' . $this->appKey),
            ],
        ]);
        $response = curl_exec($ch);
        $code     = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        curl_close($ch);

        if ($response === false || $code !== 200) {
            throw new RuntimeException('Authentification B2 échouée (HTTP ' . $code . '). Vérifiez la clé et la clé applicative.');
        }

        $data = json_decode((string) $response, true);
        if (!is_array($data) || !isset($data['apiInfo']['storageApi']['apiUrl'], $data['authorizationToken'])) {
            throw new RuntimeException('Réponse B2 invalide lors de l\'authentification.');
        }

        return [
            'apiUrl'             => (string) $data['apiInfo']['storageApi']['apiUrl'],
            'authorizationToken' => (string) $data['authorizationToken'],
        ];
    }

    /** @return array{uploadUrl:string, authorizationToken:string} */
    private function getUploadUrl(string $apiUrl, string $authToken): array
    {
        $ch = curl_init($apiUrl . '/b2api/v4/b2_get_upload_url');
        curl_setopt_array($ch, [
            CURLOPT_POST           => true,
            CURLOPT_POSTFIELDS     => json_encode(['bucketId' => $this->bucketId]),
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_TIMEOUT        => 30,
            CURLOPT_HTTPHEADER     => [
                'Authorization: ' . $authToken,
                'Content-Type: application/json',
            ],
        ]);
        $response = curl_exec($ch);
        $code     = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        curl_close($ch);

        if ($response === false || $code !== 200) {
            throw new RuntimeException('Obtention de l\'URL d\'upload B2 échouée (HTTP ' . $code . '). Vérifiez le bucketId.');
        }

        $data = json_decode((string) $response, true);
        if (!is_array($data) || !isset($data['uploadUrl'], $data['authorizationToken'])) {
            throw new RuntimeException('Réponse B2 invalide (URL d\'upload).');
        }

        return [
            'uploadUrl'          => (string) $data['uploadUrl'],
            'authorizationToken' => (string) $data['authorizationToken'],
        ];
    }
}
