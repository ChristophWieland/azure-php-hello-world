<?php
require __DIR__ . '/config.php';
require __DIR__ . '/includes/auth.php';
require_login();

$berichte = $pdo->query("
    SELECT b.*, u.name AS ersteller_name
    FROM uebungsberichte b
    LEFT JOIN users u ON u.id = b.erstellt_von
    ORDER BY b.datum DESC, b.id DESC
")->fetchAll(PDO::FETCH_ASSOC);

$pageTitle = 'Übungsberichte';
require __DIR__ . '/includes/header.php';
?>

<div class="card">
    <div class="toolbar">
        <h1 style="margin:0; font-size:18px;">Übungsberichte</h1>
        <a class="btn" href="bericht_formular.php">+ Neuer Übungsbericht</a>
    </div>

    <?php if (isset($_GET['gespeichert'])): ?>
        <div class="alert alert-success">Übungsbericht wurde gespeichert.</div>
    <?php elseif (isset($_GET['geloescht'])): ?>
        <div class="alert alert-success">Übungsbericht wurde gelöscht.</div>
    <?php endif; ?>

    <?php if (!$berichte): ?>
        <p style="color:#888; font-size:13px;">Es wurden noch keine Übungsberichte angelegt.</p>
    <?php else: ?>
    <table>
        <thead>
            <tr>
                <th>Datum</th>
                <th>Thema</th>
                <th>Ausbilder</th>
                <th>Ort</th>
                <th>Dauer</th>
                <th>Erfasst von</th>
                <th></th>
            </tr>
        </thead>
        <tbody>
        <?php foreach ($berichte as $b): ?>
            <tr>
                <td><?= e($b['datum']) ?></td>
                <td><?= e($b['thema']) ?></td>
                <td><?= e($b['ausbilder'] ?? '') ?></td>
                <td><?= e($b['ort'] ?? '') ?></td>
                <td><?= $b['dauer_minuten'] ? e($b['dauer_minuten']) . ' min' : '' ?></td>
                <td><?= e($b['ersteller_name'] ?? '–') ?></td>
                <td class="row-actions">
                    <a href="bericht_formular.php?id=<?= (int)$b['id'] ?>">Bearbeiten</a>
                    <span class="sep">·</span>
                    <a href="bericht_loeschen.php?id=<?= (int)$b['id'] ?>" onclick="return confirm('Diesen Übungsbericht wirklich löschen?')">Löschen</a>
                </td>
            </tr>
        <?php endforeach; ?>
        </tbody>
    </table>
    <?php endif; ?>
</div>

<?php require __DIR__ . '/includes/footer.php'; ?>
