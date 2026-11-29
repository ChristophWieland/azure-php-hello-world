<?php
// config.php — Datenbankverbindung und Erstinitialisierung
//
// Wichtig für Azure App Service: Der Code-Ordner (wwwroot) ist je nach
// Deployment-Methode (z. B. "Run From Package") schreibgeschützt und wird
// bei jedem Deployment neu überschrieben. Nutzdaten wie die SQLite-Datenbank
// gehören deshalb in den persistenten, immer beschreibbaren Home-Bereich
// (unter Linux: /home/data, unter Windows: %HOME%\data).
//
// Lokal (php -S, XAMPP, eigener Server) liegt HOME meist nicht gesetzt oder
// zeigt woanders hin — dann wird automatisch auf den Projektordner zurückgefallen.

// Mehrere mögliche Speicherorte durchprobieren, anstatt uns blind auf die
// Umgebungsvariable HOME zu verlassen — bei manchen Azure-Container-Setups
// zeigt HOME nicht auf den persistenten Mount, sondern z. B. auf /var/www.
// '/home' ist bei Azure App Service for Linux so gut wie immer der echte,
// persistente Speicherbereich, unabhängig davon, was HOME sagt.
$homeEnv = getenv('HOME');
$candidates = array_unique(array_filter([
    is_dir('/home') ? '/home/data' : null,
    ($homeEnv && is_dir($homeEnv)) ? rtrim($homeEnv, '/\\') . '/data' : null,
    __DIR__ . '/data',
]));

$dataDir = null;
$attempted = [];

foreach ($candidates as $candidate) {
    $attempted[] = $candidate;
    if (!is_dir($candidate)) {
        @mkdir($candidate, 0775, true);
    }
    if (is_dir($candidate) && is_writable($candidate)) {
        $dataDir = $candidate;
        break;
    }
}

if ($dataDir === null) {
    die(
        'Kein beschreibbarer Datenordner gefunden. Versucht wurde: ' .
        htmlspecialchars(implode(', ', $attempted)) . '. ' .
        'Unter Azure App Service: im Kudu-Konsolenbereich (https://&lt;appname&gt;.scm.azurewebsites.net) prüfen, ' .
        'ob /home beschreibbar ist, bzw. per App Setting WEBSITE_DATA_DIR einen alternativen, ' .
        'beschreibbaren Pfad vorgeben (dann config.php entsprechend anpassen).'
    );
}

$dbFile = $dataDir . '/fdisk.sqlite';
$isNew = !file_exists($dbFile);

try {
    $pdo = new PDO('sqlite:' . $dbFile);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $pdo->exec('PRAGMA foreign_keys = ON');
} catch (PDOException $e) {
    die('Datenbankfehler: ' . htmlspecialchars($e->getMessage()));
}

if ($isNew) {
    $pdo->exec("
        CREATE TABLE users (
            id INTEGER PRIMARY KEY AUTOINCREMENT,
            username TEXT UNIQUE NOT NULL,
            password_hash TEXT NOT NULL,
            name TEXT NOT NULL,
            role TEXT NOT NULL DEFAULT 'benutzer', -- 'admin' oder 'benutzer'
            created_at TEXT DEFAULT CURRENT_TIMESTAMP
        )
    ");

    $pdo->exec("
        CREATE TABLE uebungsberichte (
            id INTEGER PRIMARY KEY AUTOINCREMENT,
            datum TEXT NOT NULL,
            thema TEXT NOT NULL,
            ausbilder TEXT,
            ort TEXT,
            dauer_minuten INTEGER,
            teilnehmer TEXT,
            bemerkungen TEXT,
            erstellt_von INTEGER,
            created_at TEXT DEFAULT CURRENT_TIMESTAMP,
            FOREIGN KEY (erstellt_von) REFERENCES users(id) ON DELETE SET NULL
        )
    ");

    // Standard-Admin anlegen (Passwort sollte nach dem ersten Login geändert werden)
    $defaultHash = password_hash('admin123', PASSWORD_DEFAULT);
    $stmt = $pdo->prepare("INSERT INTO users (username, password_hash, name, role) VALUES (?, ?, ?, 'admin')");
    $stmt->execute(['admin', $defaultHash, 'Administrator']);
}
