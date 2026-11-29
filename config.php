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

$homeDir = getenv('HOME');
if ($homeDir && is_dir($homeDir)) {
    $dataDir = rtrim($homeDir, '/\\') . '/data';
} else {
    $dataDir = __DIR__ . '/data';
}

if (!is_dir($dataDir)) {
    @mkdir($dataDir, 0775, true);
}

$dbFile = $dataDir . '/fdisk.sqlite';
$isNew = !file_exists($dbFile);

if (!is_dir($dataDir) || !is_writable($dataDir)) {
    die(
        'Der Datenordner ist nicht beschreibbar: ' . htmlspecialchars($dataDir) . '. ' .
        'Unter Azure App Service: sicherstellen, dass die App in den persistenten /home-Bereich schreiben darf ' .
        '(Standard, außer bei bestimmten Container-/Netzwerk-Einschränkungen).'
    );
}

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
