<?php
require __DIR__ . '/config.php';
require __DIR__ . '/includes/auth.php';
require_login();

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
if ($id) {
    $stmt = $pdo->prepare('DELETE FROM uebungsberichte WHERE id = ?');
    $stmt->execute([$id]);
}

header('Location: index.php?geloescht=1');
exit;
