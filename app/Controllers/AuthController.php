<?php
declare(strict_types=1);
namespace AVClass\Controllers;
use AVClass\Core\Auth; use AVClass\Core\Csrf; use AVClass\Core\Database; use AVClass\Core\View;
final class AuthController {
    public function __construct(private Database $db, private View $view) {}
    public function loginForm(): void { if (Auth::check()) { header('Location: /dashboard'); return; } $this->view->render('auth/login.html.twig', ['error'=>$_SESSION['flash_error'] ?? null]); unset($_SESSION['flash_error']); }
    public function login(): void {
        if (!Csrf::verify($_POST['_token'] ?? null)) { http_response_code(419); exit('Invalid CSRF token'); }
        $email = trim((string)($_POST['email'] ?? '')); $password = (string)($_POST['password'] ?? '');
        $q = $this->db->pdo()->prepare('SELECT id,name,email,password_hash,role FROM users WHERE email=? AND status="active" LIMIT 1'); $q->execute([$email]); $user=$q->fetch();
        if (!$user || !password_verify($password, $user['password_hash'])) { $_SESSION['flash_error']='Email or password is incorrect.'; header('Location: /login'); return; }
        Auth::login($user); header('Location: /dashboard');
    }
    public function logout(): void { if (!Csrf::verify($_POST['_token'] ?? null)) { http_response_code(419); exit('Invalid CSRF token'); } Auth::logout(); header('Location: /login'); }
}
