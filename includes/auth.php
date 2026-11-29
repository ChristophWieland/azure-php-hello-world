<?php
// includes/auth.php — Login-Status und Rechteprüfung

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

function current_user(): ?array {
    return $_SESSION['user'] ?? null;
}

function is_logged_in(): bool {
    return current_user() !== null;
}

function is_admin(): bool {
    $u = current_user();
    return $u && $u['role'] === 'admin';
}

function require_login(): void {
    if (!is_logged_in()) {
        header('Location: login.php');
        exit;
    }
}

function require_admin(): void {
    require_login();
    if (!is_admin()) {
        http_response_code(403);
        die('Kein Zugriff: Diese Seite ist nur für Administratoren.');
    }
}

function login(array $user): void {
    // Passwort-Hash nicht in der Session behalten
    unset($user['password_hash']);
    $_SESSION['user'] = $user;
}

function logout(): void {
    $_SESSION = [];
    session_destroy();
}

function e(string $text): string {
    return htmlspecialchars($text, ENT_QUOTES, 'UTF-8');
}
