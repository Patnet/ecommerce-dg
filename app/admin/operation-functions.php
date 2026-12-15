<?php

use App\Core\Request;

const DG_DATABASE_BACKUP_NAME = '/\A(?:dg-|dg_(?:local|remote)_)(\d{8}-\d{6}-[a-f0-9]{12})\.sql\z/';

function createDgDatabaseBackup(string $directory, bool $remote = false): string
{
    $binary = (string) config('backup.mysqldump');
    if (!is_executable($binary) || (!is_dir($directory) && !mkdir($directory, 0700, true) && !is_dir($directory))) {
        throw new RuntimeException('La sauvegarde n’est pas disponible sur ce serveur MAMP.');
    }
    $prefix = $remote ? 'dg_remote_' : 'dg_local_';
    $file = $directory . '/' . $prefix . gmdate('Ymd-His') . '-' . bin2hex(random_bytes(6)) . '.sql';
    $temporary = $file . '.part';
    $output = fopen($temporary, 'xb');
    if ($output === false) throw new RuntimeException('Impossible de créer le fichier de sauvegarde.');
    chmod($temporary, 0600);
    $success = false;
    try {
        $process = proc_open([
            $binary, '--host=' . config('database.host'), '--port=' . config('database.port'),
            '--user=' . config('database.user'), '--single-transaction', '--quick', '--no-tablespaces',
            '--set-gtid-purged=OFF', '--default-character-set=utf8mb4', '--', config('database.name'),
        ], [0 => ['file', '/dev/null', 'r'], 1 => $output, 2 => ['pipe', 'w']], $pipes, null, [
            'MYSQL_PWD' => (string) config('database.pass'),
        ]);
        if (!is_resource($process)) throw new RuntimeException('Impossible de démarrer la sauvegarde.');
        stream_get_contents($pipes[2]);
        fclose($pipes[2]);
        $exitCode = proc_close($process);
        if ($exitCode !== 0 || !rename($temporary, $file)) throw new RuntimeException('La sauvegarde MySQL a échoué.');
        $success = true;
    } finally {
        fclose($output);
        if (!$success && is_file($temporary)) unlink($temporary);
    }
    return $file;
}

function createDgAdmin(PDO $db, Request $request, string $role): int
{
    $name = trim((string) $request->input('name'));
    $email = trim((string) $request->input('email'));
    $password = (string) $request->input('password');
    if ($name === '' || mb_strlen($name) > 100 || strlen($email) > 190 || !filter_var($email, FILTER_VALIDATE_EMAIL)
        || strlen($password) < 12 || strlen($password) > 72 || str_contains($password, "\0")) {
        throw new InvalidArgumentException('Vérifiez le nom, l’adresse e-mail et le mot de passe (12 à 72 octets).');
    }

    try {
        $db->prepare('INSERT INTO admin_users (name,email,password_hash,role) VALUES (?,?,?,?)')
            ->execute([$name, $email, password_hash($password, PASSWORD_DEFAULT), $role]);
    } catch (PDOException $exception) {
        if ($exception->getCode() === '23000') {
            throw new InvalidArgumentException('Cette adresse e-mail est déjà utilisée.', 0, $exception);
        }
        throw $exception;
    }
    return (int) $db->lastInsertId();
}

function restoreDgDatabaseBackup(string $path): string
{
    $binary = (string) config('backup.mysql');
    if (!is_executable($binary) || !is_file($path) || is_link($path)) {
        throw new RuntimeException('Archive locale introuvable.');
    }

    $database = 'dg_restore_' . bin2hex(random_bytes(6));
    $pdo = \App\Core\Database::connection();
    $pdo->exec("CREATE DATABASE `$database` CHARACTER SET utf8mb4");
    $complete = false;
    try {
        $process = proc_open([
            $binary, '--host=' . config('database.host'), '--port=' . config('database.port'),
            '--user=' . config('database.user'), '--default-character-set=utf8mb4',
            '--binary-mode', '--one-database', '--', $database,
        ], [0 => ['file', $path, 'r'], 1 => ['file', '/dev/null', 'w'], 2 => ['pipe', 'w']], $pipes, null, [
            'MYSQL_PWD' => (string) config('database.pass'),
        ]);
        if (!is_resource($process)) throw new RuntimeException('MySQL est indisponible.');
        stream_get_contents($pipes[2]);
        fclose($pipes[2]);
        if (proc_close($process) !== 0) throw new RuntimeException('La restauration de la copie a échoué.');
        $pdo->query("SELECT id FROM `$database`.orders LIMIT 1")->fetch();
        $pdo->query("SELECT id FROM `$database`.products LIMIT 1")->fetch();
        $complete = true;
        return $database;
    } catch (PDOException $exception) {
        throw new RuntimeException('La copie restaurée est incomplète.', 0, $exception);
    } finally {
        if (!$complete) $pdo->exec("DROP DATABASE `$database`");
    }
}

function editorCataloguePhotos(PDO $db): array
{
    $photos = [];
    foreach ($db->query('SELECT i.url, p.name FROM product_images i JOIN products p ON p.id=i.product_id ORDER BY p.name,i.sort_order,i.id') as $photo) {
        if (str_starts_with($photo['url'], '/assets/images/') || parse_url($photo['url'], PHP_URL_SCHEME) === 'https') {
            $photos[$photo['url']] = $photo['name'] . ' · ' . basename($photo['url']);
        }
    }
    return $photos;
}
