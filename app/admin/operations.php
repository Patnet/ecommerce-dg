<?php

use App\Core\AdminRoles;
use App\Core\Csrf;
use App\Core\Database;
use App\Core\Request;
use App\Core\Response;
use App\Core\View;

$adminPage = static function (Request $request, int $count, int $perPage = 10, string $param = 'page'): array {
    $pages = max(1, (int) ceil($count / $perPage));
    $rawPage = $request->query($param, 1);
    $page = is_scalar($rawPage) ? min($pages, max(1, (int) $rawPage)) : 1;
    return [$page, $pages, (int) (($page - 1) * $perPage), $perPage];
};

$users = static function (Request $request) use ($requireAdmin, $adminPage): Response {
    if ($denied = $requireAdmin(true)) return $denied;
    $db = Database::connection();
    $error = null;
    $createOpen = false;
    $userForm = ['name' => '', 'email' => '', 'role' => ''];
    if ($request->method() === 'POST') {
        $token = $request->input('csrf_token');
        if (!is_string($token) || !Csrf::verify($token)) return Response::html('La session a expiré.', 419);
        try {
            $action = $request->input('action');
            if ($action === 'create') {
                $createOpen = true;
                foreach (array_keys($userForm) as $field) {
                    $value = $request->input($field);
                    $userForm[$field] = is_string($value) ? mb_substr($value, 0, 190) : '';
                }
                $role = $userForm['role'];
                if (!isset(AdminRoles::TEAM[$role])) throw new InvalidArgumentException('Sélectionnez un rôle autorisé.');
                createDgAdmin($db, $request, $role);
            } elseif (in_array($action, ['revoke', 'enable'], true)) {
                $active = $action === 'enable' ? 1 : 0;
                $query = $db->prepare("UPDATE admin_users SET active=?, session_version=session_version+1 WHERE id=? AND role IN ('co_owner','staff','catalogue','orders') AND active<>?");
                $query->execute([$active, (int) $request->input('id'), $active]);
                if ($query->rowCount() !== 1) throw new InvalidArgumentException('Cet accès ne peut pas être modifié.');
            } else {
                throw new InvalidArgumentException('Action inconnue.');
            }
            return Response::redirect('/admin/utilisateurs?saved=1', 303);
        } catch (InvalidArgumentException $exception) {
            $error = $exception->getMessage();
        }
    }

    $adminPath = '/admin/utilisateurs';
    $pageTitle = 'Utilisateurs';
    [$page, $pages, $offset, $limit] = $adminPage($request, (int) $db->query('SELECT COUNT(*) FROM admin_users')->fetchColumn());
    $users = $db->query("SELECT id,name,email,role,active,last_login_at,last_access_at FROM admin_users ORDER BY id LIMIT $limit OFFSET $offset")->fetchAll();
    $saved = $request->query('saved') === '1';
    return Response::html(View::render('admin/users', compact('users', 'adminPath', 'pageTitle', 'page', 'pages', 'error', 'saved', 'userForm', 'createOpen')), $error === null ? 200 : 422);
};
$router->get('/admin/utilisateurs', $users);
$router->post('/admin/utilisateurs', $users);

$router->get('/admin/commandes', static function (Request $request) use ($requireAdmin, $adminPage): Response {
    if ($denied = $requireAdmin()) return $denied;
    $db = Database::connection();
    $adminPath = '/admin/commandes';
    $pageTitle = 'Commandes';
    $filter = $request->query('suivi');
    $queue = is_string($filter) ? (\App\Models\Order::ADMIN_QUEUES[$filter] ?? null) : null;
    $where = $queue === null ? '' : ' WHERE ' . $queue[1];
    $paginationFilters = $queue === null ? [] : ['suivi' => $filter];
    [$page, $pages, $offset, $limit] = $adminPage($request, (int) $db->query('SELECT COUNT(*) FROM orders' . $where)->fetchColumn());
    $orders = $db->query("SELECT id, created_at, status, total_cents FROM orders $where ORDER BY id DESC LIMIT $limit OFFSET $offset")->fetchAll();
    $orderLabels = \App\Models\OrderItem::labelsByOrder(array_column($orders, 'id'));
    return Response::html(View::render('admin/orders', compact('orders', 'orderLabels', 'adminPath', 'pageTitle', 'page', 'pages', 'queue', 'paginationFilters')));
});

$router->get('/admin/commandes/{id}', static function (Request $request, array $params) use ($requireAdmin): Response {
    if ($denied = $requireAdmin()) return $denied;
    $order = ctype_digit($params['id']) ? \App\Models\Order::find((int) $params['id']) : null;
    if ($order === null) return Response::notFound();

    \App\Core\Lang::set('fr');
    $items = \App\Models\OrderItem::detailsForOrder((int) $order['id']);
    $adminPath = '/admin/commandes';
    $pageTitle = 'Commande #' . (int) $order['id'];
    $saved = $request->query('saved') === '1';
    $error = \App\Core\Flash::consume()['message'] ?? null;
    return Response::html(View::render('admin/order-details', compact('order', 'items', 'adminPath', 'pageTitle', 'saved', 'error')));
});

$router->post('/admin/commandes/{id}', static function (Request $request, array $params) use ($requireAdmin): Response {
    $action = $request->input('action');
    if ($denied = $requireAdmin($action === 'refund')) return $denied;
    $token = $request->input('csrf_token');
    if (!is_string($token) || !Csrf::verify($token)) return Response::html('La session a expiré.', 419);
    if (!ctype_digit($params['id'])) return Response::notFound();
    $id = (int) $params['id'];
    $destination = '/admin/commandes/' . $id;

    try {
        if ($action === 'ship') {
            if (!\App\Services\AdminOrderService::ship($id, (string) $request->input('carrier'), (string) $request->input('tracking'))) {
                throw new InvalidArgumentException('Le suivi est inchangé ou la commande est indisponible.');
            }
        } elseif ($action === 'deliver' && $request->input('received') === '1') {
            if (!\App\Services\AdminOrderService::deliver($id)) {
                throw new InvalidArgumentException('La livraison ne peut pas être confirmée pour cette commande.');
            }
        } elseif ($action === 'refund' && $request->input('confirm_refund') === '1') {
            \App\Services\AdminOrderService::refundTest($id);
        } else {
            return Response::html('Action non confirmée.', 422);
        }
        return Response::redirect($destination . '?saved=1', 303);
    } catch (InvalidArgumentException $exception) {
        \App\Core\Flash::error($exception->getMessage());
    } catch (\Stripe\Exception\ApiErrorException $exception) {
        error_log('Stripe test refund failed: ' . $exception->getStripeCode());
        \App\Core\Flash::error('Stripe n’a pas confirmé le remboursement. Vérifiez le paiement avant de réessayer.');
    }
    return Response::redirect($destination, 303);
});

$backupDir = dirname(__DIR__, 2) . '/storage/admin-backups';
$backup = static function (Request $request) use ($requireAdmin, $backupDir, $adminPage): Response {
    if ($denied = $requireAdmin(true)) return $denied;
    $b2Credentials = [(string) config('b2.key_id'), (string) config('b2.app_key'), (string) config('b2.bucket_id')];
    $remoteConfigured = !in_array('', $b2Credentials, true);
    $error = null;
    if ($request->method() === 'POST') {
        $token = $request->input('csrf_token');
        if (!is_string($token) || !Csrf::verify($token)) return Response::html('La session a expiré.', 419);
        try {
            if ($request->input('action') === 'restore') {
                if ($request->input('confirmed') !== '1') {
                    throw new RuntimeException('Confirmez la restauration dans la fenêtre prévue.');
                }
                $name = $request->input('file');
                if (!is_string($name) || !preg_match(DG_DATABASE_BACKUP_NAME, $name)) {
                    throw new RuntimeException('Archive introuvable.');
                }
                $restored = restoreDgDatabaseBackup($backupDir . '/' . $name);
                return Response::redirect('/admin/sauvegardes?' . http_build_query(['restored' => $restored]), 303);
            }
            if ($request->input('action') === 'remote') {
                if (!$remoteConfigured) {
                    throw new RuntimeException('Renseignez les identifiants Backblaze dans les réglages.');
                }

                $archive = createDgDatabaseBackup($backupDir, remote: true);
                try {
                    (new \App\Services\B2Client(...$b2Credentials))->upload($archive, 'dg-backups/' . basename($archive));
                } catch (RuntimeException $exception) {
                    throw new RuntimeException('Sauvegarde locale créée. La copie Backblaze a échoué. ' . $exception->getMessage(), 0, $exception);
                }
                return Response::redirect('/admin/sauvegardes?remote=1', 303);
            }
            createDgDatabaseBackup($backupDir);
            return Response::redirect('/admin/sauvegardes?saved=1', 303);
        } catch (RuntimeException $exception) {
            $error = $exception->getMessage();
        }
    }
    $adminPath = '/admin/sauvegardes';
    $pageTitle = 'Sauvegardes';
    $filesByStamp = [];
    foreach (glob($backupDir . '/*.sql') ?: [] as $file) {
        if (preg_match(DG_DATABASE_BACKUP_NAME, basename($file), $matches) && is_file($file) && !is_link($file)) {
            $filesByStamp[$file] = $matches[1];
        }
    }
    arsort($filesByStamp, SORT_STRING);
    $files = array_keys($filesByStamp);
    [$page, $pages, $offset, $limit] = $adminPage($request, count($files));
    $files = array_slice($files, $offset, $limit);
    $saved = $request->query('saved') === '1';
    $remoteSaved = $request->query('remote') === '1';
    $restored = $request->query('restored');
    $restored = is_string($restored) && preg_match('/\Adg_restore_[a-f0-9]{12}\z/', $restored) ? $restored : null;
    return Response::html(View::render('admin/backups', compact('files', 'adminPath', 'pageTitle', 'page', 'pages', 'error', 'saved', 'restored', 'remoteConfigured', 'remoteSaved')), $error === null ? 200 : 422);
};

$router->get('/admin/sauvegardes', $backup);
$router->post('/admin/sauvegardes', $backup);
$router->get('/admin/sauvegardes/{file}', static function (Request $request, array $params) use ($requireAdmin, $backupDir): Response {
    if ($denied = $requireAdmin(true)) return $denied;
    $name = $params['file'];
    if (!preg_match(DG_DATABASE_BACKUP_NAME, $name)) return Response::notFound();
    $path = $backupDir . '/' . $name;
    return is_file($path) && !is_link($path) ? Response::download($path, $name) : Response::notFound();
});

