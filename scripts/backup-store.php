<?php

declare(strict_types=1);

use App\Core\Database;

if (PHP_SAPI !== 'cli') {
    http_response_code(404);
    exit;
}

require __DIR__ . '/../vendor/autoload.php';
require __DIR__ . '/../app/admin/operation-functions.php';

$destination = $argv[1] ?? '';
if (!str_starts_with($destination, '/') || !is_dir($destination) || !is_writable($destination)) {
    fwrite(STDERR, "Usage : php scripts/backup-store.php /dossier/prive [--verify] [--b2]\n");
    exit(2);
}
$destination = realpath($destination);
$public = realpath(__DIR__ . '/../public');
if ($destination === false || $destination === $public || str_starts_with($destination . '/', $public . '/')
    || (fileperms($destination) & 0077) !== 0) {
    fwrite(STDERR, "Utilisez un dossier hors du site public, accessible uniquement au compte de sauvegarde (0700).\n");
    exit(2);
}

umask(0077);
$stamp = gmdate('Ymd-His') . '-' . bin2hex(random_bytes(6));
$remote = in_array('--b2', $argv, true);
$work = $destination . '/.dg-' . $stamp;
$archivePath = $work . '/snapshot.zip';
$archiveTarget = $destination . '/' . ($remote ? 'dg_remote_' : 'dg_local_') . $stamp . '.zip';
$dump = null;
$restoredDump = $work . '/restore.sql';
try {
    if (!mkdir($work, 0700)) {
        throw new RuntimeException('Impossible de créer le dossier de travail.');
    }
    $dump = createDgDatabaseBackup($work);
    $archive = new PharData($archivePath);
    $archive->addFile($dump, 'database.sql');
    $images = $public . '/assets/images';
    $iterator = new RecursiveIteratorIterator(new RecursiveDirectoryIterator($images, FilesystemIterator::SKIP_DOTS));
    $manifest = [];
    foreach ($iterator as $file) {
        if (!$file->isFile() || $file->isLink() || !preg_match('/\.(?:avif|gif|ico|jpe?g|png|svg|webp)$/i', $file->getFilename())) {
            continue;
        }
        $path = $file->getPathname();
        $name = 'assets/images/' . substr($path, strlen($images) + 1);
        $archive->addFile($path, $name);
        $manifest[$name] = hash_file('sha256', $path);
    }
    $archive->addFromString('media-sha256.json', json_encode($manifest, JSON_THROW_ON_ERROR | JSON_PRETTY_PRINT));
    unset($archive);

    if (in_array('--verify', $argv, true)) {
        $archive = new PharData($archivePath);
        $media = json_decode($archive['media-sha256.json']->getContent(), true, flags: JSON_THROW_ON_ERROR);
        foreach ($media as $name => $hash) {
            if (hash('sha256', $archive[$name]->getContent()) !== $hash) {
                throw new RuntimeException('L’intégrité des images a échoué.');
            }
        }
        file_put_contents($restoredDump, $archive['database.sql']->getContent());
        $restored = restoreDgDatabaseBackup($restoredDump);
        try {
            $db = Database::connection();
            $products = (int) $db->query("SELECT COUNT(*) FROM `$restored`.products")->fetchColumn();
            $orders = (int) $db->query("SELECT COUNT(*) FROM `$restored`.orders")->fetchColumn();
            echo "Restauration isolée : $products produits, $orders commandes, " . count($media) . " médias vérifiés.\n";
        } finally {
            $db->exec("DROP DATABASE `$restored`");
        }
        unset($archive);
    }

    if (!rename($archivePath, $archiveTarget)) {
        throw new RuntimeException('Impossible de publier l’archive.');
    }
    echo basename($archiveTarget), PHP_EOL;
    if ($remote) {
        $client = new \App\Services\B2Client(
            (string) config('b2.key_id'), (string) config('b2.app_key'), (string) config('b2.bucket_id')
        );
        $client->upload($archiveTarget, 'dg-backups/' . basename($archiveTarget));
        echo "Archive copiée sur Backblaze B2.\n";
    }
} catch (Throwable $error) {
    fwrite(STDERR, $error->getMessage() . PHP_EOL);
    $failed = true;
} finally {
    foreach ([$dump, $archivePath, $restoredDump] as $path) {
        if ($path !== null && is_file($path)) {
            unlink($path);
        }
    }
    if (is_dir($work)) {
        rmdir($work);
    }
}
exit(empty($failed) ? 0 : 1);
