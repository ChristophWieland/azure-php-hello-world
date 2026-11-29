<?php
// includes/header.php — erwartet, dass auth.php bereits geladen ist
$u = current_user();
?>
<!doctype html>
<html lang="de">
<head>
<meta charset="utf-8">
<title><?= isset($pageTitle) ? e($pageTitle) . ' – ' : '' ?>Feuerwehrverwaltung</title>
<link rel="stylesheet" href="assets/style.css">
</head>
<body>

<div class="topbar">
    <div class="brand"><span class="icon">🚒</span> Feuerwehrverwaltung</div>
    <nav>
        <a href="index.php">Übungsberichte</a>
        <?php if (is_admin()): ?>
            <a href="benutzer.php">Benutzer</a>
        <?php endif; ?>
        <?php if ($u): ?>
            <span style="margin-left:18px; opacity:.9;"><?= e($u['name']) ?></span>
            <a href="logout.php" style="margin-left:10px;">Abmelden</a>
        <?php endif; ?>
    </nav>
</div>

<div class="container">
