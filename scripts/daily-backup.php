<?php

if (PHP_SAPI !== 'cli') {
    http_response_code(404);
    exit;
}

require __DIR__ . '/../vendor/autoload.php';
require __DIR__ . '/../app/admin/operation-functions.php';

$backupDir = __DIR__ . '/../storage/admin-backups';
$b2Credentials = [(string) config('b2.key_id'), (string) config('b2.app_key'), (string) config('b2.bucket_id')];
$remoteConfigured = !in_array('', $b2Credentials, true);

try {
    $archive = createDgDatabaseBackup($backupDir, remote: $remoteConfigured);
    echo "Sauvegarde créée : " . basename($archive) . "\n";

    if ($remoteConfigured) {
        (new \App\Services\B2Client(...$b2Credentials))->upload($archive, 'dg-backups/' . basename($archive));
        echo "Copie Backblaze B2 envoyée.\n";
    } else {
        echo "Backblaze B2 non configuré, sauvegarde locale uniquement.\n";
    }
} catch (RuntimeException $exception) {
    fwrite(STDERR, "Échec de la sauvegarde : " . $exception->getMessage() . "\n");
    exit(1);
}

$retentionDays = 30;
$cutoff = time() - $retentionDays * 86400;
$pruned = 0;
foreach (glob($backupDir . '/*.sql') ?: [] as $file) {
    if (preg_match(DG_DATABASE_BACKUP_NAME, basename($file)) && is_file($file) && !is_link($file) && filemtime($file) < $cutoff) {
        unlink($file);
        $pruned++;
    }
}
echo "Sauvegardes locales supprimées (plus de {$retentionDays} jours) : {$pruned}\n";
