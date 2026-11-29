<?php
require __DIR__ . '/config.php';
require __DIR__ . '/includes/auth.php';
require_login();

$id = isset($_GET['id']) ? (int)$_GET['id'] : null;
$bericht = [
    'datum' => date('Y-m-d'),
    'thema' => '',
    'ausbilder' => '',
    'ort' => '',
    'dauer_minuten' => '',
    'teilnehmer' => '',
    'bemerkungen' => '',
];
$error = '';

if ($id) {
    $stmt = $pdo->prepare('SELECT * FROM uebungsberichte WHERE id = ?');
    $stmt->execute([$id]);
    $found = $stmt->fetch(PDO::FETCH_ASSOC);
    if (!$found) {
        die('Übungsbericht nicht gefunden.');
    }
    $bericht = $found;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $bericht['datum'] = trim($_POST['datum'] ?? '');
    $bericht['thema'] = trim($_POST['thema'] ?? '');
    $bericht['ausbilder'] = trim($_POST['ausbilder'] ?? '');
    $bericht['ort'] = trim($_POST['ort'] ?? '');
    $bericht['dauer_minuten'] = $_POST['dauer_minuten'] !== '' ? (int)$_POST['dauer_minuten'] : null;
    $bericht['teilnehmer'] = trim($_POST['teilnehmer'] ?? '');
    $bericht['bemerkungen'] = trim($_POST['bemerkungen'] ?? '');

    if ($bericht['datum'] === '' || $bericht['thema'] === '') {
        $error = 'Bitte mindestens Datum und Thema angeben.';
    } else {
        if ($id) {
            $stmt = $pdo->prepare("
                UPDATE uebungsberichte
                SET datum=?, thema=?, ausbilder=?, ort=?, dauer_minuten=?, teilnehmer=?, bemerkungen=?
                WHERE id=?
            ");
            $stmt->execute([
                $bericht['datum'], $bericht['thema'], $bericht['ausbilder'], $bericht['ort'],
                $bericht['dauer_minuten'], $bericht['teilnehmer'], $bericht['bemerkungen'], $id
            ]);
        } else {
            $u = current_user();
            $stmt = $pdo->prepare("
                INSERT INTO uebungsberichte (datum, thema, ausbilder, ort, dauer_minuten, teilnehmer, bemerkungen, erstellt_von)
                VALUES (?, ?, ?, ?, ?, ?, ?, ?)
            ");
            $stmt->execute([
                $bericht['datum'], $bericht['thema'], $bericht['ausbilder'], $bericht['ort'],
                $bericht['dauer_minuten'], $bericht['teilnehmer'], $bericht['bemerkungen'], $u['id']
            ]);
        }
        header('Location: index.php?gespeichert=1');
        exit;
    }
}

$pageTitle = $id ? 'Übungsbericht bearbeiten' : 'Neuer Übungsbericht';
require __DIR__ . '/includes/header.php';
?>

<div class="card">
    <h1 style="font-size:18px;"><?= $id ? 'Übungsbericht bearbeiten' : 'Neuer Übungsbericht' ?></h1>

    <?php if ($error): ?>
        <div class="alert alert-error"><?= e($error) ?></div>
    <?php endif; ?>

    <form method="post" style="display:flex; flex-direction:column; gap:16px; max-width:560px;">
        <label>
            Datum *
            <input type="date" name="datum" value="<?= e($bericht['datum']) ?>" required>
        </label>
        <label>
            Thema *
            <input type="text" name="thema" value="<?= e($bericht['thema']) ?>" required placeholder="z. B. Löschangriff, Erste Hilfe, Funkübung">
        </label>
        <label>
            Ausbilder
            <input type="text" name="ausbilder" value="<?= e($bericht['ausbilder'] ?? '') ?>">
        </label>
        <label>
            Ort
            <input type="text" name="ort" value="<?= e($bericht['ort'] ?? '') ?>">
        </label>
        <label>
            Dauer (Minuten)
            <input type="number" name="dauer_minuten" min="0" value="<?= e((string)($bericht['dauer_minuten'] ?? '')) ?>">
        </label>
        <label>
            Teilnehmer
            <textarea name="teilnehmer" placeholder="Namen, ggf. durch Komma getrennt"><?= e($bericht['teilnehmer'] ?? '') ?></textarea>
        </label>
        <label>
            Bemerkungen
            <textarea name="bemerkungen"><?= e($bericht['bemerkungen'] ?? '') ?></textarea>
        </label>

        <div style="display:flex; gap:10px;">
            <button type="submit">Speichern</button>
            <a class="btn btn-secondary" href="index.php">Abbrechen</a>
        </div>
    </form>
</div>

<?php require __DIR__ . '/includes/footer.php'; ?>
