<?php
// config.php — Datenbankverbindung und Erstinitialisierung

$dbFile = __DIR__ . '/data/fdisk.sqlite';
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
