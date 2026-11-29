<?php
require __DIR__ . '/config.php';
require __DIR__ . '/includes/auth.php';
require_admin();

$id = isset($_GET['id']) ? (int)$_GET['id'] : null;
$benutzer = ['username' => '', 'name' => '', 'role' => 'benutzer'];
$error = '';

if ($id) {
    $stmt = $pdo->prepare('SELECT * FROM users WHERE id = ?');
    $stmt->execute([$id]);
    $found = $stmt->fetch(PDO::FETCH_ASSOC);
    if (!$found) {
        die('Benutzer nicht gefunden.');
    }
    $benutzer = $found;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $benutzer['username'] = trim($_POST['username'] ?? '');
    $benutzer['name'] = trim($_POST['name'] ?? '');
    $benutzer['role'] = ($_POST['role'] ?? 'benutzer') === 'admin' ? 'admin' : 'benutzer';
    $password = $_POST['password'] ?? '';

    if ($benutzer['username'] === '' || $benutzer['name'] === '') {
        $error = 'Bitte Benutzername und Name angeben.';
    } elseif (!$id && $password === '') {
        $error = 'Bitte ein Passwort für den neuen Benutzer vergeben.';
    } else {
        // Prüfen ob Benutzername bereits vergeben ist (an anderen Benutzer)
        $stmt = $pdo->prepare('SELECT id FROM users WHERE username = ? AND id != ?');
        $stmt->execute([$benutzer['username'], $id ?? 0]);
        if ($stmt->fetch()) {
            $error = 'Dieser Benutzername ist bereits vergeben.';
        } else {
            if ($id) {
                if ($password !== '') {
                    $hash = password_hash($password, PASSWORD_DEFAULT);
                    $stmt = $pdo->prepare('UPDATE users SET username=?, name=?, role=?, password_hash=? WHERE id=?');
                    $stmt->execute([$benutzer['username'], $benutzer['name'], $benutzer['role'], $hash, $id]);
                } else {
                    $stmt = $pdo->prepare('UPDATE users SET username=?, name=?, role=? WHERE id=?');
                    $stmt->execute([$benutzer['username'], $benutzer['name'], $benutzer['role'], $id]);
                }
            } else {
                $hash = password_hash($password, PASSWORD_DEFAULT);
                $stmt = $pdo->prepare('INSERT INTO users (username, name, role, password_hash) VALUES (?, ?, ?, ?)');
                $stmt->execute([$benutzer['username'], $benutzer['name'], $benutzer['role'], $hash]);
            }
            header('Location: benutzer.php?gespeichert=1');
            exit;
        }
    }
}

$pageTitle = $id ? 'Benutzer bearbeiten' : 'Neuer Benutzer';
require __DIR__ . '/includes/header.php';
?>

<div class="card">
    <h1 style="font-size:18px;"><?= $id ? 'Benutzer bearbeiten' : 'Neuer Benutzer' ?></h1>

    <?php if ($error): ?>
        <div class="alert alert-error"><?= e($error) ?></div>
    <?php endif; ?>

    <form method="post" style="display:flex; flex-direction:column; gap:16px; max-width:420px;">
        <label>
            Benutzername *
            <input type="text" name="username" value="<?= e($benutzer['username']) ?>" required>
        </label>
        <label>
            Name *
            <input type="text" name="name" value="<?= e($benutzer['name']) ?>" required>
        </label>
        <label>
            Rolle
            <select name="role">
                <option value="benutzer" <?= $benutzer['role'] === 'benutzer' ? 'selected' : '' ?>>Benutzer</option>
                <option value="admin" <?= $benutzer['role'] === 'admin' ? 'selected' : '' ?>>Admin</option>
            </select>
        </label>
        <label>
            Passwort <?= $id ? '(leer lassen, um es nicht zu ändern)' : '*' ?>
            <input type="password" name="password" <?= $id ? '' : 'required' ?>>
        </label>

        <div style="display:flex; gap:10px;">
            <button type="submit">Speichern</button>
            <a class="btn btn-secondary" href="benutzer.php">Abbrechen</a>
        </div>
    </form>
</div>

<?php require __DIR__ . '/includes/footer.php'; ?>
