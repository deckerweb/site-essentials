# Wartungsmodus

[English](Maintenance) · [Startseite](Home-de)

Eine kurze Unterbrechung verständlich anzeigen und den Zugriff für die Betreuung gezielt freigeben.

![Wartungsanzeige, zugelassene Rollen und zeitlich begrenzte Besucherlinks](https://raw.githubusercontent.com/deckerweb/site-essentials/main/assets-github/screenshots/release120-maintenance-de.jpg)

## Video-Anleitung (Englisch)

[![Wartungsmodus einrichten und Website wieder öffnen](https://raw.githubusercontent.com/deckerweb/site-essentials/main/assets-github/video-preview-maintenance-en.svg)](https://www.youtube.com/watch?v=SKJvTB9bM8E)


## 1. Anzeige wählen und vorab ansehen

Unter **Einstellungen → Site Essentials → Wartungsmodus** den **mitgelieferten Wartungshinweis** oder eine **eigene WordPress-Seite** wählen. Für den mitgelieferten Hinweis ist keine Seite erforderlich. Eine eigene Seite muss veröffentlicht und ohne Passwort sein; sie kann mit Block Editor oder Classic Editor gestaltet werden.

Mit **Wartungsmodus speichern** separat speichern und anschließend **Gespeicherte Wartungsseite ansehen** verwenden. Die Vorschau aktiviert den Modus nicht. Erst nach der Vorschau **Wartungsmodus einschalten** auswählen und erneut separat speichern.

Besucher erhalten HTTP **503 Service Unavailable** mit `Retry-After`. Administratoren behalten Zugriff. Ein dezenter orangefarbener Toolbar-Hinweis erinnert an die aktive Wartung. Aktive Wartungsmodi von Bricks, Elementor und Breakdance haben Vorrang.

## 2. Zugriff bewusst erlauben

Administratoren bleiben zugelassen. Unter **Zusätzlich zugelassene Rollen** können angemeldete Benutzer weiterer Rollen zugelassen werden. **Wartungszugriff speichern** übernimmt diese Auswahl separat. Sie erteilt keine zusätzlichen Bearbeitungsrechte.

Ein **privater Besucherlink** erlaubt zeitweiliges Ansehen ohne Anmeldung. Seine Gültigkeit beträgt 1, 24 oder 72 Stunden; die Browserfreigabe höchstens 24 Stunden und nie länger als der Link. Der neue Link wird kurz nur dem erstellenden Administrator angezeigt. Ersetzen oder Widerrufen entzieht auch bestehenden Browserfreigaben den Zugriff.

Den Link nur über HTTPS an vertrauenswürdige Prüfer geben. Er kann in Serverprotokollen oder im Browserverlauf stehen. Wartungszustand, Seitenzuordnung, Rollen und Besucherlinks bleiben lokal und werden nicht mit Presets oder Konfigurationen übertragen.

## 3. REST nur bei passendem Anwendungsfall einschränken

**Anonyme REST-Anfragen während der Wartung einschränken** ist eine separate Option und standardmäßig aus. Sie kann Formulare, Shops, Webhooks und Headless-Anwendungen unterbrechen. Authentifizierte Anfragen und Besucher mit gültigem Privatlink bleiben unter ihren nativen WordPress-Berechtigungen zugelassen. AJAX und XML-RPC bleiben unverändert.

## 4. Besucheransicht und Cache prüfen

Nach dem Ein- und Ausschalten ein privates Browserfenster verwenden. Abgemeldete Besucher, zugelassene Rollen und einen gegebenenfalls erzeugten Besucherlink getrennt testen. Seiten-Caches beim Hoster oder CDN müssen gegebenenfalls geleert oder umgangen werden – auch ohne Cache-Plugin. Für freigegebene Besucher muss der Cache das Wartungs-Cookie berücksichtigen.

## Bewusste Grenzen

Wartung ist kein vollständiger Zugriffsschutz und kein Coming-Soon-Modus. HTTP 503 ist für eine vorübergehende Unterbrechung vorgesehen. Eine längerfristige Ankündigungsseite hat andere Anforderungen an Erreichbarkeit und Suchmaschinen. [Warum wir das bewusst trennen](Bewusste-Entscheidungen).

## Öffentliche Rechtsseiten im Wartungsmodus

Unter **Wartungsmodus → Öffentliche Rechtsseiten im Wartungsmodus** lassen sich die vorhandenen Datenschutz- und Impressumsseiten optional zugänglich halten. Mit **Wartungsmodus speichern** übernehmen. Die Seitenzuordnung bleibt ausschließlich unter **Website-Prüfungen**.

Nur veröffentlichte Seiten ohne Passwort mit gespeichertem Text sind geeignet. Sie liefern HTTP 200 in einer reduzierten Ansicht mit Formatierungen, Links und Systemschrift; andere Besucher erhalten HTTP 503. Theme-Layouts, Builder-Ausgabe, Shortcodes und eingebettete Dienste werden nicht ausgeführt. Vor der Aktivierung den vollständigen Text mit der geschützten Vorschau prüfen. Leere oder nicht verfügbare Seiten bleiben gesperrt. Die Funktion ist eine technische Hilfe und enthält keine rechtliche Bewertung.

Die mitgelieferte Wartungsanzeige ergänzt die verfügbaren Links automatisch. Auf einer eigenen Wartungsseite die in der Option angegebenen öffentlichen Links selbst einfügen. Sie verwenden bewusst die native `page_id`-Adresse, damit alternative Beitragsziele sie nicht umschreiben. Die Option wirkt nur im Wartungsmodus von Site Essentials, bleibt lokal und ist von Presets und Konfigurationsexporten ausgeschlossen. Hosting-/CDN-Seitencaches leeren oder umgehen und ohne Administrator-Anmeldung testen.

[Website-Zustand](Website-Zustand) · [Website-Prüfungen](Website-Pruefungen) · [FAQ](FAQ-de)

## Vorschau und Website-Layout

Administratoren umgehen den Wartungsmodus normalerweise und sehen die vollständige Website. Über **Gespeicherte Wartungsseite ansehen** beziehungsweise die Vorschau der gespeicherten Ausnahme lässt sich die reduzierte Besucheransicht prüfen. Die mitgelieferte Ansicht behält beim Wechsel zu Datenschutz/Impressum und zurück den Vorschaumodus bei. Mitgelieferter Hinweis und reduzierte Rechtsseiten laden keine Theme-Head-/Footer-Hooks; eigene Wartungsseiten behalten ihre bisherigen Inhalts-Hooks.
