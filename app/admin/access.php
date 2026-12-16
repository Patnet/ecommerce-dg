<?php

use App\Core\AdminRoles;
use App\Core\AdminTotp;
use App\Core\Auth;
use App\Core\Csrf;
use App\Core\Database;
use App\Core\Request;
use App\Core\Response;
use App\Core\Session;
use App\Core\View;
use App\Models\AdminLoginHistory;
use App\Services\AdminHelpGuide;

$adminAccount = static function (): ?array {
    Session::start();
    if (!isset($_SESSION['admin_id'], $_SESSION['admin_version'])
        || (($_SESSION['admin_mfa'] ?? false) !== true && AdminTotp::required())) {
        return null;
    }
    $query = Database::connection()->prepare('SELECT id, name, email, role, avatar IS NOT NULL AS has_avatar FROM admin_users WHERE id=? AND active=1 AND session_version=?');
    $query->execute([$_SESSION['admin_id'], $_SESSION['admin_version']]);
    return $query->fetch() ?: null;
};

$requireAdmin = static function (bool $ownerOnly = false) use ($isLocalAdmin, $adminAccount): ?Response {
    if (!$isLocalAdmin()) {
        return Response::notFound();
    }
    $admin = $adminAccount();
    $request = Request::fromGlobals();
    if ($admin === null) {
        if ($request->method() === 'GET' && preg_match('~\A/admin/commandes/[1-9][0-9]*\z~', $request->path())) {
            $_SESSION['admin_order_return'] = $request->path();
        }
        return Response::redirect('/admin/connexion');
    }
    if (!AdminRoles::allows($admin['role'], $request->path(), $ownerOnly)) {
        if (!$ownerOnly && $request->path() === '/admin') {
            return Response::redirect(AdminRoles::home($admin['role']));
        }
        return Response::html($ownerOnly ? 'Accès réservé au propriétaire.' : 'Cette section est réservée à un autre rôle.', 403);
    }
    Database::connection()->prepare('UPDATE admin_users SET last_access_at = UTC_TIMESTAMP()
        WHERE id = ? AND (last_access_at IS NULL OR last_access_at < UTC_TIMESTAMP() - INTERVAL 1 MINUTE)')
        ->execute([$admin['id']]);
    $_SESSION['admin_has_avatar'] = (bool) $admin['has_avatar'];
    $_SESSION['admin_role'] = $admin['role'];
    $_SESSION['admin_name'] = $admin['name'];
    $_SESSION['admin_email'] = $admin['email'];
    return null;
};

$finishAdminLogin = static function (array $account, bool $mfa): Response {
    session_regenerate_id(true);
    $destination = $_SESSION['admin_order_return'] ?? '/admin';
    unset($_SESSION['admin_challenge'], $_SESSION['admin_order_return']);
    $_SESSION['admin_id'] = (int) $account['id'];
    $_SESSION['admin_role'] = $account['role'];
    $_SESSION['admin_version'] = (int) $account['session_version'];
    $_SESSION['admin_mfa'] = $mfa;
    try {
        AdminLoginHistory::record((int) $account['id'], $_SERVER);
    } catch (PDOException) {
        error_log('Impossible de journaliser la connexion admin.');
    }
    return Response::redirect(
        AdminRoles::allows($account['role'], $destination) ? $destination : AdminRoles::home($account['role']),
        303
    );
};

$adminLogin = static function (Request $request) use ($isLocalAdmin, $adminAccount, $finishAdminLogin): Response {
    if (!$isLocalAdmin()) {
        return Response::notFound();
    }
    if (($admin = $adminAccount()) !== null) {
        return Response::redirect(AdminRoles::home($admin['role']));
    }

    $db = Database::connection();
    $setup = !(int) $db->query('SELECT COUNT(*) FROM admin_users')->fetchColumn();
    $error = null;
    $mfaRequired = AdminTotp::required();
    $challenge = $_SESSION['admin_challenge'] ?? null;
    if ($challenge !== null && (!$mfaRequired || $challenge['expires'] <= time() || $challenge['remaining'] < 1)) {
        unset($_SESSION['admin_challenge']);
        $challenge = null;
    }
    if ($request->method() === 'POST') {
        $token = $request->input('csrf_token');
        if (!is_string($token) || !Csrf::verify($token)) {
            return Response::html('La session a expiré.', 419);
        }
        try {
            if ($request->input('stage') === 'cancel') {
                unset($_SESSION['admin_challenge']);
                return Response::redirect('/admin/connexion', 303);
            }
            if ($request->input('stage') === 'totp') {
                if ($challenge === null) {
                    throw new InvalidArgumentException('Reconnectez-vous pour vérifier le code.');
                }
                $challenge['remaining']--;
                $_SESSION['admin_challenge'] = $challenge;
                $lookup = $db->prepare('SELECT * FROM admin_users WHERE id = ? AND session_version = ? AND active = 1');
                $lookup->execute([$challenge['id'], $challenge['version']]);
                $account = $lookup->fetch();
                $ip = $_SERVER['REMOTE_ADDR'] ?? '';
                if ($account && Auth::tooManyAttempts($account['email'], $ip)) {
                    unset($_SESSION['admin_challenge']);
                    throw new InvalidArgumentException('Connexion indisponible. Réessayez dans quelques minutes.');
                }
                $code = $request->input('code');
                $step = $account && is_string($code)
                    ? AdminTotp::matchingStep($account['totp_secret'] ?? $challenge['secret'] ?? '', trim($code), time())
                    : null;
                if ($step === null || !$account) {
                    if ($account) {
                        $db->prepare('INSERT INTO login_attempts (email, ip) VALUES (?,?)')->execute([$account['email'], $ip]);
                    }
                    throw new InvalidArgumentException('Code incorrect. Vérifiez votre application d’authentification.');
                }
                if ($account['totp_secret'] === null) {
                    $update = $db->prepare('UPDATE admin_users SET totp_secret = ?, totp_last_step = ?,
                        last_login_at = UTC_TIMESTAMP(), last_access_at = UTC_TIMESTAMP()
                        WHERE id = ? AND session_version = ? AND active = 1 AND totp_secret IS NULL');
                    $update->execute([$challenge['secret'], $step, $account['id'], $challenge['version']]);
                } else {
                    $update = $db->prepare('UPDATE admin_users SET totp_last_step = ?,
                        last_login_at = UTC_TIMESTAMP(), last_access_at = UTC_TIMESTAMP()
                        WHERE id = ? AND session_version = ? AND active = 1 AND totp_secret = ?
                        AND (totp_last_step IS NULL OR totp_last_step < ?)');
                    $update->execute([$step, $account['id'], $challenge['version'], $account['totp_secret'], $step]);
                }
                if ($update->rowCount() !== 1) {
                    throw new InvalidArgumentException('Attendez un nouveau code ou reconnectez-vous.');
                }

                return $finishAdminLogin($account, true);
            }
            $email = trim((string) $request->input('email'));
            $password = (string) $request->input('password');
            if ($setup) {
                if ($request->input('setup') !== '1' || !(int) $db->query("SELECT GET_LOCK(CONCAT(DATABASE(), ':dg-admin-owner'), 5)")->fetchColumn()) {
                    throw new InvalidArgumentException('Actualisez la page et réessayez.');
                }
                try {
                    if ((int) $db->query('SELECT COUNT(*) FROM admin_users')->fetchColumn()) {
                        return Response::redirect('/admin/connexion', 303);
                    }
                    $id = createDgAdmin($db, $request, 'owner');
                    $account = ['id' => $id, 'session_version' => 1, 'role' => 'owner'];
                } finally {
                    $db->query("SELECT RELEASE_LOCK(CONCAT(DATABASE(), ':dg-admin-owner'))");
                }
            } else {
                $ip = $_SERVER['REMOTE_ADDR'] ?? '';
                if (strlen($email) > 190 || strlen($password) > 72 || Auth::tooManyAttempts($email, $ip)) {
                    throw new InvalidArgumentException('Connexion indisponible. Réessayez dans quelques minutes.');
                }
                $query = $db->prepare('SELECT * FROM admin_users WHERE email=? AND active=1');
                $query->execute([$email]);
                $account = $query->fetch();
                if (!$account || !password_verify($password, $account['password_hash'])) {
                    $db->prepare('INSERT INTO login_attempts (email, ip) VALUES (?,?)')->execute([$email, $ip]);
                    throw new InvalidArgumentException('Adresse e-mail ou mot de passe incorrect.');
                }
            }
            if (!$mfaRequired) {
                $update = $db->prepare('UPDATE admin_users SET last_login_at = UTC_TIMESTAMP(), last_access_at = UTC_TIMESTAMP()
                    WHERE id = ? AND session_version = ? AND active = 1');
                $update->execute([$account['id'], $account['session_version']]);
                return $finishAdminLogin($account, false);
            }

            session_regenerate_id(true);
            $_SESSION['admin_challenge'] = [
                'id' => (int) $account['id'],
                'version' => (int) $account['session_version'],
                'email' => $email,
                'secret' => empty($account['totp_secret']) ? AdminTotp::secret() : null,
                'expires' => time() + 300,
                'remaining' => 5,
            ];
            return Response::redirect('/admin/connexion', 303);
        } catch (InvalidArgumentException $exception) {
            $error = $exception->getMessage();
        }
    }
    return Response::html(View::render('admin/sign-in', compact('setup', 'error', 'challenge')), $error === null ? 200 : 422)
        ->withHeader('Cache-Control', 'no-store');
};

$router->get('/admin/connexion', $adminLogin);
$router->post('/admin/connexion', $adminLogin);
$router->get('/admin/profil', static function () use ($requireAdmin): Response {
    if ($denied = $requireAdmin()) return $denied;
    return Response::html(View::render('admin/profile', [
        'history' => AdminLoginHistory::forAdmin((int) $_SESSION['admin_id']),
    ]))->withHeader('Cache-Control', 'no-store');
});
$router->get('/admin/aide', static function () use ($requireAdmin): Response {
    if ($denied = $requireAdmin()) return $denied;
    return Response::html(AdminHelpGuide::pdf())
        ->withHeader('Content-Type', 'application/pdf')
        ->withHeader('Content-Disposition', 'inline; filename="guide-administration-dg.pdf"')
        ->withHeader('Cache-Control', 'private, no-store');
});
$router->get('/admin/profil/photo', static function () use ($requireAdmin): Response {
    if ($denied = $requireAdmin()) return $denied;
    $query = Database::connection()->prepare('SELECT avatar FROM admin_users WHERE id=?');
    $query->execute([$_SESSION['admin_id']]);
    $photo = $query->fetchColumn();
    if (!$photo) return Response::notFound();
    return Response::html($photo)->withHeader('Content-Type', 'image/jpeg')
        ->withHeader('X-Content-Type-Options', 'nosniff')->withHeader('Cache-Control', 'private, no-store');
});
$router->post('/admin/profil', static function (Request $request) use ($requireAdmin): Response {
    if ($denied = $requireAdmin()) return $denied;
    $token = $request->input('csrf_token');
    if (!is_string($token) || !Csrf::verify($token)) return Response::html('La session a expiré.', 419);

    $action = $request->input('action', 'profile');
    $db = Database::connection();
    $identity = [$_SESSION['admin_id'], $_SESSION['admin_version']];
    if ($action === 'photo' || $action === 'remove_photo') {
        $photo = $action === 'photo' ? \App\Services\AvatarImage::fromUpload($_FILES['avatar'] ?? []) : null;
        if ($action === 'photo' && $photo === null) {
            \App\Core\Flash::error('Choisissez une image JPG, PNG ou WebP de 2 Mo et 10 mégapixels maximum.');
        } else {
            $db->prepare('UPDATE admin_users SET avatar=? WHERE id=? AND session_version=? AND active=1')
                ->execute([$photo, ...$identity]);
            \App\Core\Flash::success($photo ? 'Photo mise à jour.' : 'Photo retirée.');
        }
        return Response::redirect('/admin/profil', 303);
    }

    $name = $action === 'password' ? $_SESSION['admin_name'] : trim((string) $request->input('name'));
    $email = $action === 'password' ? $_SESSION['admin_email'] : trim((string) $request->input('email'));
    $current = (string) $request->input('current_password');
    $new = (string) $request->input('new_password');
    $lookup = $db->prepare('SELECT password_hash FROM admin_users WHERE id=? AND session_version=? AND active=1');
    $lookup->execute($identity);
    $hash = $lookup->fetchColumn();
    try {
        if (!$hash || strlen($current) > 72 || !password_verify($current, $hash)) {
            throw new InvalidArgumentException('Le mot de passe actuel est incorrect.');
        }
        if ($name === '' || mb_strlen($name) > 100 || strlen($email) > 190 || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
            throw new InvalidArgumentException('Vérifiez votre nom et votre adresse e-mail.');
        }
        if ($action === 'password' && $new === '') {
            throw new InvalidArgumentException('Saisissez un nouveau mot de passe.');
        }
        if ($new !== (string) $request->input('confirmation')) {
            throw new InvalidArgumentException('Les nouveaux mots de passe ne correspondent pas.');
        }
        if ($new !== '') {
            if (mb_strlen($new) < 12 || strlen($new) > 72 || str_contains($new, "\0")) {
                throw new InvalidArgumentException('Utilisez au moins 12 caractères et 72 octets maximum.');
            }
            $hash = password_hash($new, PASSWORD_DEFAULT);
        }
        $save = $db->prepare('UPDATE admin_users SET name=?, email=?, password_hash=?, session_version=session_version+1
            WHERE id=? AND session_version=? AND active=1');
        $save->execute([$name, $email, $hash, ...$identity]);
        if (!$save->rowCount()) return Response::redirect('/admin/connexion', 303);
        $_SESSION['admin_version']++;
        $_SESSION['admin_name'] = $name;
        $_SESSION['admin_email'] = $email;
        session_regenerate_id(true);
        \App\Core\Flash::success('Votre profil a été mis à jour.');
    } catch (InvalidArgumentException $exception) {
        \App\Core\Flash::error($exception->getMessage());
    } catch (PDOException $exception) {
        if ($exception->getCode() !== '23000') throw $exception;
        \App\Core\Flash::error('Cette adresse e-mail est déjà utilisée.');
    }
    return Response::redirect('/admin/profil', 303);
});
$router->post('/admin/deconnexion', static function (Request $request) use ($requireAdmin): Response {
    if ($denied = $requireAdmin()) return $denied;
    $token = $request->input('csrf_token');
    if (!is_string($token) || !Csrf::verify($token)) return Response::html('La session a expiré.', 419);
    unset($_SESSION['admin_has_avatar'], $_SESSION['admin_id'], $_SESSION['admin_version'], $_SESSION['admin_role'], $_SESSION['admin_mfa'], $_SESSION['admin_name'], $_SESSION['admin_email'], $_SESSION['admin_order_return']);
    session_regenerate_id(true);
    return Response::redirect('/admin/connexion', 303);
});

