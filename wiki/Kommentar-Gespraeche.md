# Kommentar-Gespräche

[English](Comment-conversations) · [Startseite](Home-de)

![Kommentar-Gespräche auf dem Desktop](https://raw.githubusercontent.com/deckerweb/site-essentials/main/assets-github/screenshots/comment-conversations-de.png)

Unter **Kommentare und Pingbacks** in Site Essentials **Gesprächsansicht für Kommentare anbieten** einschalten. Danach **Kommentare → Gespräche** öffnen. Das optionale Modul ist zunächst aus; seine Aktivierung ersetzt nicht für alle Benutzer die gewohnte Ansicht.

Links stehen 20 Gespräche je Seite nach letzter Aktivität. Die Suche berücksichtigt Namen, Kommentartext und Beitragstitel. Der Freigabefilter zeigt vollständige Gespräche mit wartenden Kommentaren. Rechts bleiben Antwortbeziehungen mit begrenzter Einrückung und Elternlinks nachvollziehbar. Lange Gespräche sind in Seiten mit 100 Kommentaren aufgeteilt; die ursprüngliche Frage bleibt zur Orientierung sichtbar.

**Antworten** öffnet das Textfeld; **Antwort abbrechen** klappt es zu und erhält die Eingabe auf derselben Seite. Seitenwechsel oder Neuladen verwirft sie. WordPress verarbeitet echte Antworten und Benachrichtigungen unter dem angemeldeten Benutzerkonto. Wartende Kommentare vor dem Antworten freigeben. Weitere Aktionen bietet Freigabe aufheben, Spam und Papierkorb; bei verfügbarem JavaScript mit Rückfrage vor Spam/Papierkorb. Bearbeiten führt zum nativen Editor. E-Mail-Kontaktdaten bleiben eingeklappt, IP-Adressen werden nicht angezeigt.

## Beitragsautor und Moderationsteam kennzeichnen

Unter **Kommentare und Pingbacks** bietet eine gemeinsame responsive Einstellungsgruppe getrennte Schalter für die Gesprächsansicht im Admin und das Frontend. Die Autorkennzeichnung erkennt den registrierten Autor des jeweiligen Beitrags; die Moderationsteam-Kennzeichnung registrierte Benutzer mit Moderationsrecht. Beide gelten für oberste Kommentare und Antworten. Von Administratoren bearbeitbare Profiltexte haben Vorrang vor der SE-Vorgabe und dem übersetzten Standard. Treffen beide Bedeutungen zu, hat die Autorkennzeichnung Vorrang, sofern die doppelte Anzeige nicht ausdrücklich gewählt wurde. Namen und E-Mail-Adressen dienen nicht als Nachweis.

![Getrennte Autoren- und Moderationsteam-Einstellungen](https://raw.githubusercontent.com/deckerweb/site-essentials/main/assets-github/screenshots/comment-labels-140-de.png)

## Navigation und Spamprüfung

Die linke Liste hat eine begrenzte Scrollhöhe, kompakte Vorschauen und feste Seitennavigation einschließlich direkter Seitenwahl. Auf schmalen Bildschirmen verbindet ein Zurück-Link Liste und ausgewähltes Gespräch.

SE verwendet native Kommentar- und Moderationsfunktionen. Antispam Bee bleibt für Erkennung zuständig; **Spam prüfen** öffnet die native Spamliste mit vorhandenen Gründen. SE erhält native Spam-/Papierkorbdaten und meldet den tatsächlichen Freigabe- oder Spamstatus von Antworten. Geprüft wurden Antispam Bee 2.12.0 und 3.0.0-rc.2; daraus folgt keine Prüfung einer späteren stabilen 3.x-Version. FluentComments berücksichtigt SE-Sichtbarkeitsregeln und optionale Frontend-Kennzeichnungen in erster Ausgabe, AJAX, Shortcode und Block. SE ergänzt weder ein eigenes Antispam-Modul noch ein Kommentar-Frontend.

## Persönliche Ansicht und Lesestand

Der Ansichtsumschalter speichert die Wahl je Benutzer und Website. Ausdrücklich gefilterte native Links öffnen weiterhin die WordPress-Liste für Mehrfachaktionen, Spam/Papierkorb und besondere Kommentartypen. Mobil führt der Zurück-Link zur Gesprächsliste. Tastaturfokus und beschriftete Scrollbereiche sind vorhanden.

Persönliche Lesemarken zeigen neue Kommentare, nicht vermeintlich unbeantwortete Fragen. Nur vollständig dargestellte Gespräche werden automatisch als gelesen markiert; bei langen Gesprächen geschieht dies ausdrücklich per Schaltfläche. Gespeichert werden die letzten 100 Lesepositionen je Moderator und Website. Persönliche Werte sind nicht in Preset-Exporten enthalten. Die vollständige Kommentarabschaltung pausiert das Modul und erhält die Auswahl.

## Grenzen und Daten

Die Ansicht verwendet native WordPress-Kommentare ohne zweite Inhaltsablage. Ein abgeleiteter Zuordnungscache enthält IDs, Beziehungen, Datum und Freigabestatus, aber keine Kommentartexte, Kontaktdaten oder IP-Adressen. Er läuft nach 60 Sekunden ab und wird bei Kommentaränderungen verworfen. Listenvorschau und geöffnete Gesprächsseite werden getrennt geladen. Bei mehr als **10.000 freigegebenen/wartenden normalen Kommentaren** erscheint ein erklärter Rückfall auf die native Liste, damit der Speicherverbrauch begrenzt bleibt. Dies begrenzt WordPress selbst nicht. Die Suche erfolgt nur auf Anforderung. Besondere Kommentartypen anderer Plugins bleiben in ihrer bisherigen Oberfläche.

Erforderlich sind `moderate_comments` und die zugehörigen Inhalts-/Kommentarrechte. Aktionen prüfen zusätzlich das konkrete Objekt und einen Sicherheitsnachweis. Es gelten die WordPress-Regeln für Moderation und Benachrichtigungen. Deaktivierung/Deinstallation erhält persönliche Ansichts- und Lesewerte; das ausdrückliche lokale Zurücksetzen in SE entfernt sie. Die Deinstallation bereinigt den Zuordnungscache. Die öffentliche Kommentardarstellung wird nicht ersetzt.
