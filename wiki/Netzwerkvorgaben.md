# Multisite: klare Netzwerkvorgaben

[English](Network-policies)

Unter **Netzwerkverwaltung → Einstellungen → Site Essentials** lassen sich sieben Einstellungen verbindlich für alle Websites dieses Netzwerks vorgeben. Site Essentials muss netzwerkweit aktiv sein.

![Multisite: klare Netzwerkvorgaben](https://raw.githubusercontent.com/deckerweb/site-essentials/main/assets-github/screenshots/network-policies-de.png)

## Random auf allen Websites abschalten

Bei **Zufällige Inhaltsweiterleitungen deaktivieren** die Auswahl **Zufällige Weiterleitungen überall deaktivieren** treffen und **Netzwerkvorgaben speichern**. Damit ist die WordPress-Random-Funktion auf allen Websites dieses Netzwerks gesperrt. Sie benötigt WordPress 7.2; ältere Versionen behalten die Auswahl ohne Wirkung.

- **Website-Einstellung verwenden:** Jede Website verwendet ihre gespeicherte Auswahl.
- **Zufällige Weiterleitungen überall deaktivieren:** SE sperrt die Funktion überall.
- **Zufällige Weiterleitungen überall zulassen:** SE hebt seine Sperre überall auf. Andere Einschränkungen gelten weiterhin.

## Login und Updatehinweise

Die fünf Loginvorgaben betreffen Sprachauswahl, Bestätigung der Administrator-E-Mail, Website-Icon, Logo-Beschriftung und Logo-Link. Icon, Name und Startseite stammen immer aus der jeweiligen Website. Die Updatevorgabe blendet ausschließlich Core-Updatehinweise bei fehlender Updateberechtigung aus.

## Benutzer-IDs und gespeicherte Werte

Die separate ID-Option ergänzt die Netzwerkbenutzerliste um Kopieren und numerische Sortierung. Sie verändert weder Rollen noch die Auswahl lokaler Benutzerlisten.

Netzwerkvorgaben überschreiben lokale Einstellungen nicht. Sie bestimmen deren wirksames Ergebnis und sperren das lokale Feld. Beim Aufheben gelten wieder die gespeicherten lokalen Werte. Der Netzwerk-Reset entfernt alle sieben Vorgaben und schaltet die Netzwerk-ID-Spalte aus; lokale Einstellungen bleiben erhalten.

## Neue Websites, Supportinformationen und Diagnose

Netzwerkadministratoren können ein Startpreset für neue Websites wählen. Vorhandene Websites und Einstellungen werden nicht geändert. Gemeinsame Supportinformationen lassen sich für ausgewählte Rollen anbieten; ein separat gespeichertes lokales Informationswidget hat Vorrang, auch bei lokaler Abschaltung. Die paginierte Netzwerkübersicht liest gespeicherte Diagnoseergebnisse und native Uploadquoten. Sie durchsucht keine Dateien, ändert keine Quoten und bewertet keine rechtliche Eignung. Diese Hilfen sind von erzwungenen Login-/Core-Vorgaben getrennt.
