# Lokale Avatare

[English](Local-avatars) · [Startseite](Home-de)

## Lokale Bilder einrichten

1. Schalte **Lokale Avatare** in Site Essentials ein. Ein unterstützter aktiver Avataranbieter kann die SE-Ausgabe pausieren, ohne gespeicherte Zuordnungen zu entfernen.
2. Weise Profilbilder aus der lokalen Mediathek zu. Administratoren können separat ein Standardbild, Initialen oder ein geometrisches Muster wählen; persönliche Bilder haben Vorrang.
3. Aktiviere bei Bedarf die eigene SE-Avatarspalte. Die Konto-Toolbar im Admin und diese Spalte können lokale Bilder zeigen, während WordPress-Frontend-Avatare ausgeschaltet bleiben.

## Vorhandene Bilder bewusst übernehmen

- **One User Avatar:** Gespeicherte Zuordnungen und Standardbild prüfen, Datensätze auswählen und bestehende SE-Zuordnungen nur ausdrücklich ersetzen.
- **Gravatar-Benutzer:** Profilimport oder zentrale Admin-Übernahme wählen. Bei zentraler Übernahme entfällt der Profilimport. Voraussetzung sind aktive lokale Avatare und die ausdrückliche Bestätigung externer Abrufe.
- **Kommentarautoren ohne Konto:** Den getrennten Gästeimport für geeignete freigegebene Kommentare einschalten. Gästebilder liegen im Upload-Verzeichnis der aktuellen Website; es wird kein Benutzerkonto angelegt.

Die Gravatar-Übernahme übermittelt eine aus der E-Mail-Adresse abgeleitete Kennung und die Server-IP an Gravatar. Sie ist eine optionale einmalige Übertragung, keine Synchronisierung oder laufende Ersatzabfrage. Vorhandene lokale Zuordnungen bleiben erhalten. Benutzerbilder sind normale Medien; Gästebilder und websitebezogene Zuordnungen gehören ebenfalls ins Backup. Abschalten des Imports löscht keine Bilder.

[Importrechte, Datenschutz und Bereinigung](FAQ-de#kann-ich-vorhandene-gravatar-bilder-übernehmen) · [Lokale Ersatzbilder](FAQ-de#kann-se-ersatzavatare-lokal-erzeugen) · [Admin- und Frontend-Sichtbarkeit](FAQ-de#kann-ich-lokale-avatare-im-admin-anzeigen-und-im-frontend-ausgeschaltet-lassen)
