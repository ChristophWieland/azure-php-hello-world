# Feuerwehrverwaltung – PHP-Anwendung

Einfache PHP-Anwendung (ohne Framework) mit:

- **Login/Logout** mit Sessions
- **Benutzerverwaltung** (nur für Admins): Benutzer anlegen, bearbeiten, löschen, Rollen `admin` / `benutzer`
- **Übungsberichte**: anlegen, bearbeiten, löschen, Liste ansehen (Datum, Thema, Ausbilder, Ort, Dauer, Teilnehmer, Bemerkungen)
- **SQLite-Datenbank** (eine einzelne Datei unter `data/fdisk.sqlite`, wird beim ersten Aufruf automatisch angelegt)

## Voraussetzungen

- PHP 8.0 oder neuer, mit aktivierter `pdo_sqlite`-Erweiterung (in den meisten PHP-Installationen standardmäßig dabei)
- Kein separater Datenbankserver nötig

## Starten (lokal zum Testen)

Im Projektordner:

```bash
php -S localhost:8000
```

Dann im Browser `http://localhost:8000/login.php` öffnen.

## Starten auf einem echten Webserver (Apache/Nginx + PHP)

1. Gesamten Ordner auf den Server kopieren.
2. Sicherstellen, dass der Ordner `data/` für den Webserver-Benutzer **beschreibbar** ist (für die SQLite-Datenbankdatei), z. B.:
   ```bash
   chmod 775 data
   ```
3. Die Anwendung unter `login.php` aufrufen.

## Erster Login

Beim allerersten Aufruf wird automatisch ein Administrator angelegt:

- Benutzername: `admin`
- Passwort: `admin123`

**Bitte dieses Passwort gleich nach dem ersten Login ändern** (Benutzer → admin bearbeiten → neues Passwort vergeben).

## Dateistruktur

```
fdisk-app/
├── config.php                 Datenbankverbindung + Tabellen-Erstinitialisierung
├── login.php / logout.php     Anmeldung / Abmeldung
├── index.php                  Liste der Übungsberichte (Startseite nach Login)
├── bericht_formular.php       Übungsbericht anlegen/bearbeiten
├── bericht_loeschen.php       Übungsbericht löschen
├── benutzer.php               Benutzerliste (nur Admin)
├── benutzer_formular.php      Benutzer anlegen/bearbeiten (nur Admin)
├── benutzer_loeschen.php      Benutzer löschen (nur Admin)
├── includes/
│   ├── auth.php                Session-/Rechteprüfung
│   ├── header.php               Seitenkopf + Navigation
│   └── footer.php
├── assets/
│   └── style.css                Design im FDISK-Look (rot/weiß)
└── data/
    └── fdisk.sqlite              SQLite-Datenbank (wird automatisch erzeugt)
```

## Hinweise

- Passwörter werden mit `password_hash()` / `password_verify()` sicher gespeichert (nie im Klartext).
- Ein Admin kann sich nicht selbst löschen (Schutz vor versehentlichem Aussperren).
- Das Design orientiert sich bewusst an der optischen Vorlage (rot/weiß, Feuerwehr-Thematik), ist aber eine eigenständige Nachbildung ohne Bezug zu den echten FDISK-Zugangsdaten oder -Systemen.
