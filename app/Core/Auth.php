<?php
declare(strict_types=1);
namespace AVClass\Core;
final class Auth {
    public static function user(): ?array { return $_SESSION['user'] ?? null; }
    public static function check(): bool { return self::user() !== null; }
    public static function requireLogin(): void { if (!self::check()) { header('Location: /login'); exit; } }
    public static function requireRole(array $roles): void { self::requireLogin(); if (!in_array(self::user()['role'] ?? '', $roles, true)) { http_response_code(403); exit('Forbidden'); } }
    public static function login(array $user): void { session_regenerate_id(true); unset($user['password_hash']); $_SESSION['user'] = $user; }
    public static function logout(): void { $_SESSION = []; if (ini_get('session.use_cookies')) { $p=session_get_cookie_params(); setcookie(session_name(), '', time()-42000, $p['path'], $p['domain'], $p['secure'], $p['httponly']); } session_destroy(); }
}
