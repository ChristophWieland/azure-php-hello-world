<?php
require __DIR__ . '/config.php';
require __DIR__ . '/includes/auth.php';
require_admin();

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

if ($id && $id != current_user()['id']) {
    $stmt = $pdo->prepare('DELETE FROM users WHERE id = ?');
    $stmt->execute([$id]);
}

header('Location: benutzer.php?geloescht=1');
exit;
