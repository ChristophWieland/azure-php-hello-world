<?php
require __DIR__ . '/config.php';
require __DIR__ . '/includes/auth.php';

if (is_logged_in()) {
    header('Location: index.php');
    exit;
}

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';

    $stmt = $pdo->prepare('SELECT * FROM users WHERE username = ?');
    $stmt->execute([$username]);
    $user = $stmt->fetch(PDO::FETCH_ASSOC);

    if ($user && password_verify($password, $user['password_hash'])) {
        login($user);
        header('Location: index.php');
        exit;
    } else {
        $error = 'Benutzername oder Passwort ist falsch.';
    }
}
?>
<!doctype html>
<html lang="de">
<head>
<meta charset="utf-8">
<title>Anmeldung – Feuerwehrverwaltung</title>
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
<link rel="stylesheet" href="assets/style.css">
</head>
<body>

<div class="login-wrap">
    <div class="login-box">
        <div class="login-side">
            <div class="badge">🛡️</div>
            <div class="title">NÖ Landesfeuerwehrverband</div>
            <div class="desc">
                Elektronisches Verwaltungssystem für Mitglieder, Übungsberichte und Benutzerverwaltung.
            </div>
        </div>
        <form class="login-form" method="post">
            <div>
                <div class="heading">Anmeldung</div>
                <div class="sub">Bitte melden Sie sich mit Ihren Zugangsdaten an.</div>
            </div>

            <?php if ($error): ?>
                <div class="alert alert-error">⚠️ <?= e($error) ?></div>
            <?php endif; ?>

            <label>
                Benutzername
                <input type="text" name="username" required autofocus>
            </label>
            <label>
                Passwort
                <input type="password" name="password" required>
            </label>
            <button type="submit">Anmelden →</button>

            <div style="border-top:1px solid var(--border); margin-top:4px; padding-top:12px; font-size:11.5px; color:var(--muted);">
                Standard-Zugang beim ersten Start: <b>admin</b> / <b>admin123</b> (bitte danach Passwort ändern).
            </div>
        </form>
    </div>
</div>

</body>
</html>
