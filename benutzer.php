<?php
require __DIR__ . '/config.php';
require __DIR__ . '/includes/auth.php';
require_admin();

$users = $pdo->query('SELECT * FROM users ORDER BY username')->fetchAll(PDO::FETCH_ASSOC);

$pageTitle = 'Benutzerverwaltung';
require __DIR__ . '/includes/header.php';
?>

<div class="card">
    <div class="toolbar">
        <h1 style="margin:0; font-size:18px;">Benutzerverwaltung</h1>
        <a class="btn" href="benutzer_formular.php">+ Neuer Benutzer</a>
    </div>

    <?php if (isset($_GET['gespeichert'])): ?>
        <div class="alert alert-success">Benutzer wurde gespeichert.</div>
    <?php elseif (isset($_GET['geloescht'])): ?>
        <div class="alert alert-success">Benutzer wurde gelöscht.</div>
    <?php endif; ?>

    <table>
        <thead>
            <tr>
                <th>Benutzername</th>
                <th>Name</th>
                <th>Rolle</th>
                <th>Angelegt am</th>
                <th></th>
            </tr>
        </thead>
        <tbody>
        <?php foreach ($users as $u): ?>
            <tr>
                <td><?= e($u['username']) ?></td>
                <td><?= e($u['name']) ?></td>
                <td><span class="role-tag <?= $u['role'] === 'admin' ? 'admin' : '' ?>"><?= e($u['role']) ?></span></td>
                <td><?= e($u['created_at']) ?></td>
                <td class="row-actions">
                    <a href="benutzer_formular.php?id=<?= (int)$u['id'] ?>">Bearbeiten</a>
                    <?php if ($u['id'] != current_user()['id']): ?>
                        <span class="sep">·</span>
                        <a href="benutzer_loeschen.php?id=<?= (int)$u['id'] ?>" onclick="return confirm('Diesen Benutzer wirklich löschen?')">Löschen</a>
                    <?php endif; ?>
                </td>
            </tr>
        <?php endforeach; ?>
        </tbody>
    </table>
</div>

<?php require __DIR__ . '/includes/footer.php'; ?>
