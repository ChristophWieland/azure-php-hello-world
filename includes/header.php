<?php
// includes/header.php — erwartet, dass auth.php bereits geladen ist
$u = current_user();
$initials = $u ? mb_strtoupper(mb_substr($u['name'], 0, 1)) : '';
?>
<!doctype html>
<html lang="de">
<head>
<meta charset="utf-8">
<title><?= isset($pageTitle) ? e($pageTitle) . ' – ' : '' ?>Feuerwehrverwaltung</title>
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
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
            <div class="who">
                <div class="avatar"><?= e($initials) ?></div>
                <span style="font-size:13.5px; opacity:.95;"><?= e($u['name']) ?></span>
                <a href="logout.php" style="margin-left:6px; opacity:.85;">Abmelden</a>
            </div>
        <?php endif; ?>
    </nav>
</div>

<div class="container">
