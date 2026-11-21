<?php
/**
 * includes/auth.php
 * Helpers de sesión. Se incluye al inicio de cada página.
 */
require_once __DIR__ . '/../config/constantes.php';

if (session_status() === PHP_SESSION_NONE) {
    session_name(SESSION_NAME);
    session_set_cookie_params([
        'lifetime' => SESSION_LIFETIME,
        'path'     => '/',
        'httponly' => true,
        'samesite' => 'Lax',
    ]);
    session_start();
}

function estaLogueado(): bool
{
    return isset($_SESSION['id_usuario']);
}

function usuarioActual(): array
{
    return [
        'id_usuario' => $_SESSION['id_usuario'] ?? null,
        'rol'        => $_SESSION['rol'] ?? null,
        'nombre'     => $_SESSION['nombre'] ?? null,
    ];
}

function requireLogin(): void
{
    if (!estaLogueado()) {
        header('Location: ' . BASE_URL . '/login.php?redirect=' . urlencode($_SERVER['REQUEST_URI'] ?? ''));
        exit;
    }
}

function requireRol(string ...$roles): void
{
    requireLogin();
    if (!in_array($_SESSION['rol'] ?? '', $roles, true)) {
        http_response_code(403);
        include __DIR__ . '/../public/403.php';
        exit;
    }
}

/** Redirige si ya hay sesión (para login/registro). */
function redirigirSiLogueado(): void
{
    if (!estaLogueado()) return;
    $rol = $_SESSION['rol'] ?? 'cliente';
    $destino = match ($rol) {
        'admin'   => BASE_URL . '/admin/index.php',
        'barbero' => BASE_URL . '/barbero/agenda.php',
        default   => BASE_URL . '/mis_citas.php',
    };
    header('Location: ' . $destino);
    exit;
}

/** Flash messages simples (para mostrar éxito/error tras redirect). */
function flash(string $tipo, string $msg): void
{
    $_SESSION['flash'][] = ['tipo' => $tipo, 'msg' => $msg];
}

function getFlashes(): array
{
    $f = $_SESSION['flash'] ?? [];
    unset($_SESSION['flash']);
    return $f;
}