# Änderungsprotokoll

Alle nennenswerten Änderungen an der Homepage werden hier festgehalten. Neueste Einträge zuerst, Datumsformat `JJJJ-MM-TT`.

## Unveröffentlicht

### Behoben
- Umlaute (z. B. im Ort der Betreiberanschrift) wurden teils falsch dargestellt: UTF-8 wird jetzt per `Content-Type`-Header und `AddDefaultCharset` erzwungen; `h()` wandelt Werte in Windows-1252 nach UTF-8.

### Geändert
- Anleitung auf den Stand des FMS vom 30.12.2026 gebracht: Lehrgangstermine, „Konfiguration Werdegang“ in der Kategorie-Verwaltung, Jahresbericht unter „Dokumente“ (veraltete Beschreibung frei geschriebener Jahresberichte entfernt), Druckvorschau mit Grafiken in der Statistik, Spalte „Andere Organisationen“ in der Einsatzliste, Spalte „Verkauf“ im Getränkelager, Daten im Führerschein-Export, einheitlicher Kopf der Ausdrucke.
- Anleitung auf den Stand des FMS vom 29.12.2026 gebracht: Seite „Monitor-Konfiguration“ (Seiten ziehen, Allgemeine Einstellungen, DWD-Warnzelle, Zeiträume für Waldbrand- und Graslandfeuerindex, Nachrichten), gemeinsame Getränkeabrechnung zweier Einheiten, Hinweise an den Getränkesorten, Überstellung mit Code als PDF, Details unter „Einsätze & Übungen“ im Mitgliederportal, Speicherlimit je Einheit.
- Anleitung: Kapitel „Karte, Hydranten und Objekte“, „Dokumente und E-Mail“ und „Verwaltung“ deutlich ausführlicher, je Modul ein eigener Abschnitt mit Sprungmarken aus den Übersichtstabellen und dem Inhaltsverzeichnis.
- Anleitung: Kapitel „Getränke und Abrechnung“ deutlich ausführlicher, mit eigenen Abschnitten zu Getränkespenden und Bestellplanung sowie zu Einrichtung, Abrechnen, Einkauf, Lager, Kasse und Auswertung.
- Das Menü klappt jetzt schon unter 1200 px Breite ein, damit es auf Tablets nicht über den Rand läuft.

### Hinzugefügt
- Startseite: Funktionskarten „Ausbildungsplanung“ und „Atemschutzbuch“.
- Anleitung: Kapitel „Atemschutz, Ausbildung und Lehrgänge“ ausführlicher, mit eigenen Abschnitten zu Atemschutzbuch, Ausbildungsplanung und Lehrgängen samt Sprungmarken.
- Anleitung: Zwei-Faktor-Anmeldung im Mitgliederportal (Warum, Einrichten, Anmelden, Ausschalten, Zurücksetzen durch die Verwaltung).
- Anleitung um neue FMS-Funktionen ergänzt: Getränkebuchung im Portal, Übungsmeldung, Führerschein-Upload und -Export, Exporte, Getränkespenden, Bestellungen, Rechnungen, Inventur und Storno, Statistik „Externe Apps“, Hilfe-Menü.
- Bedienungsanleitung (`anleitung.php`) mit Inhaltsverzeichnis und Sprungmarken, erreichbar über den Menüpunkt „Anleitung“; in der Sitemap eingetragen.
- Funktionskarte „Single Sign-On für eigene Apps“ (Anbindung eigener Apps, Anmeldung zentral über das Mitgliederportal) auf der Startseite.
- Suchmaschinenoptimierung (#11): `robots.txt` und `sitemap.xml` (dynamisch über `robots.php`/`sitemap.php`), Canonical-Links, Open-Graph-/Twitter-Metadaten, JSON-LD (WebSite, SoftwareApplication), `theme-color`, Apple-Touch-Icon und Logo-Alt-Text. Neue optionale Konstante `FMS_HOMEPAGE_URL`.
- Impressum (`impressum.php`) mit Betreiberangaben aus der `config.local.php`; Footer-Links auf Startseite und Datenschutzseite.
- Optionale Konstante `FMS_BETREIBER_TELEFON` für das Impressum.
- `.htaccess`: URLs ohne `.php`, Sperrung von `config.local*.php`, `*.md` und versteckten Dateien (`.git` usw.), keine Verzeichnisauflistung.
- `CLAUDE.md` (Projekthinweise) und dieses Änderungsprotokoll.

## 2026-11-13

### Geändert
- Datenschutzerklärung (DSGVO) umgesetzt und überarbeitet; Button zum Mitgliederportal ergänzt.

## 2026-11-12

### Geändert
- Divera entfernt, Spendenhinweis ergänzt, Dark Mode eingeführt, Menü schließt sich automatisch, kundenspezifische Implementierungen aufgenommen.

## 2026-11-11

### Geändert
- Funktionen aktualisiert, Historie als Timeline dargestellt.

## 2026-11-07

### Geändert
- Das Menü klappt jetzt schon unter 1200 px Breite ein, damit es auf Tablets nicht über den Rand läuft.

### Hinzugefügt
- Responsive Homepage im FMS-Design (Initialversion), überarbeitetes Branding und Feature-Highlights.
