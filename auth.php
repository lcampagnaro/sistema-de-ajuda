<?php
/**
 * Autenticação standalone da demo Nexo Help.
 */

if (session_status() !== PHP_SESSION_ACTIVE) {
    session_set_cookie_params([
        'lifetime' => 0,
        'path'     => '/',
        'httponly' => true,
        'samesite' => 'Lax',
    ]);
    session_start();
}

require_once __DIR__ . '/config.php';

function nexoPerfilAtual(): ?string
{
    if (empty($_SESSION['nexo_login']) || $_SESSION['nexo_login'] !== true) {
        return null;
    }

    $perfil = (string) ($_SESSION['nexo_perfil'] ?? '');
    return in_array($perfil, ['admin', 'operador'], true) ? $perfil : null;
}

function nexoPaginaDoPerfil(string $perfil): string
{
    return $perfil === 'admin' ? 'admin.php' : 'usuario.php';
}

function nexoHandleLogout(): void
{
    if (($_GET['logout'] ?? '') !== '1') {
        return;
    }

    $_SESSION = [];
    if (ini_get('session.use_cookies')) {
        $p = session_get_cookie_params();
        setcookie(session_name(), '', time() - 42000, $p['path'], $p['domain'] ?? '', (bool) $p['secure'], (bool) $p['httponly']);
    }
    session_destroy();
    header('Location: index.php');
    exit;
}

function nexoSanitizeDestino(string $destino): string
{
    $base = basename($destino);
    return in_array($base, nexoDestinosPermitidos(), true) ? $base : 'index.php';
}

function nexoTryLogin(): ?string
{
    if (($_SERVER['REQUEST_METHOD'] ?? '') !== 'POST') {
        return null;
    }

    $user = strtolower(trim((string) ($_POST['usuario'] ?? '')));
    $pass = (string) ($_POST['senha'] ?? '');
    $users = nexoDemoUsers();

    if ($user === '' || $pass === '' || !isset($users[$user]) || !password_verify($pass, $users[$user]['pass'])) {
        return 'Usuário ou senha inválidos. Use admin/demo ou operador/demo.';
    }

    session_regenerate_id(true);
    $_SESSION['nexo_login'] = true;
    $_SESSION['nexo_user'] = $user;
    $_SESSION['nexo_nome'] = $users[$user]['nome'];
    $_SESSION['nexo_email'] = $users[$user]['email'];
    $_SESSION['nexo_perfil'] = $users[$user]['perfil'];

    $destino = nexoSanitizeDestino((string) ($_POST['destino'] ?? 'index.php'));
    header('Location: ' . $destino);
    exit;
}

function nexoShowLoginForm(string $destino = 'index.php'): void
{
    $erro = nexoTryLogin();
    $nexoDestino = nexoSanitizeDestino($destino);
    $programas = require __DIR__ . '/programas.php';
    require __DIR__ . '/login-form.php';
    exit;
}

function nexoRequireAuth(string $perfil): void
{
    nexoHandleLogout();

    $atual = nexoPerfilAtual();
    if ($atual === $perfil) {
        return;
    }

    if ($atual !== null) {
        header('Location: index.php');
        exit;
    }

    $script = basename($_SERVER['SCRIPT_NAME'] ?? 'index.php');
    nexoShowLoginForm($script);
}
