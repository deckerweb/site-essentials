---
layout: default
---

# Änderungsverlauf

[English](CHANGELOG.md)

### 1.3.0 · 2026-12-04

- **Neu:** Zufällige Inhaltsweiterleitungen sind unter WordPress 7.2 standardmäßig deaktiviert. Gespeicherte Auswahlen bleiben erhalten; zum Zulassen der Core-Funktion die SE-Sperre ausschalten.
- **Neu:** Optionales Inhaltsübersichts-Widget mit auswählbaren, sortierbaren Inhaltstypen, Anzahl veröffentlichter Inhalte und direkten Listenlinks.
- **Neu:** Optionale technische Inhaltstyp-Kennungen und Anzahlen unter Werkzeuge → Export unterscheiden gleiche Bezeichnungen, ohne den Export zu verändern.
- **Neu:** Parent-/Child-Theme-Kennzeichnungen zeigen das aktive Child-Theme und sein benötigtes Parent-Theme. Standardmäßig aktiviert; gespeicherte Auswahlen bleiben erhalten.
- **Neu:** Optionale Kommentar-Gespräche verbinden Fragen, Antworten und Moderation; die native WordPress-Liste bleibt verfügbar.
- **Neu:** Optional das Website-Icon als Logo auf der regulären WordPress-Anmeldeseite verwenden.
- **Neu:** Optionale veröffentlichte Datenschutz- und Impressumsseiten bleiben im Wartungsmodus als formatierter statischer Text erreichbar.
- **Neu:** Fünf unabhängige Netzwerkvorgaben für den Login verwenden Icon, Name und Logo-Ziel der jeweiligen Website; lokale Einstellungen bleiben gespeichert.
- **Neu:** Netzwerkvorgabe zum Abschalten zufälliger Weiterleitungen auf allen Websites oder zur Entscheidung je Website.
- **Neu:** Netzwerkvorgabe zum Ausblenden der Core-Updatehinweise bei fehlender Updateberechtigung. Hinweise für berechtigte Benutzer bleiben erhalten.
- **Neu:** Optionale Benutzer-IDs mit Kopierfunktion und numerischer Sortierung im Netzwerkbenutzerverzeichnis, unabhängig von lokalen Benutzerlisten-Einstellungen.
- **Verbessert:** Website-Zustands-Widget mit gruppierten Informationen, übersichtlichen Updatezahlen und dauerhaft sichtbarem Konfigurationssymbol.
- **Verbessert:** Zuverlässigere Zuordnung von Plugin-Bereichen im Website-Zustandsbericht; uneindeutige Quellen bleiben ungekennzeichnet.
- **Verbessert:** Netzwerkauswahlen beschreiben ihre konkrete Wirkung statt pauschaler Ein-/Aus-Zustände.
- **Verbessert:** Zusammengehörige Einstellungen sind nach Zweck gruppiert; ausgeblendete abhängige Optionen behalten ihre gespeicherten Werte.
- **Verbessert:** PDF-Vorschau-Einstellungen sind bei den Mediathek-Werkzeugen eingeordnet.
- **Verbessert:** Dokumentations- und Changelog-Links stehen im linken Bereich des Admin-Footers.
- **Behoben:** Importieren bleibt sichtbar, solange der offizielle WordPress Importer aktiv ist; die gespeicherte Ausblendauswahl bleibt erhalten.
- **Behoben:** Der Wartungshinweis verwendet im hellen und dunklen Design einen durchgängigen Seitenhintergrund.
- **Behoben:** Toolbar-Begrüßungen unterstützen das WordPress-7.2-Benutzermenü, ohne native SVG-Symbole zu ersetzen.
- **Behoben:** Die SE-Übersetzungsvorschau lässt der nativen detaillierten Übersetzungsupdate-Liste den Vorrang, wenn diese verfügbar ist.
- **Behoben:** Video-Upload-Prüfungen lösen unter PHP 8.5 keine Veraltet-Warnungen mehr aus.
- **Behoben:** Speichern und Validierungsfehler behalten den aktuellen Einstellungsbereich bei; bei Validierungsfehlern bleiben ungespeicherte Eingaben erhalten.
- **Behoben:** Einstellungsfelder bleiben beim Speichern stabil und erhalten nach einem Fehler ihre bisherige Bedienbarkeit zurück.
- **Behoben:** Die Systeminformationen enthalten den gemeinsamen Dokumentations- und Changelog-Footer.
- **Behoben:** Reset-Bestätigungen beschreiben die Site-Essentials-Standardwerte korrekt.
- **Behoben:** Administrator-Wartungsvorschauen behalten beim Wechsel zwischen Datenschutz, Impressum und Rücklink die reduzierte Rechtsseitenansicht bei.

### 1.2.0 · 2026-11-10

- **Neu:** Optionale Herkunftskennzeichnung im Website-Zustand, gezieltes Deaktivieren von Prüfungen und transparente Auslassungen im kopierten Diagnosebericht.
- **Neu:** Optionaler Website-Überblick im Dashboard mit gespeicherten Website-Zustandsergebnissen sowie Vorschau anstehender Übersetzungsupdates.
- **Neu:** Mitgelieferter Wartungshinweis, Zugriff für ausgewählte Rollen, zeitlich begrenzte widerrufbare Privatlinks und separate optionale Einschränkung anonymer REST-Anfragen.
- **Neu:** Drei rein lesende WordPress-Abilities erklären Einstellungen, vergleichen Konfigurationen und zeigen Preset-Änderungen, ohne sie anzuwenden.
- **Behoben:** Umbenannte Beiträge berücksichtigen jetzt alle Beitragsbild-Aktionen und behalten die aktuelle Admin-Sprache als Grundlage.
- **Behoben:** Das lokale Zurücksetzen meldet jetzt eine unvollständige Entfernung von Wartungszugriffen, Website-Zustandsoptionen und anderen lokalen Daten.
- **Behoben:** Geschützte Konfigurationsänderungen werden bei Verlust der MySQL-Sitzungssperre abgebrochen; veraltete Zustandsannahmen werden nicht weiterverwendet.
- **Sonstiges:** Mit deckerweb Updater 2.4.0 und Library 1.3.0; WordPress- und PHP-Mindestversionen bleiben unverändert.

### 1.1.1 · 2026-10-29

- **Verbessert:** Gegliederte Übersicht zu Systeminformationen und Speicher mit Sprungnavigation, verständlichen Beschriftungen und Hinweis bei deaktivierter Upload-Diagnose.
- **Behoben:** Die Kommentarbearbeitung bricht nicht mehr ab, wenn WordPress dem Metabox-Hook für alternative Beitragsziele ein Kommentarobjekt übergibt.
- **Behoben:** Die vereinfachte Toolbar-Begrüßung berücksichtigt auch maskierte Anzeigenamen unter WordPress 7.1.4.

### 1.1.0 · 2026-10-28

- **Neu:** Optionale Video-Upload-Sperre, Anleitung zum nativen Medien-Papierkorb und gespeicherte tägliche Upload-Speicherdiagnose.
- **Neu:** Klassische Menüs duplizieren und Menüeinträge für angemeldete oder abgemeldete Besucher steuern.
- **Neu:** Kopierbare Inhalts- und Benutzer-IDs, gezielte Profilvereinfachung und letzte Anmeldung je Website.
- **Neu:** Optionale Anzeige der WordPress-Umgebung mit Vorrang für Brand Admin Schemes.
- **Neu:** Optionale Bildgrößenübersicht, neue Upload-Dateinamen in Kleinbuchstaben, sichtbare Titelsuche im Admin und gezielte Listenspalten.
- **Neu:** Optionales Dashboard-Informationswidget mit websitebezogener Zielgruppe und ausdrücklicher Textübertragung; eigenes lokales Standard-Avatarbild mit dokumentiertem Entwickler-Filter.
- **Verbessert:** Getrennte Feed-Verweise und Erfolgsmails für WordPress, Plugins und Themes bei erhaltenem Verhalten; verständlichere Gruppen und direkter Zugriff auf derzeit unwirksame Regeln.
- **Verbessert:** Gebündelte Medienoptionen und Anleitungen, Umgebungsanzeige rechts nur für Administratoren, verständlichere Avatar-Hilfe und einheitliche datensparsame Diagnosen.
- **Verbessert:** Schmale zweizeilige und sortierbare ID-Spalten; sortierbares Änderungsdatum im nativen WordPress-Format; klarere Avatar-Abhängigkeiten, Abstände bei Update-E-Mails und Änderungspunkt. Website-Zustand und Befehlspalette berücksichtigen die neuen Module.
- **Verbessert:** Eigene Dashboard-Rubrik, übersichtlichere Editor-Listen und Datumsbeispiele, Favicon-Erklärung und nach Wichtigkeit geordnete Angaben im Website-Zustand.

### 1.0.1 · 2026-10-22

- **Behoben:** Aktualisierte Plugins verwenden ihren mitgelieferten Updater auch dann, wenn ein anderes Plugin zuvor eine ältere Kopie geladen hat.

### 1.0.0 · 2026-10-21

- **Neu:** Optionaler Wartungsmodus je Website mit normaler WordPress-Seite, Administrator-Vorschau, HTTP 503 und Cache-Hinweisen.
- **Neu:** Optionale Spalten für lokale Avatare und Benutzer-IDs, Datums-/Zeitbeispiele und ein breiterer CSS-Editor im Customizer.
- **Neu:** Geprüfte einmalige Übernahme unterstützter Falcon- und Unbloater-Einstellungen mit Konfliktauswahl und Wiederherstellung.
- **Neu:** Website-Adressen rein lesend, öffentliche robots.txt-, Sitemap- und Feed-Links sowie eine manuell gestartete Prüfung der Startseitenantwort.
- **Neu:** Vier Navigationsbefehle und erweiterte Angaben im Website-Zustand zu Wartung und wirksamen Einstellungen.
- **Verbessert:** Klarere Navigationsgruppen und Optionstexte, Änderungspunkt im Speichern-Button und getrennte Menüoptionen für Blockvorlagen und Schriften.
- **Verbessert:** Enthält deckerweb Library 1.1.0 mit aktuellem lokalem Katalog, persönlicher Sortierung und robusten Dialogen.
- **Behoben:** Debugmeldungen beim Start und vorzeitige Einstellungsabfragen beim Anlegen neuer Multisite-Websites vermeiden.
- **Behoben:** Der Avatar-Vorrang berücksichtigt auch kompatible lokal geladene Anbieter mit automatischem Laden ihrer Klassen.
- **Sonstiges:** Erfordert WordPress 7.1 oder höher und PHP 8.2 oder höher.

### 0.9.0 · 2026-10-13

- **Neu:** Gezielte WordPress-Core-Einstellungen mit wiederverwendbaren Presets, geprüften Importen und unabhängiger Website-Konfiguration.
- **Neu:** Optionale Kommentarabschaltung, lokale Avatare, Design-Zugriffe, Medienwerkzeuge und alternative Beitragsziele.
- **Verbessert:** Lokale Avatare überlassen einem kompatiblen aktiven Anbieter den Vorrang; Bedienelemente und Profilformulare werden ausgeblendet, gespeicherte Einstellungen und Zuordnungen bleiben erhalten.
- **Behoben:** Updatepakete werden vor dem Ersetzen auf Plugin-Identität, angebotene Version und WordPress-/PHP-Anforderungen geprüft.

### 0.1.0–0.8.0 · 2026-10-09–2026-10-12

- **Sonstiges:** Core-Einstellungen, Admin-Oberfläche, Berechtigungen und Multisite-Unterstützung aufgebaut und verfeinert.
