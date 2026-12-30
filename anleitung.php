<?php
declare(strict_types=1);

if (is_file(__DIR__ . '/config.local.php')) {
    require_once __DIR__ . '/config.local.php';
}

// Angaben zum Betreiber – in config.local.php überschreiben.
defined('FMS_BETREIBER_NAME') || define('FMS_BETREIBER_NAME', '[Name des Betreibers bitte ergänzen]');
defined('FMS_BETREIBER_ANSCHRIFT') || define('FMS_BETREIBER_ANSCHRIFT', '[Straße Hausnummer, PLZ Ort]');
defined('FMS_BETREIBER_EMAIL') || define('FMS_BETREIBER_EMAIL', '[E-Mail-Adresse bitte ergänzen]');
defined('FMS_BETREIBER_TELEFON') || define('FMS_BETREIBER_TELEFON', '');
defined('FMS_ANMELDE_URL') || define('FMS_ANMELDE_URL', 'https://app.feuerwehrmanagementsystem.de/login.php');
defined('FMS_MITGLIEDERPOTAL_URL') || define('FMS_MITGLIEDERPOTAL_URL', 'https://portal.feuerwehrmanagementsystem.de/');
defined('FMS_HOMEPAGE_URL') || define('FMS_HOMEPAGE_URL', 'https://feuerwehrmanagementsystem.de');

header('Content-Type: text/html; charset=utf-8');
header('X-Content-Type-Options: nosniff');
header('Referrer-Policy: strict-origin-when-cross-origin');
header('X-Frame-Options: DENY');
header("Content-Security-Policy: default-src 'self'; style-src 'self' https://cdn.jsdelivr.net; font-src https://cdn.jsdelivr.net; script-src 'self' https://cdn.jsdelivr.net; img-src 'self' data:; form-action 'self'; frame-ancestors 'none'; base-uri 'self'");

function h(string $wert): string
{
    // Konfigurationswerte, die versehentlich als Windows-1252/ISO-8859-1 gespeichert wurden, nach UTF-8 wandeln
    if (!mb_check_encoding($wert, 'UTF-8')) {
        $wert = mb_convert_encoding($wert, 'UTF-8', 'Windows-1252');
    }
    return htmlspecialchars($wert, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}
?>
<!DOCTYPE html>
<html lang="de">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="robots" content="index, follow">
    <meta name="description" content="Bedienungsanleitung zum FeuerwehrManagementSystem: Verwaltung, Mitgliederportal, Statistik und Monitore.">
    <link rel="canonical" href="<?= h(rtrim((string)FMS_HOMEPAGE_URL, '/')) ?>/anleitung">
    <title>Anleitung – FeuerwehrManagementSystem</title>
    <link rel="icon" href="assets/fms-logo.png">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" integrity="sha384-tViUnnbYAV00FLIhhi3v/dWt3Jxw4gZQcNoSCxCIFNJVCx7/D55/wXsrNIRANwdD" crossorigin="anonymous" rel="stylesheet">
    <link href="assets/homepage.css" rel="stylesheet">
    <script src="assets/theme.js"></script>
</head>
<body>
<header class="site-header">
    <nav class="navbar navbar-expand-xl container" aria-label="Hauptnavigation">
        <a class="navbar-brand d-flex align-items-center gap-2" href="index.php#start">
            <img src="assets/fms-logo.png" alt="" width="42" height="42">
            <span>FeuerwehrManagementSystem</span>
        </a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#hauptmenue" aria-controls="hauptmenue" aria-expanded="false" aria-label="Menü öffnen">
            <i class="bi bi-list"></i>
        </button>
        <div class="collapse navbar-collapse" id="hauptmenue">
            <div class="navbar-nav ms-auto align-items-lg-center gap-lg-2">
                <a class="nav-link" href="index.php#funktionen">Funktionen</a>
                <a class="nav-link" href="anleitung.php" aria-current="page">Anleitung</a>
                <a class="btn btn-fw ms-lg-2" href="index.php#zugang">Zugang anfragen</a>
                <a class="btn btn-fw-outline ms-lg-2" href="<?= h(FMS_MITGLIEDERPOTAL_URL) ?>">Mitgliederportal</a>
                <a class="btn btn-fw-outline ms-lg-2" href="<?= h(FMS_ANMELDE_URL) ?>">Anmelden</a>
                <button class="btn theme-toggle ms-lg-1" type="button" id="themeToggle" aria-label="Zwischen hellem und dunklem Layout wechseln" title="Layout wechseln"><i class="bi bi-moon-stars-fill"></i></button>
            </div>
        </div>
    </nav>
</header>

<main class="section container legal">
    <div class="legal-body anleitung">
        <span class="eyebrow">Hilfe</span>
        <h1>Bedienungsanleitung</h1>
        <p class="anleitung-stand">Stand: 30.12.2026</p>

        <nav class="anleitung-inhalt" id="inhalt" aria-label="Inhaltsverzeichnis">
            <h2>Inhaltsverzeichnis</h2>
            <ol>
                <li><a href="#erste-schritte">Erste Schritte</a><ul><li><a href="#erste-schritte-die-adressen">Die Adressen</a></li><li><a href="#erste-schritte-sicherheit-passwort-und-zwei-faktor-anmeldung">Sicherheit: Passwort und Zwei-Faktor-Anmeldung</a></li></ul></li>
                <li><a href="#mitgliederportal">Mitgliederportal</a><ul><li><a href="#mitgliederportal-zwei-faktor-anmeldung">Zwei-Faktor-Anmeldung im Portal</a></li><li><a href="#mitgliederportal-sso-ein-konto-fuer-weitere-apps">SSO: ein Konto für weitere Apps</a></li></ul></li>
                <li><a href="#einsaetze">Einsätze</a></li>
                <li><a href="#dienste-termine-und-brandsicherheitswachen">Dienste, Termine und Brandsicherheitswachen</a></li>
                <li><a href="#mitglieder">Mitglieder</a></li>
                <li><a href="#atemschutz-ausbildung-und-lehrgaenge">Atemschutz, Ausbildung und Lehrgänge</a><ul><li><a href="#atemschutz-ausbildung-und-lehrgaenge-atemschutzbuch">Atemschutzbuch</a></li><li><a href="#atemschutz-ausbildung-und-lehrgaenge-ausbildungsplanung">Ausbildungsplanung</a></li><li><a href="#atemschutz-ausbildung-und-lehrgaenge-lehrgaenge">Lehrgänge</a></li></ul></li>
                <li><a href="#fahrzeuge-geraete-und-beschaffung">Fahrzeuge, Geräte und Beschaffung</a></li>
                <li><a href="#getraenke-und-abrechnung">Getränke und Abrechnung</a><ul><li><a href="#getraenke-und-abrechnung-konten">Buchen und abrechnen</a></li><li><a href="#getraenke-und-abrechnung-gemeinsam">Gemeinsame Abrechnung</a></li><li><a href="#getraenke-und-abrechnung-lager">Getränkelager</a></li><li><a href="#getraenke-und-abrechnung-spenden">Getränkespenden</a></li><li><a href="#getraenke-und-abrechnung-bestellungen">Bestellung planen</a></li><li><a href="#getraenke-und-abrechnung-einkauf">Einkauf und Rechnungen</a></li><li><a href="#getraenke-und-abrechnung-inventur-und-korrekturen">Inventur und Korrekturen</a></li><li><a href="#getraenke-und-abrechnung-kasse">Kasse</a></li></ul></li>
                <li><a href="#karte-hydranten-und-objekte">Karte, Hydranten und Objekte</a><ul><li><a href="#karte-hydranten-und-objekte-einsatzkarte">Einsatzkarte</a></li><li><a href="#karte-hydranten-und-objekte-hydranten">Hydranten</a></li><li><a href="#karte-hydranten-und-objekte-objekte">Objekte</a></li><li><a href="#karte-hydranten-und-objekte-strassen">Straßen</a></li><li><a href="#karte-hydranten-und-objekte-import">Daten importieren</a></li><li><a href="#karte-hydranten-und-objekte-gemeinschaft">Gemeinschaft</a></li></ul></li>
                <li><a href="#dokumente-und-e-mail">Dokumente und E-Mail</a><ul><li><a href="#dokumente-und-e-mail-protokolle">Protokolle</a></li><li><a href="#dokumente-und-e-mail-berichte-briefe">Briefe und Jahresbericht</a></li><li><a href="#dokumente-und-e-mail-newsletter">Newsletter</a></li><li><a href="#dokumente-und-e-mail-neue-nachricht">E-Mail</a></li></ul></li>
                <li><a href="#statistik">Statistik</a></li>
                <li><a href="#monitore">Monitore</a><ul><li><a href="#monitore-1-systembenutzer-anlegen">1. Systembenutzer anlegen</a></li><li><a href="#monitore-2-bildschirm-anmelden">2. Bildschirm anmelden</a></li><li><a href="#monitore-3-einsatzmonitor-konfigurieren">3. Monitor-Konfiguration</a></li><li><a href="#monitore-4-getraenk-buchen">4. Getränk buchen</a></li></ul></li>
                <li><a href="#verwaltung">Verwaltung</a><ul><li><a href="#verwaltung-rechtegruppen">Rechtegruppen</a></li><li><a href="#verwaltung-benutzer">Benutzer</a></li><li><a href="#verwaltung-portalkonten">Portal-Konten</a></li><li><a href="#verwaltung-antraege">Änderungsanträge</a></li><li><a href="#verwaltung-teamordner">Teamordner</a></li><li><a href="#verwaltung-speicherplatz">Speicherplatz</a></li><li><a href="#verwaltung-bestaetigen">Dokumente bestätigen</a></li><li><a href="#verwaltung-texte">Texte &amp; Dokumente</a></li><li><a href="#verwaltung-apps">Apps</a></li><li><a href="#verwaltung-einstellungen">Einstellungen</a></li><li><a href="#verwaltung-kategorien">Kategorie-Verwaltung</a></li><li><a href="#verwaltung-monitore">Monitore</a></li><li><a href="#verwaltung-jira">Jira-Anbindung</a></li><li><a href="#verwaltung-zugriffsprotokoll">Zugriffsprotokoll</a></li></ul></li>
            </ol>
        </nav>

<section id="erste-schritte">
<h2>1. Erste Schritte</h2>
<p>Jedes Kapitel beginnt mit <strong>Auf einen Blick</strong> für Geübte. Darunter folgt <strong>Schritt für Schritt</strong>. Mitglieder lesen vor allem Kapitel 2.</p>
<h3 id="erste-schritte-die-adressen">Die Adressen</h3>
<div class="table-responsive"><table class="table anleitung-tabelle"><thead><tr><th>Wofür</th><th>Adresse</th></tr></thead><tbody><tr><td>FMS (Verwaltung)</td><td><a href="https://app.feuerwehrmanagementsystem.de">app<wbr>.feuerwehr<wbr>management<wbr>system.de</a></td></tr><tr><td>Mitgliederportal</td><td><a href="https://portal.feuerwehrmanagementsystem.de">portal<wbr>.feuerwehr<wbr>management<wbr>system.de</a></td></tr><tr><td>Getränkemonitor</td><td><a href="https://getraenkemonitor.feuerwehrmanagementsystem.de">getraenkemonitor<wbr>.feuerwehr<wbr>management<wbr>system.de</a></td></tr><tr><td>Einsatzmonitor (Terminanzeige)</td><td><a href="https://einsatzmonitor.feuerwehrmanagementsystem.de">einsatzmonitor<wbr>.feuerwehr<wbr>management<wbr>system.de</a></td></tr></tbody></table></div>
<h3 id="erste-schritte-auf-einen-blick">Auf einen Blick</h3>
<div class="table-responsive"><table class="table anleitung-tabelle"><thead><tr><th>Ich möchte …</th><th>Weg</th></tr></thead><tbody><tr><td>mich anmelden</td><td>E-Mail, Passwort, Code aus der Authenticator-App</td></tr><tr><td>sehen, was ansteht</td><td>Dashboard</td></tr><tr><td>Passwort oder E-Mail ändern</td><td>Mein Passwort</td></tr><tr><td>etwas drucken</td><td>Drucken → Vorschau → drucken oder als PDF speichern</td></tr></tbody></table></div>
<h3 id="erste-schritte-schritt-fuer-schritt">Schritt für Schritt</h3>
<h4 id="erste-schritte-anmelden-am-fms">Anmelden am FMS</h4>
<ol><li>app.feuerwehrmanagementsystem.de im Browser öffnen.</li><li>E-Mail-Adresse und Passwort eingeben.</li><li>Beim ersten Mal in der Authenticator-App „Konto hinzufügen“ wählen und den QR-Code scannen.</li><li>Den sechsstelligen Code eintippen und bestätigen.</li></ol>
<p>Beim ersten Anmelden eines Administrators fragt der Schnellstart-Assistent nach der Adresse der Einheit.</p>
<h4 id="erste-schritte-zurechtfinden">Zurechtfinden</h4>
<ul><li>Links stehen die Bereiche, oben die Reiter mit den Unterseiten.</li><li>Zahlen an Menüpunkten zeigen offene Vorgänge.</li><li>Ausdrucke und PDFs haben überall denselben Kopf: Name der Einheit, Titel und Untertitel, davor das Logo der Einheit, wenn eines hinterlegt ist (<a href="#verwaltung-einstellungen">Einstellungen</a>). Aus der Druckvorschau wiederholt sich der Kopf auf jeder Seite.</li><li>Am Smartphone öffnet <strong>Mehr</strong> das ganze Menü.</li><li><strong>Hilfe</strong> im Menü öffnet diese Anleitung in einem neuen Tab, im Mitgliederportal direkt beim passenden Kapitel.</li><li>Fehlt ein Bereich, fehlt das Recht dafür. Fragen Sie Ihren Administrator.</li></ul>
<h3 id="erste-schritte-sicherheit-passwort-und-zwei-faktor-anmeldung">Sicherheit: Passwort und Zwei-Faktor-Anmeldung</h3>
<p>Im FMS liegen Gesundheits- und Bankdaten. Lange Passwörter und ein zweiter Faktor verkleinern die Angriffsfläche.</p>
<p><strong>Passwortregeln</strong> für FMS und Mitgliederportal:</p>
<ul><li>mindestens <strong>12 Zeichen</strong></li><li>mindestens zwei Zeichenarten (Klein- oder Großbuchstaben, Ziffern, Sonderzeichen) und fünf verschiedene Zeichen</li><li>kein Allerweltswort mit Zahlen wie „Feuerwehr2026!“ und keine Tastaturfolge</li><li>weder Name noch Benutzername oder E-Mail-Adresse</li></ul>
<p>Tipp: Mehrere zufällige Wörter sind lang und gut zu merken. Nutzen Sie jedes Passwort nur einmal, am besten mit einem Passwortmanager.</p>
<p><strong>Zwei-Faktor-Anmeldung (2FA)</strong> ist für alle FMS-Konten Pflicht. Neben dem Passwort braucht es den sechsstelligen Code aus Ihrer Authenticator-App. Ein gestohlenes Passwort allein reicht damit nicht. Im Mitgliederportal ist der zweite Faktor freiwillig, siehe <a href="#mitgliederportal-zwei-faktor-anmeldung">Zwei-Faktor-Anmeldung im Portal</a>.</p>
<div class="table-responsive"><table class="table anleitung-tabelle"><thead><tr><th>Situation</th><th>Lösung</th></tr></thead><tbody><tr><td>Neues Handy, noch angemeldet</td><td><strong>Mein Passwort</strong> → <strong>Neu einrichten</strong></td></tr><tr><td>Handy verloren</td><td>Ein Administrator setzt die 2FA unter <strong>Benutzer</strong> zurück (Schild-Symbol). Beim nächsten Anmelden richten Sie sie neu ein.</td></tr></tbody></table></div>
<p class="anleitung-zurueck"><a href="#inhalt"><i class="bi bi-arrow-up"></i> Zum Inhaltsverzeichnis</a></p>
</section>
<section id="mitgliederportal">
<h2>2. Mitgliederportal</h2>
<p>Das Portal ist für alle Mitglieder gedacht, am besten auf dem Smartphone. Es hat eine eigene Adresse und Anmeldung.</p>
<h3 id="mitgliederportal-auf-einen-blick">Auf einen Blick</h3>
<div class="table-responsive"><table class="table anleitung-tabelle"><thead><tr><th>Ich möchte …</th><th>Seite</th><th>Sichtbar für</th></tr></thead><tbody><tr><td>Fristen und offene Punkte sehen</td><td>Mein Status</td><td>alle</td></tr><tr><td>meine Daten ändern</td><td>Meine Daten</td><td>alle</td></tr><tr><td>mich ausweisen</td><td>Dienstausweis</td><td>alle</td></tr><tr><td>meine Einsätze und Übungen sehen</td><td>Einsätze &amp; Übungen</td><td>alle</td></tr><tr><td>Termine sehen oder im Kalender abonnieren</td><td>Termine</td><td>alle</td></tr><tr><td>mich abwesend melden</td><td>Abwesenheit</td><td>alle</td></tr><tr><td>einen Lehrgang wünschen</td><td>Lehrgänge</td><td>alle</td></tr><tr><td>Getränkekonto prüfen, Zahlung melden</td><td>Getränke</td><td>alle</td></tr><tr><td>ein Getränk selbst buchen</td><td>Getränke → Getränke Buchung</td><td>wer auch am Getränkemonitor steht</td></tr><tr><td>Übung oder Führerschein melden</td><td>Mein Status</td><td>alle</td></tr><tr><td>mein Konto zusätzlich schützen (2FA)</td><td>Zugang → Passwort</td><td>alle</td></tr><tr><td>Dokumente lesen</td><td>Teamordner</td><td>je nach Gruppe</td></tr><tr><td>meine Tragezeiten sehen</td><td>Atemschutzbuch</td><td>mit Einträgen</td></tr><tr><td>eine Fahrt eintragen</td><td>Fahrtenbuch</td><td>mit Fahreinweisung</td></tr><tr><td>einen Einsatz melden</td><td>Einsatz melden</td><td>freigeschaltet</td></tr><tr><td>Arbeiten melden</td><td>Arbeitsberichte</td><td>freigeschaltet</td></tr><tr><td>Fahrzeug oder Gerätehaus anfragen</td><td>Reservierung</td><td>freigeschaltet</td></tr><tr><td>mich in einer angebundenen App anmelden (SSO)</td><td>über die App</td><td>je nach Freigabe</td></tr></tbody></table></div>
<h3 id="mitgliederportal-schritt-fuer-schritt">Schritt für Schritt</h3>
<h4 id="mitgliederportal-zum-ersten-mal-anmelden">Zum ersten Mal anmelden</h4>
<ol><li>portal.feuerwehrmanagementsystem.de im Browser öffnen.</li><li>E-Mail-Adresse und Startpasswort eingeben. Beides bekommen Sie von der Verwaltung.</li><li>Ein eigenes Passwort (mindestens 12 Zeichen) zweimal eingeben und <strong>Passwort speichern</strong>. Danach am besten gleich die <a href="#mitgliederportal-zwei-faktor-anmeldung">Zwei-Faktor-Anmeldung</a> einschalten.</li><li>Im Browsermenü „Zum Startbildschirm hinzufügen“ wählen. Dann startet das Portal wie eine App.</li></ol>
<p>Passwort vergessen? Auf der Anmeldeseite <strong>Passwort vergessen?</strong> wählen und einen Link anfordern.</p>
<h4 id="mitgliederportal-eigene-daten-aendern">Eigene Daten ändern</h4>
<ol><li><strong>Meine Daten</strong> öffnen.</li><li>Den neuen Wert beim betreffenden Feld eintragen.</li><li><strong>Beantragen</strong> wählen. Die Änderung gilt erst, wenn die Verwaltung sie übernimmt.</li></ol>
<h4 id="mitgliederportal-einsaetze-und-uebungen">Einsätze &amp; Übungen ansehen</h4>
<p>Die Seite <strong>Einsätze &amp; Übungen</strong> zeigt, woran Sie teilgenommen haben. Am Handy stehen die Angaben unter dem Titel.</p>
<ul><li><strong>Einsätze:</strong> Alarmierungszeit, Straße und Stadtteil.</li><li><strong>Übungen und Dienste:</strong> Beginn und Ende.</li><li><strong>Brandsicherheitswachen:</strong> Treffzeit und Ende.</li></ul>
<h4 id="mitgliederportal-uebung-melden">Übung melden</h4>
<ol><li><strong>Mein Status</strong> öffnen und <strong>Übung melden</strong> wählen.</li><li>Die Art wählen: Belastungsübung, Einsatzübung oder CSA-Übung.</li><li>Datum, Uhrzeit und bei Bedarf einen Kommentar eintragen, dann <strong>Melden</strong>.</li></ol>
<p>Die Verwaltung prüft die Meldung. Nach der Übernahme gilt die Übung ein Jahr ab dem gemeldeten Tag.</p>
<h4 id="mitgliederportal-fuehrerschein-hochladen">Führerschein hochladen</h4>
<ol><li><strong>Mein Status</strong> öffnen und <strong>Führerschein hochladen / ändern</strong> wählen.</li><li>Vorder- und Rückseite getrennt mit der Kamera aufnehmen oder als Datei wählen. Das Bild wird sofort hochgeladen.</li></ol>
<h4 id="mitgliederportal-einsatz-melden">Einsatz melden</h4>
<ol><li><strong>Einsatz melden</strong> öffnen.</li><li>Datum, Zeiten, Ort, Stichwort und Einsatzleiter ausfüllen.</li><li>Fahrzeuge und Besatzung ergänzen.</li><li><strong>Meldung absenden</strong>. Die Verwaltung übernimmt sie als Einsatz.</li></ol>
<h4 id="mitgliederportal-fahrt-eintragen">Fahrt eintragen</h4>
<ol><li><strong>Fahrtenbuch</strong> öffnen und das Fahrzeug wählen.</li><li>Zeiten, Kilometerstände und Zweck eintragen, bei Bedarf Tankmenge und Pumpenbetrieb.</li><li><strong>Fahrt eintragen</strong> wählen.</li></ol>
<h4 id="mitgliederportal-reservierung-anfragen">Reservierung anfragen</h4>
<ol><li><strong>Reservierung</strong> öffnen.</li><li>Wofür, Beginn, Ende, Fahrzeug oder Raum und den Grund angeben.</li><li><strong>Anfrage absenden</strong>. Die Antwort sehen Sie im Portal.</li></ol>
<h4 id="mitgliederportal-abwesenheit-melden">Abwesenheit melden</h4>
<ol><li><strong>Abwesenheit</strong> öffnen.</li><li>Zeitraum von und bis wählen.</li><li><strong>Eintragen</strong>.</li></ol>
<h4 id="mitgliederportal-getraenk-buchen">Getränk buchen</h4>
<ol><li><strong>Getränke → Getränke Buchung</strong> öffnen.</li><li>Die Sorte antippen. Sie ist damit auf Ihr Konto gebucht, eine PIN braucht es hier nicht.</li><li>Vertippt? Innerhalb von 20 Sekunden <strong>Rückgängig</strong> wählen. Danach storniert nur noch der Getränkewart.</li></ol>
<p>Ihre am häufigsten gebuchten Sorten stehen oben als Favoriten, leere Sorten am Ende. War das Getränk eine Spende, sagt es die Meldung nach dem Buchen. Die <a href="#getraenke-und-abrechnung-hinweise">Hinweise an den Sorten</a> sind dieselben wie am Getränkemonitor.</p>
<h4 id="mitgliederportal-getraenke-bezahlen-und-pin-setzen">Getränke bezahlen und PIN setzen</h4>
<ol><li><strong>Getränke</strong> öffnen und den Kontostand prüfen.</li><li>Nach dem Bezahlen <strong>Zahlung melden</strong>: Betrag, Zahlungsart und Datum eintragen, dann <strong>Melden</strong>.</li><li>Unter <strong>Meine PIN</strong> die PIN für den Getränkemonitor festlegen. Vergessene PINs setzen Sie dort mit dem Portal-Passwort neu.</li></ol>
<h4 id="mitgliederportal-lehrgaenge-und-dateien">Lehrgänge und Dateien</h4>
<ul><li>Unter <strong>Lehrgänge</strong> laden Sie das Dokument zur Lehrgangsmeldung herunter, sofern die Verwaltung eines hinterlegt hat.</li><li>Im <strong>Teamordner</strong> erklärt das Info-Symbol neben einer Datei, wofür sie gebraucht wird.</li></ul>
<h4 id="mitgliederportal-dokument-bestaetigen">Dokument bestätigen</h4>
<ol><li>Oben den roten Hinweis auf offene Bestätigungen antippen.</li><li>Die Datei öffnen und lesen.</li><li><strong>Bestätigen</strong>.</li></ol>
<h4 id="mitgliederportal-dienstausweis-und-zeitenblatt">Dienstausweis und Zeitenblatt</h4>
<ul><li><strong>Dienstausweis</strong> zeigt einen QR-Code zur Prüfung. Bei Handyverlust <strong>Neu ausstellen</strong> wählen; der alte Code gilt dann nicht mehr.</li><li>Das Zeitenblatt für den Verdienstausfall laden Sie selbst, sobald der Einsatz freigegeben ist.</li></ul>
<h3 id="mitgliederportal-zwei-faktor-anmeldung">Zwei-Faktor-Anmeldung im Portal</h3>
<h4 id="mitgliederportal-2fa-warum">Warum?</h4>
<p>Im Portal stehen persönliche Angaben wie Anschrift, Lehrgänge und Abrechnungen. Ein Passwort kann erraten, abgeschaut, auf einer gefälschten Seite eingegeben oder bei einem anderen Dienst gestohlen werden. Mit der Zwei-Faktor-Anmeldung reicht es allein nicht mehr: Zusätzlich braucht es einen Code, den nur Ihr Handy erzeugt.</p>
<p>Die Funktion ist <strong>freiwillig</strong>, wir empfehlen sie aber allen. Besonders lohnt sie sich, wenn Sie über das Portal auch weitere Apps nutzen (SSO), denn sie schützt auch diese Anmeldung.</p>
<h4 id="mitgliederportal-2fa-einrichten">Einrichten</h4>
<ol><li>Eine Authenticator-App auf dem Handy installieren, zum Beispiel Google Authenticator, Microsoft Authenticator oder Aegis.</li><li>Im Portal <strong>Zugang → Passwort</strong> öffnen und unter „Zwei-Faktor-Anmeldung (optional)“ <strong>Zwei-Faktor einrichten</strong> wählen.</li><li>In der App „Konto hinzufügen“ wählen und den QR-Code scannen. Klappt das nicht, den angezeigten Schlüssel von Hand eingeben (zeitbasiert, 6 Stellen).</li><li>Das Portal-Passwort und den sechsstelligen Code der App eingeben, dann <strong>Einschalten</strong>.</li></ol>
<p>Portal und Authenticator-App auf demselben Handy? Dann lässt sich der QR-Code nicht scannen: Den Schlüssel unter „QR-Code geht nicht?“ kopieren und in der App von Hand eingeben.</p>
<h4 id="mitgliederportal-2fa-anmelden">Anmelden mit zweitem Faktor</h4>
<ol><li>Wie gewohnt E-Mail-Adresse und Passwort eingeben.</li><li>Den aktuellen Code aus der App eintippen und <strong>Bestätigen</strong>.</li></ol>
<ul><li>Mit „Angemeldet bleiben“ fragt dieses Gerät 30 Tage lang nicht nach dem Code. Wählen Sie das nur auf eigenen Geräten. Beim Einschalten der 2FA und beim Passwortwechsel werden alle gemerkten Geräte abgemeldet.</li><li>Jeder Code gilt nur einmal. Nach fünf Fehlversuchen ist das Konto 15 Minuten gesperrt.</li><li>Wird ein Code trotz richtiger Eingabe abgelehnt, die automatische Uhrzeit am Handy einschalten.</li></ul>
<h4 id="mitgliederportal-2fa-ausschalten">Ausschalten oder Handy verloren</h4>
<ul><li><strong>Ausschalten:</strong> unter <strong>Zugang → Passwort</strong> Passwort und aktuellen Code eingeben, dann <strong>Ausschalten</strong>.</li><li><strong>Neues Handy:</strong> vorher ausschalten und auf dem neuen Gerät neu einrichten.</li><li><strong>Handy verloren:</strong> Die Verwaltung setzt die 2FA zurück. Passwort und Konto bleiben, Sie richten sie danach neu ein.</li></ul>
<h3 id="mitgliederportal-sso-ein-konto-fuer-weitere-apps">SSO: ein Konto für weitere Apps</h3>
<p>Angebundene Apps, etwa eine Lernwelt oder eine Gerätewarte-App, nutzen Ihr Portal-Konto zur Anmeldung (Single Sign-On). Ein eigenes Passwort brauchen Sie dort nicht.</p>
<ol><li>Die App öffnen. Sie leitet zum Mitgliederportal weiter.</li><li>Mit E-Mail-Adresse und Portal-Passwort anmelden. Sind Sie noch angemeldet, entfällt dieser Schritt.</li><li>Sie landen automatisch wieder in der App.</li></ol>
<p>Die App erfährt Ihren Namen, Ihre Kennungen und Ihre Einheit, aber nie Ihr Passwort. Welche Apps es gibt, legt der Betreiber fest. Die Verwaltung kann einzelne Mitglieder je App sperren (<strong>Mitgliederportal → Apps</strong>).</p>
<p class="anleitung-zurueck"><a href="#inhalt"><i class="bi bi-arrow-up"></i> Zum Inhaltsverzeichnis</a></p>
</section>
<section id="einsaetze">
<h2>3. Einsätze</h2>
<h3 id="einsaetze-auf-einen-blick">Auf einen Blick</h3>
<div class="table-responsive"><table class="table anleitung-tabelle"><thead><tr><th>Ich möchte …</th><th>Weg</th></tr></thead><tbody><tr><td>einen Einsatz erfassen</td><td>Einsätze → Einsatz eintragen</td></tr><tr><td>eine Alarmmeldung übernehmen</td><td>Einsatz Übernahme → Als Einsatz eintragen</td></tr><tr><td>den Bericht schreiben</td><td>im Einsatz → Einsatzbericht</td></tr><tr><td>Bescheinigungen für Arbeitgeber</td><td>Verdienstausfall</td></tr><tr><td>DIVERA 24/7 anbinden</td><td>DIVERA 24/7</td></tr></tbody></table></div>
<h3 id="einsaetze-schritt-fuer-schritt">Schritt für Schritt</h3>
<h4 id="einsaetze-einsatz-eintragen">Einsatz eintragen</h4>
<ol><li><strong>Einsätze → Einsatz eintragen</strong>.</li><li>Einsatznummer, Datum, Stichwort, Einsatzort, Stadtteil, Beschreibung und Einsatzleiter erfassen.</li><li>Zeiten, Fahrzeuge und Besatzung eintragen.</li><li>Beteiligte Organisationen ankreuzen.</li><li>Bei Bedarf <strong>Verdienstausfall freigeben</strong> und die Minuten für die Nachbereitung setzen.</li><li><strong>Einsatz speichern</strong>.</li></ol>
<h4 id="einsaetze-alarmmeldung-uebernehmen">Alarmmeldung übernehmen</h4>
<ol><li><strong>Einsatz Übernahme</strong> öffnen.</li><li>Eine offene Meldung öffnen, oder <strong>Meldung erfassen</strong> und den Text einfügen.</li><li>Bei eingefügtem Text <strong>Zerlegen</strong>, Felder prüfen, speichern.</li><li><strong>Als Einsatz eintragen</strong>. Die Einsatzmaske ist vorbelegt.</li></ol>
<p>Meldungen aus dem Mitgliederportal nicht zerlegen.</p>
<p>Die <strong>Einsatzliste</strong> zeigt in der Spalte <strong>Andere Organisationen</strong>, wer beim Einsatz außerdem dabei war, auch im Ausdruck.</p>
<h4 id="einsaetze-einsatzbericht-schreiben">Einsatzbericht schreiben</h4>
<ol><li>Den Einsatz öffnen und den <strong>Einsatzbericht</strong> aufrufen.</li><li>Einsatzart, Lage, Tätigkeiten, Geräte, Personen und Schaden erfassen.</li><li><strong>Bericht speichern</strong>, bei Bedarf <strong>Drucken / PDF</strong>.</li></ol>
<p class="anleitung-zurueck"><a href="#inhalt"><i class="bi bi-arrow-up"></i> Zum Inhaltsverzeichnis</a></p>
</section>
<section id="dienste-termine-und-brandsicherheitswachen">
<h2>4. Dienste, Termine und Brandsicherheitswachen</h2>
<h3 id="dienste-termine-und-brandsicherheitswachen-auf-einen-blick">Auf einen Blick</h3>
<div class="table-responsive"><table class="table anleitung-tabelle"><thead><tr><th>Ich möchte …</th><th>Weg</th></tr></thead><tbody><tr><td>einen Termin anlegen</td><td>Dienste &amp; Termine → Termin anlegen</td></tr><tr><td>eine ganze Terminreihe anlegen</td><td>Terminplanungsassistent</td></tr><tr><td>Termine in den Kalender laden</td><td>Export → Kalender (ICS)</td></tr><tr><td>Fahrzeug oder Gerätehaus buchen</td><td>Reservierungen → Reservieren</td></tr><tr><td>Anfragen aus dem Portal entscheiden</td><td>Reservierungsanfragen</td></tr><tr><td>eine Wache erfassen</td><td>Brandsicherheitswachen → BSW eintragen</td></tr></tbody></table></div>
<h3 id="dienste-termine-und-brandsicherheitswachen-schritt-fuer-schritt">Schritt für Schritt</h3>
<h4 id="dienste-termine-und-brandsicherheitswachen-termin-anlegen-und-anwesenheit-erfassen">Termin anlegen und Anwesenheit erfassen</h4>
<ol><li><strong>Termin anlegen</strong>: Bezeichnung, Art, Gruppe, Datum, Beginn, Ende und Ort eintragen.</li><li>Am Termin die Anwesenheit erfassen. <strong>alle anwesend</strong> setzt alle auf einmal.</li><li>Bei Abwesenden den Grund wählen.</li><li><strong>Termin speichern</strong>.</li></ol>
<h4 id="dienste-termine-und-brandsicherheitswachen-terminreihe-anlegen">Terminreihe anlegen</h4>
<ol><li>Im Assistenten Bezeichnung, Art, ersten Termin, Enddatum, Abstand und Bundesland angeben.</li><li><strong>Termine berechnen</strong>.</li><li>Vorschläge prüfen. Feiertage und Überschneidungen sind schon abgewählt.</li><li>Die gewählten Termine anlegen.</li></ol>
<h4 id="dienste-termine-und-brandsicherheitswachen-brandsicherheitswache-erfassen">Brandsicherheitswache erfassen</h4>
<ol><li><strong>BSW eintragen</strong>.</li><li>Ort, Art, Datum, Treffen, Beginn, Ende und Wachmannschaft erfassen.</li><li><strong>Speichern</strong>. Die Mannstunden berechnet das System.</li></ol>
<p>Unter <strong>Export</strong> gibt es die Dienste und Termine als Excel-Datei, als PDF zum Drucken oder als Kalender (ICS).</p>
<p>Reservierungen aus Terminen und Wachen ändern Sie nur dort.</p>
<p class="anleitung-zurueck"><a href="#inhalt"><i class="bi bi-arrow-up"></i> Zum Inhaltsverzeichnis</a></p>
</section>
<section id="mitglieder">
<h2>5. Mitglieder</h2>
<h3 id="mitglieder-auf-einen-blick">Auf einen Blick</h3>
<div class="table-responsive"><table class="table anleitung-tabelle"><thead><tr><th>Ich möchte …</th><th>Weg</th></tr></thead><tbody><tr><td>ein Mitglied anlegen oder ändern</td><td>Mitglieder → Akte</td></tr><tr><td>die Mitgliederliste ausgeben</td><td>Mitglieder → Export</td></tr><tr><td>ablaufende Fristen sehen</td><td>Fristen &amp; Listen</td></tr><tr><td>Jubiläen für die Versammlung drucken</td><td>Ehrungen &amp; Jubiläen</td></tr><tr><td>sehen, wer befördert werden kann</td><td>Beförderungen</td></tr><tr><td>Urlaub eintragen</td><td>Urlaubsplaner</td></tr><tr><td>Beteiligung auswerten</td><td>Anwesenheit</td></tr><tr><td>Ausgeschiedene prüfen oder löschen</td><td>Ehemalige Mitglieder, Personalarchiv</td></tr><tr><td>ein Mitglied an eine andere Einheit geben</td><td>Überstellung</td></tr></tbody></table></div>
<h3 id="mitglieder-schritt-fuer-schritt">Schritt für Schritt</h3>
<h4 id="mitglieder-neues-mitglied-anlegen">Neues Mitglied anlegen</h4>
<ol><li><strong>Mitglieder → Neues Mitglied</strong>.</li><li>Stammdaten erfassen und speichern.</li><li>Nacheinander <strong>Untersuchungen &amp; Fristen</strong> und <strong>Umfeld</strong> ergänzen.</li></ol>
<p>Die Akte hat außerdem die Reiter <strong>Beförderungen</strong>, <strong>Akte</strong> (Notizen) und <strong>Verlauf</strong> (wer hat was geändert).</p>
<p>In der Akte lässt sich auch vermerken, ob jemand bei einer Hilfsorganisation oder in der Kritischen Infrastruktur (Kritis) arbeitet. Für den Führerschein C1 gibt es ein eigenes Ablaufdatum, das in Fristen, Dashboard und Portal erscheint.</p>
<h4 id="mitglieder-liste-und-fuehrerscheine-ausgeben">Liste und Führerscheine ausgeben</h4>
<ol><li>Unter <strong>Mitglieder</strong> die Liste wie gewünscht filtern.</li><li><strong>Export</strong> wählen: Mitgliederliste als Excel oder PDF mit Anschrift und Kontaktdaten, oder <strong>Führerschein-Export</strong>.</li></ol>
<p>Der Führerschein-Export druckt eine Seite je Mitglied: unter der Adresse die Daten aus der Akte (Ausstelldatum und Ablaufdaten für 4b, C, C1, C1E und CE), darunter die hochgeladenen Bilder und ein Feld für Datum und Unterschrift der Kontrolle. Ein Farbstreifen zeigt den Stand: rot abgelaufen, gelb läuft in höchstens 30 Tagen ab, grün gültig, grau ohne Eintrag.</p>
<h4 id="mitglieder-befoerderung-eintragen">Beförderung eintragen</h4>
<ol><li>Unter <strong>Beförderungen</strong> prüfen, wer die Bedingungen erfüllt.</li><li>Die Akte öffnen und <strong>Beförderung eintragen</strong> wählen.</li><li>Datum und Dienstgrad angeben, speichern.</li></ol>
<h4 id="mitglieder-ueberstellung">Mitglied an eine andere Einheit überstellen</h4>
<ol><li>Die <strong>aufnehmende</strong> Einheit öffnet <strong>Überstellung</strong> und wählt <strong>Code erzeugen</strong>. Den Code über <strong>Als PDF herunterladen</strong> sichern und an die abgebende Einheit weitergeben. Er wird nur dieses eine Mal angezeigt und gilt 30 Tage.</li><li>Die <strong>abgebende</strong> Einheit wählt unter <strong>Überstellung</strong> das Mitglied, gibt den Code ein, bestätigt die Einwilligung des Mitglieds und wählt <strong>Anfrage stellen</strong>.</li><li>Die aufnehmende Einheit wählt Gruppe und Dienstgrad und nimmt die Anfrage innerhalb von 14 Tagen an. Bei der abgebenden Einheit wird das Mitglied danach als ausgetreten geführt.</li></ol>
<h4 id="mitglieder-austritt-erfassen">Austritt erfassen</h4>
<ol><li>Die Akte öffnen und das Austrittsdatum eintragen.</li><li>Das Mitglied erscheint danach unter <strong>Ehemalige Mitglieder</strong>.</li><li>Nach Ablauf der Aufbewahrungsfrist löschen Sie die Daten im <strong>Personalarchiv</strong>. Das geschieht nie automatisch.</li></ol>
<p class="anleitung-zurueck"><a href="#inhalt"><i class="bi bi-arrow-up"></i> Zum Inhaltsverzeichnis</a></p>
</section>
<section id="atemschutz-ausbildung-und-lehrgaenge">
<h2>6. Atemschutz, Ausbildung und Lehrgänge</h2>
<h3 id="atemschutz-ausbildung-und-lehrgaenge-auf-einen-blick">Auf einen Blick</h3>
<div class="table-responsive"><table class="table anleitung-tabelle"><thead><tr><th>Ich möchte …</th><th>Weg</th></tr></thead><tbody><tr><td>Tragezeiten erfassen</td><td><a href="#atemschutz-ausbildung-und-lehrgaenge-atemschutz-eintragen">Atemschutz → Atemschutz eintragen</a></td></tr><tr><td>Tragezeiten und G26.3 überblicken</td><td><a href="#atemschutz-ausbildung-und-lehrgaenge-atemschutz-uebersicht">Atemschutz</a></td></tr><tr><td>einen Atemschutznachweis drucken</td><td><a href="#atemschutz-ausbildung-und-lehrgaenge-atemschutz-nachweis">Atemschutz → Nachweis drucken</a></td></tr><tr><td>Ausbildungsthemen planen</td><td><a href="#atemschutz-ausbildung-und-lehrgaenge-jahresplan">Aus- &amp; Fortbildung</a></td></tr><tr><td>Teilnehmer eines Dienstes erfassen</td><td><a href="#atemschutz-ausbildung-und-lehrgaenge-ausbildungsdienst-dokumentieren">Ausbildungsplan → Termin</a></td></tr><tr><td>Teilnahmen auswerten</td><td><a href="#atemschutz-ausbildung-und-lehrgaenge-ausbildungsnachweis">Aus- &amp; Fortbildung → Ausbildungsnachweis</a></td></tr><tr><td>sehen, wer welchen Lehrgang hat</td><td><a href="#atemschutz-ausbildung-und-lehrgaenge-lehrgangsliste">Aus- &amp; Fortbildung → Lehrgänge</a></td></tr><tr><td>Mitglieder zu Lehrgängen melden</td><td><a href="#atemschutz-ausbildung-und-lehrgaenge-lehrgaenge-melden">Aus- &amp; Fortbildung → Lehrgangsplanung</a></td></tr></tbody></table></div>
<h3 id="atemschutz-ausbildung-und-lehrgaenge-atemschutzbuch">Atemschutzbuch</h3>
<p>Im Atemschutzbuch steht je Träger und Einsatz oder Übung ein Eintrag mit Geräteart (PA, Filter, CSA), Trupp, Tragezeit und Einsatzdetails. Eintragen und ändern kann die Verwaltung mit Schreibrecht. Mitglieder sehen ihre eigenen Einträge im Mitgliederportal unter <strong>Atemschutzbuch</strong>. Die Ansicht im Portal ersetzt nicht das handschriftlich geführte Atemschutzbuch.</p>
<h4 id="atemschutz-ausbildung-und-lehrgaenge-atemschutz-uebersicht">Die Jahresübersicht</h4>
<ul><li>Oben stehen die Träger mit Einsätzen, die Einsätze unter Gerät, die gesamte Tragezeit und die abgelaufenen G26.3-Untersuchungen des Jahres.</li><li>Die Liste <strong>Geräteträger</strong> zeigt je Mitglied den Stand der G26.3 (gültig, läuft ab, abgelaufen), die Tragezeit je Geräteart sowie Einsätze und Übungen. Ehemalige stehen in einem eigenen Reiter.</li><li>Ein Klick auf den Namen zeigt alle Einträge der Person nach Jahren, ein Klick auf einen Termin alle dort eingesetzten Träger.</li><li>Sie filtern nach Jahr, Name, G26.3-Stand und Einsatz oder Übung.</li><li>Unter <strong>Nachtragen</strong> stehen die Termine und Einsätze des Jahres, für die noch kein Atemschutz erfasst ist.</li></ul>
<h4 id="atemschutz-ausbildung-und-lehrgaenge-atemschutz-eintragen">Atemschutz eintragen</h4>
<ol><li><strong>Atemschutz eintragen</strong> wählen.</li><li>Jahr und Einsatz oder Übung laden.</li><li>Die Träger ankreuzen und Geräteart, Trupp, Minuten und auf Wunsch Einsatzdetails erfassen. Anwesende stehen oben, vorgeschlagen sind 30 Minuten.</li><li>Bei Bedarf unter <strong>Als Nachweis anrechnen</strong> die Übungen ankreuzen (siehe unten).</li><li><strong>Speichern</strong>.</li></ol>
<h4 id="atemschutz-ausbildung-und-lehrgaenge-atemschutz-fristen">Belastungsübung und Einsatzübungen anrechnen</h4>
<p>Beim Speichern lassen sich <strong>Belastungsübung</strong>, <strong>Einsatzübung unter Atemschutz</strong> und <strong>CSA-Einsatzübung</strong> anrechnen. In die Mitgliederakte wird „gültig bis“ Termindatum plus ein Jahr eingetragen; ein schon vorhandenes späteres Datum bleibt stehen. Bei Terminen der Kategorie „Strecke“ wird die Belastungsübung automatisch angerechnet. Fristenliste und Portal rechnen mit diesen Daten.</p>
<h4 id="atemschutz-ausbildung-und-lehrgaenge-atemschutz-nachweis">Nachweis drucken</h4>
<ol><li><strong>Nachweis drucken</strong> wählen oder in der Übersicht auf das Drucker-Symbol neben dem Namen klicken.</li><li>Den Träger auswählen.</li><li>In der Vorschau drucken oder als PDF speichern. Der Nachweis listet jeden Einsatz und jede Übung unter Gerät mit Datum, Anlass, Geräteart und Tragezeit sowie die Jahressummen.</li></ol>
<p>Übungen, die Mitglieder im Portal melden, kann die Verwaltung direkt mit Termin und Atemschutzbuch übernehmen, siehe <a href="#verwaltung-antraege">Änderungsanträge</a>.</p>
<h3 id="atemschutz-ausbildung-und-lehrgaenge-ausbildungsplanung">Ausbildungsplanung</h3>
<p>Der Ausbildungsplan baut auf dem Terminkalender auf: Ein Ausbildungsdienst ist ein Termin, dem Sie einen Ausbildungsinhalt zuordnen. Termine legen Sie zuerst unter <a href="#dienste-termine-und-brandsicherheitswachen">Dienste und Termine</a> an.</p>
<h4 id="atemschutz-ausbildung-und-lehrgaenge-jahresplan">Jahresplan erstellen</h4>
<ol><li>Einmalig über <strong>Inhalte verwalten</strong> die Ausbildungsinhalte anlegen.</li><li><strong>Aus- &amp; Fortbildung</strong> öffnen, das Jahr wählen und <strong>alle Termine zeigen</strong> ankreuzen.</li><li>Beim gewünschten Termin auf das Plus klicken.</li><li>Inhalt, Beschreibung, bis zu zwei Ausbilder und die Gruppe wählen und <strong>Ausbildungsdienst speichern</strong>.</li><li>Mit <strong>Drucken</strong> den Jahresplan als Aushang ausgeben (Datum, Inhalt, Ausbilder).</li></ol>
<p>Fällt ein Dienst aus oder ist ein Ausbilder verhindert, tauschen Sie über <strong>Inhalte tauschen</strong> Inhalt, Beschreibung und Ausbilder zweier Termine. Die Teilnehmerlisten bleiben bei ihrem Termin. Über der Liste stehen Anzahl der Ausbildungsdienste, Teilnahmen und die häufigsten Inhalte.</p>
<h4 id="atemschutz-ausbildung-und-lehrgaenge-ausbildungsdienst-dokumentieren">Ausbildungsdienst dokumentieren</h4>
<ol><li>Beim Termin zuerst die Anwesenheit erfassen.</li><li>Im <strong>Ausbildungsplan</strong> den Dienst öffnen.</li><li>Inhalt und Ausbilder prüfen. Bei einem neuen Dienst sind alle Anwesenden als Teilnehmer vorgeschlagen; wer nicht teilgenommen hat, wird abgewählt.</li><li><strong>Ausbildungsdienst speichern</strong>.</li></ol>
<h4 id="atemschutz-ausbildung-und-lehrgaenge-ausbildungsnachweis">Ausbildungsnachweis</h4>
<p>Der <strong>Ausbildungsnachweis</strong> zeigt je Jahr eine Tabelle mit allen Mitgliedern und Inhalten und der Anzahl der Teilnahmen, etwa als Nachweis der jährlichen Unterweisungen (UVV, FwDV 7). Sie filtern nach Gruppe und drucken die Tabelle. Weitere Auswertungen finden Sie unter <a href="#statistik">Statistik</a>.</p>
<h3 id="atemschutz-ausbildung-und-lehrgaenge-lehrgaenge">Lehrgänge</h3>
<h4 id="atemschutz-ausbildung-und-lehrgaenge-lehrgangsliste">Lehrgangsliste und Ausbildungsstand</h4>
<ul><li><strong>Lehrgänge</strong> zeigt als Tabelle, welches Mitglied welche Lehrgänge, Funktionen und Führerscheine hat. Sie filtern nach Gruppe und Name, blenden alle Lehrgänge oder Mitglieder außer Dienst ein und drucken die Liste.</li><li>Zum Pflegen ein Mitglied öffnen, die Lehrgänge ankreuzen, Beginn, Abschluss und Unterrichtseinheiten eintragen und <strong>Ausbildungsstand speichern</strong>.</li><li>Welche Lehrgänge es gibt, legen Sie über <strong>Lehrgänge verwalten</strong> fest. Benennen Sie einen Lehrgang um, übernehmen Meldungen und Termine den neuen Namen.</li></ul>
<h4 id="atemschutz-ausbildung-und-lehrgaenge-werdegang">Werdegang festlegen</h4>
<p>Unter <strong>Kategorie-Verwaltung → Ausbildung → Konfiguration Werdegang</strong> (in der Lehrgangsplanung auch direkt über den Knopf <strong>Konfiguration Werdegang</strong>) legen Sie als Administrator einmalig die Reihenfolge der Lehrgänge und ihre Voraussetzungen fest: andere Lehrgänge, Vorsorge wie G26.3, gültige Belastungsübung, Mindestalter und Mindestdienstgrad.</p>
<h4 id="atemschutz-ausbildung-und-lehrgaenge-lehrgaenge-melden">Lehrgänge melden</h4>
<ol><li><strong>Lehrgangsplanung</strong> öffnen und das Jahr sowie den Stichtag wählen. Alter und Vorsorge werden zu diesem Tag geprüft.</li><li>Das System zeigt nach Lehrgang oder nach Mitglied, wer wohin kann und wem noch etwas fehlt.</li><li>Mitglieder markieren und <strong>markierte melden</strong>.</li><li>Bei Bedarf die Lehrgangstermine eintragen (siehe unten).</li><li>Die Meldungen drucken oder als Excel oder CSV exportieren.</li></ol>
<h4 id="atemschutz-ausbildung-und-lehrgaenge-lehrgangstermine">Lehrgangstermine eintragen</h4>
<p>Je Jahr und Lehrgang halten Sie fest, wann der Lehrgang stattfindet. Frühere Jahre bleiben als Historie erhalten.</p>
<ol><li>In der <strong>Lehrgangsplanung</strong> das Jahr wählen.</li><li>Im Kopf der Lehrgangskarte <strong>Termin hinzufügen</strong> wählen.</li><li><strong>Von</strong> und <strong>bis</strong> eintragen; bleibt „bis“ leer, gilt ein einzelner Tag. Mit <strong>weiterer Zeitraum</strong> erfassen Sie mehrere auf einmal.</li><li><strong>Speichern</strong>. Im selben Fenster entfernen Sie Zeiträume über das Papierkorb-Symbol.</li></ol>
<p>Die Termine stehen in der Karte unter den Voraussetzungen und im Ausdruck der Meldungen unter dem jeweiligen Lehrgang. Den Knopf gibt es für Lehrgänge aus der Lehrgangsliste, nicht für frei eingetippte.</p>
<p>Mitglieder können im Portal unter <strong>Lehrgänge</strong> einen Wunsch melden. Die Verwaltung entscheidet darüber unter <a href="#verwaltung-antraege">Änderungsanträge</a>; angenommene Wünsche planen Sie in der Lehrgangsplanung ein.</p>
<p class="anleitung-zurueck"><a href="#inhalt"><i class="bi bi-arrow-up"></i> Zum Inhaltsverzeichnis</a></p>
</section>
<section id="fahrzeuge-geraete-und-beschaffung">
<h2>7. Fahrzeuge, Geräte und Beschaffung</h2>
<h3 id="fahrzeuge-geraete-und-beschaffung-auf-einen-blick">Auf einen Blick</h3>
<div class="table-responsive"><table class="table anleitung-tabelle"><thead><tr><th>Ich möchte …</th><th>Weg</th></tr></thead><tbody><tr><td>ein Fahrzeug anlegen, Prüftermine pflegen</td><td>Fahrzeuge &amp; Geräte</td></tr><tr><td>eine Fahrt eintragen</td><td>Fahrtenbuch</td></tr><tr><td>Arbeiten der Gerätewarte festhalten</td><td>Arbeitsberichte</td></tr><tr><td>Besatzungen ohne Termin festlegen</td><td>Feste Einteilungen</td></tr><tr><td>sehen, wer was fahren darf</td><td>Fahreinweisungen</td></tr><tr><td>einen Schaden melden</td><td>Mängel → Mangel melden</td></tr><tr><td>etwas bestellen</td><td>Beschaffung</td></tr></tbody></table></div>
<h3 id="fahrzeuge-geraete-und-beschaffung-schritt-fuer-schritt">Schritt für Schritt</h3>
<h4 id="fahrzeuge-geraete-und-beschaffung-fahrzeug-anlegen">Fahrzeug anlegen</h4>
<ol><li><strong>Fahrzeug anlegen</strong>.</li><li>Funkrufname, Kennzeichen, Typ, Führerscheinklasse und Besatzung eintragen.</li><li>Prüftermine und Geräteprüfungen ergänzen, bei Bedarf mit E-Mail-Erinnerung.</li></ol>
<h4 id="fahrzeuge-geraete-und-beschaffung-mangel-melden">Mangel melden</h4>
<ol><li><strong>Mangel melden</strong> wählen.</li><li>Fahrzeug, Anlass und Defekt angeben, bei Bedarf ein Foto anhängen.</li><li>Absenden. Bearbeitet wird je nach Einstellung im FMS oder in Jira.</li></ol>
<h4 id="fahrzeuge-geraete-und-beschaffung-beschaffung">Beschaffung</h4>
<ol><li>Bestellwunsch mit Menge, geschätztem Preis und Begründung anlegen.</li><li>Berechtigte geben ihn frei und vermerken die Bestellung.</li><li>Lieferung und Rechnungsbetrag buchen.</li></ol>
<p>Eine Fahreinweisung entsteht automatisch mit der Einteilung als Maschinist. Sie läuft 12 Monate nach der letzten Fahrt ab.</p>
<p class="anleitung-zurueck"><a href="#inhalt"><i class="bi bi-arrow-up"></i> Zum Inhaltsverzeichnis</a></p>
</section>
<section id="getraenke-und-abrechnung">
<h2>8. Getränke und Abrechnung</h2>
<p>Dieser Bereich ist die Getränkekasse der Wehr: Personenkonten der Mitglieder, das Getränkelager, Spenden, Bestellungen und das Bargeld. Sie finden ihn im Menü unter <strong>Getränke</strong>. Ansehen und Ändern hängen von Ihren Rechten ab; ohne Schreibrecht sehen Sie die Seiten im Lesemodus.</p>
<p><strong>So lesen Sie den Kontostand:</strong> Ein Saldo über null ist eine offene Schuld, unter null ein Guthaben.</p>
<h3 id="getraenke-und-abrechnung-auf-einen-blick">Auf einen Blick</h3>
<div class="table-responsive"><table class="table anleitung-tabelle"><thead><tr><th>Ich möchte …</th><th>Weg</th></tr></thead><tbody><tr><td>Salden und Kassenstand sehen</td><td>Getränke</td></tr><tr><td>etwas von Hand auf ein Konto buchen</td><td>Getränke → Buchen</td></tr><tr><td>eine Zahlung annehmen oder Guthaben hinterlegen</td><td>Getränke → Mitglied abrechnen</td></tr><tr><td>viele Mitglieder auf einmal belasten</td><td>Getränke → Massenverbuchung</td></tr><tr><td>den Bestand ansehen</td><td>Getränkelager → Bestand</td></tr><tr><td>Sorten, Kistengröße und Preise pflegen</td><td>Getränkelager → Sorten</td></tr><tr><td>eine Spende einbuchen</td><td>Getränkelager → Spende einbuchen</td></tr><tr><td>eine Bestellung planen</td><td>Getränkelager → Bestellung planen</td></tr><tr><td>eine Lieferung mit Rechnung eintragen</td><td>Getränkelager → Getränkeeinkauf eintragen (oder aus der Bestellung heraus)</td></tr><tr><td>Rechnungen ablegen und nachsehen</td><td>Getränkelager → Rechnungen</td></tr><tr><td>Verbrauch, Verlust oder Zählung erfassen</td><td>Getränkelager → Entnahme bzw. Inventur</td></tr><tr><td>Bargeld zählen</td><td>Getränke → Kasse</td></tr><tr><td>Verkaufspreise ändern</td><td>Getränke → Artikel</td></tr><tr><td>eine vergessene PIN löschen</td><td>Getränke → Getränke-PINs</td></tr><tr><td>Umsatz und Verbrauch auswerten</td><td>Getränke → Auswertung</td></tr></tbody></table></div>
<h3 id="getraenke-und-abrechnung-zusammenspiel">So hängt alles zusammen</h3>
<ul><li><strong>Artikel</strong> bestimmen, was etwas kostet, zum Beispiel „Getränk“ oder „Einsatzgetränk“ (0 €).</li><li><strong>Sorten</strong> beschreiben, was im Regal steht, zum Beispiel Cola oder Wasser, mit Bestand, Einkaufspreis und Pfand.</li><li>Jede Sorte verweist auf einen Artikel. Wird sie getrunken, sinkt der Bestand und das Konto wird mit dem Preis des Artikels belastet.</li><li>Mengen geben Sie als Kisten und Flaschen an; gerechnet wird in Flaschen.</li></ul>
<h3 id="getraenke-und-abrechnung-einrichten">Einmalig einrichten</h3>
<h4 id="getraenke-und-abrechnung-artikel">Artikel und Preise</h4>
<ol><li><strong>Getränke → Artikel</strong> öffnen und <strong>Artikel anlegen</strong> wählen oder eine Zeile anklicken.</li><li>Name, Klasse, Art der Buchung und Standardpreis eintragen. Ohne Preis wird der Betrag beim Buchen abgefragt. Auf Wunsch lässt sich ein Gültigkeitszeitraum angeben.</li><li><strong>Speichern</strong>. Nicht mehr benötigte Artikel setzen Sie auf inaktiv.</li></ol>
<h4 id="getraenke-und-abrechnung-sorten">Sorten anlegen</h4>
<ol><li>Im <strong>Getränkelager</strong> den Reiter <strong>Sorten</strong> öffnen und <strong>Sorte anlegen</strong> wählen.</li><li>Name, Inhalt (zum Beispiel 0,5 l), Flaschen je Kiste (1 = Einzelstück), Mindestbestand, Einkaufspreis und Pfand je Kiste eintragen.</li><li>Unter <strong>Buchung am Getränkemonitor</strong> den passenden Artikel wählen. Bleibt es bei „Standard“, wird der Preis des Artikels „Getränk“ berechnet, auch wenn die Sorte eigentlich mehr kostet.</li><li><strong>Speichern</strong>. Mit dem Schalter <strong>Eingeschaltet</strong> blenden Sie eine Sorte vom Monitor und aus dem Bestand aus. Löschen lässt sie sich nur, solange sie keine Buchungen hat.</li></ol>
<h4 id="getraenke-und-abrechnung-erster-bestand">Anfangsbestand und Anfangskasse</h4>
<ul><li>Den vorhandenen Vorrat erfassen Sie mit einer ersten <strong>Inventur</strong>.</li><li>Das vorhandene Bargeld erfassen Sie unter <strong>Kasse</strong> mit <strong>Bargeld zählen</strong>. Die erste Zählung setzt den Startbestand.</li></ul>
<h3 id="getraenke-und-abrechnung-konten">Buchen und abrechnen</h3>
<h4 id="getraenke-und-abrechnung-uebersicht">Die Übersicht</h4>
<p>Unter <strong>Getränke</strong> sehen Sie offene Forderungen, Guthaben, Kassenstand und die letzten Buchungen. Die Liste der Konten lässt sich nach Namen durchsuchen und auf <strong>nur Schulden</strong> oder <strong>nur Guthaben</strong> einschränken. Mit dem Geldknopf in einer Zeile rechnen Sie den offenen Betrag sofort ab und erhalten den Beleg.</p>
<h4 id="getraenke-und-abrechnung-buchen">Von Hand buchen</h4>
<p>Gebraucht, wenn jemand etwas genommen hat, ohne selbst zu buchen, oder für andere Artikel.</p>
<ol><li><strong>Buchen</strong> wählen.</li><li>Mitglied (Einsatz- oder Unterstützungsabteilung), Artikel, Menge und Datum angeben.</li><li>Den Einzelpreis leer lassen, dann gilt der Preis des Artikels.</li><li>Bei Getränken die <strong>Sorte</strong> wählen, damit die Flaschen auch aus dem Lager gebucht werden.</li><li>Die Vorschau prüfen und <strong>Buchen</strong>.</li></ol>
<h4 id="getraenke-und-abrechnung-mitglied-abrechnen">Mitglied abrechnen</h4>
<p>Die Seite für den Tresen: Sie zeigt offenen Betrag oder Guthaben, die offenen Buchungen und die früheren Abrechnungen.</p>
<ol><li><strong>Mitglied abrechnen</strong> öffnen und das Mitglied wählen.</li><li>Unter <strong>Erhalten</strong> den Betrag eintragen, den Sie bekommen haben, und <strong>Buchen</strong>. Genau passend ergibt eine Abrechnung mit Nummer, mehr wird Guthaben, weniger ist eine Teilzahlung.</li><li>Geld im Voraus nehmen Sie mit <strong>Guthaben hinterlegen</strong> an. Ein Guthaben lässt sich auch bar auszahlen und damit abschließen.</li></ol>
<p>Zu jeder Abrechnung gibt es einen Beleg zum Drucken. Ist der E-Mail-Versand eingeschaltet und eine Adresse hinterlegt, bekommt das Mitglied die Abrechnung per E-Mail.</p>
<h4 id="getraenke-und-abrechnung-zahlmeldungen">Gemeldete Zahlungen übernehmen</h4>
<p>Mitglieder können im Portal eine Bar- oder PayPal-Zahlung melden. Die Meldungen stehen oben unter <strong>Mitglied abrechnen</strong>, das Menü zeigt ihre Anzahl. Prüfen Sie den Geldeingang und wählen Sie <strong>Übernehmen</strong> oder lehnen Sie ab. Erst die Übernahme ändert das Konto. Eine Schnittstelle zu PayPal gibt es nicht.</p>
<h4 id="getraenke-und-abrechnung-sperren">Getränkezugang sperren</h4>
<p>Bei zu hohen offenen Kosten: Mitglied unter <strong>Mitglied abrechnen</strong> wählen, Grund eintragen und <strong>Sperren</strong>. Das Mitglied kann dann am Monitor nichts mehr auf sein Konto buchen; das kostenlose Einsatzgetränk bleibt möglich. Den Grund sieht es erst nach Eingabe der PIN und im Portal. <strong>Entsperren</strong> hebt die Sperre wieder auf.</p>
<h4 id="getraenke-und-abrechnung-massenverbuchung">Massenverbuchung</h4>
<p>Für Beiträge, Umlagen oder die Abrechnung einer Veranstaltung.</p>
<ol><li>Empfänger wählen: eine Abteilung oder die Teilnehmer eines Termins. Einzelne Personen lassen sich abwählen.</li><li>Artikel, Betrag je Stück, Menge und Datum angeben, bei Getränken auch die Sorte.</li><li><strong>Buchen</strong>. Jedes Mitglied bekommt eine eigene Buchung; ein Irrtum wird je Buchung einzeln storniert.</li></ol>
<h4 id="getraenke-und-abrechnung-storno">Falsch gebucht?</h4>
<p>In der Übersicht legt der Pfeilknopf an einer Buchung eine Gegenbuchung an. Gelöscht wird nichts, und eine dabei entnommene Flasche geht zurück ins Lager. Ist die Buchung schon abgerechnet, wird die Gegenbuchung mit der nächsten Abrechnung verrechnet. Zahlungen einer abgeschlossenen Abrechnung lassen sich nicht stornieren.</p>
<h3 id="getraenke-und-abrechnung-gemeinsam">Gemeinsame Abrechnung zweier Einheiten</h3>
<p>Zwei Einheiten an einem Standort können ihre Getränke über eine der beiden abrechnen. Die Zuordnung richtet der Betreiber ein.</p>
<ul><li><strong>Die abrechnende Einheit</strong> führt die Mitglieder beider Einheiten am Getränkemonitor, in der Getränkekasse und in der Auswertung. Von ihr kommen Preise, Lager, PINs, Sperren, Freigetränk-Regeln, E-Mails und PDFs.</li><li><strong>Die angeschlossene Einheit</strong> sieht in der Verwaltung und auf ihrem Getränkemonitor nur den Hinweis „Abrechnung über Einheit …“.</li><li><strong>Mitglieder</strong> der Einsatz- und Unterstützungsabteilung buchen am Monitor der abrechnenden Einheit. Ihr Konto sehen sie weiter im Mitgliederportal unter <strong>Getränke</strong>.</li><li>Ein Einsatz einer der beiden Einheiten löst das kostenlose Einsatzgetränk aus.</li><li>Bei einer Überstellung zwischen den beiden Einheiten wandert das Getränkekonto mit der ganzen Historie mit.</li></ul>
<h3 id="getraenke-und-abrechnung-lager">Getränkelager</h3>
<p>Der Reiter <strong>Bestand</strong> zeigt je Sorte den Vorrat, davon gespendete Flaschen, den Mindestbestand, den Verbrauch der letzten 30 Tage und die letzte Buchung. Der Status sagt, was zu tun ist:</p>
<div class="table-responsive"><table class="table anleitung-tabelle"><thead><tr><th>Status</th><th>Bedeutung</th></tr></thead><tbody><tr><td>ok</td><td>genug da</td></tr><tr><td>nachbestellen</td><td>unter dem Mindestbestand</td></tr><tr><td>leer</td><td>nichts mehr da</td></tr></tbody></table></div>
<p>Das Menü zählt die Sorten, die nachbestellt werden müssen oder leer sind.</p>
<h4 id="getraenke-und-abrechnung-hinweise">Hinweise am Monitor und im Portal</h4>
<div class="table-responsive"><table class="table anleitung-tabelle"><thead><tr><th>Hinweis an der Sorte</th><th>Wann er erscheint</th></tr></thead><tbody><tr><td>leer</td><td>kein Bestand mehr</td></tr><tr><td>Fast aufgebraucht</td><td>noch 1 bis 4 Flaschen</td></tr><tr><td>Neues ist bereits unterwegs</td><td>weniger als 10 Flaschen oder leer, und die Sorte ist bestellt</td></tr></tbody></table></div>
<h3 id="getraenke-und-abrechnung-spenden">Getränkespenden</h3>
<p>Spendiert ein Kamerad etwas, etwa zum Geburtstag oder zur bestandenen Prüfung, buchen Sie die Flaschen als Spende. Sie kommen ins Lager, ohne dass Geld fließt.</p>
<h4 id="getraenke-und-abrechnung-spende-einbuchen">Spende einbuchen</h4>
<ol><li>Im <strong>Getränkelager</strong> oben <strong>Spende einbuchen</strong> wählen.</li><li>Datum und <strong>Von wem / Anlass</strong> eintragen, zum Beispiel „Max Mustermann, Geburtstag“.</li><li>Bei jeder gespendeten Sorte Kisten und/oder Flaschen angeben.</li><li><strong>Spende einbuchen</strong>.</li></ol>
<h4 id="getraenke-und-abrechnung-spende-verbrauch">Was danach passiert</h4>
<ul><li>Am Getränkemonitor und im Portal wird von einer Sorte zuerst die Spende verbraucht. Die Kachel zeigt „Spende · kostenlos“, auf dem Konto steht eine „Spende“ zu 0 €.</li><li>Auch das Einsatzgetränk nimmt die Flasche aus dem Spendenbestand.</li><li>Ist die Spende aufgebraucht, gilt wieder der normale Preis.</li><li>Das Pfand für die leeren Spendenflaschen kommt beim nächsten Einkauf über die Pfandrückgabe in die Kasse.</li></ul>
<p>Der Reiter <strong>Spenden</strong> listet alle Spenden mit Datum, Anlass, Sorten, Flaschenzahl und ungefährem Wert, also dem, was die Ware im Einkauf gekostet hätte. Auch die Auswertung weist Spenden gesondert aus.</p>
<h3 id="getraenke-und-abrechnung-bestellungen">Bestellung planen</h3>
<p>Mit der Bestellplanung stellen Sie zusammen, was nachgekauft werden soll, und sehen vorher, was es kostet. Die Bestellung wird nicht automatisch an einen Händler verschickt; Sie drucken sie aus oder geben sie selbst weiter.</p>
<h4 id="getraenke-und-abrechnung-bestellung-anlegen">Bestellung anlegen</h4>
<ol><li>Im <strong>Bestand</strong> nachsehen, welche Sorten auf „nachbestellen“ oder „leer“ stehen.</li><li>Im <strong>Getränkelager</strong> oben <strong>Bestellung planen</strong> wählen. Alle Bestellungen finden Sie später im Reiter <strong>Bestellungen</strong>.</li><li>Bei jeder Sorte Kisten und Flaschen eintragen. Daneben stehen Bestand, Mindestbestand, Einkaufspreis und Pfand. Ware, Pfand und geplante Kosten werden beim Tippen mitgerechnet.</li><li>Unter <strong>Bemerkung</strong> zum Beispiel Lieferant, Anlass oder Wunschtermin notieren und <strong>Speichern</strong>.</li><li>Mit <strong>Drucken</strong> öffnet sich die Vorschau, aus der Sie drucken oder als PDF speichern.</li><li>Ist die Bestellung aufgegeben, <strong>Als bestellt markieren</strong>.</li></ol>
<h4 id="getraenke-und-abrechnung-bestellung-status">Die Stände einer Bestellung</h4>
<div class="table-responsive"><table class="table anleitung-tabelle"><thead><tr><th>Stand</th><th>Bedeutung</th><th>Möglich</th></tr></thead><tbody><tr><td>geplant</td><td>zusammengestellt, noch nicht aufgegeben</td><td>bearbeiten, als bestellt markieren, verwerfen, in den Einkauf übernehmen</td></tr><tr><td>bestellt</td><td>aufgegeben, Ware unterwegs</td><td>bearbeiten, zurück auf „geplant“, verwerfen, in den Einkauf übernehmen</td></tr><tr><td>geliefert</td><td>als Einkauf gebucht</td><td>ansehen, Lieferung öffnen</td></tr><tr><td>verworfen</td><td>wird nicht bestellt</td><td>endgültig löschen</td></tr></tbody></table></div>
<p>Solange eine Bestellung „bestellt“ ist, zeigen Getränkemonitor und Mitgliederportal bei ihren Sorten mit weniger als 10 Flaschen (auch bei leeren) „Neues ist bereits unterwegs“.</p>
<h4 id="getraenke-und-abrechnung-bestellung-und-lieferung">Ware ist da: in den Einkauf übernehmen</h4>
<ol><li>Die Bestellung öffnen und <strong>Ware ist da – in den Einkauf übernehmen</strong> wählen. Die Mengen sind vorbelegt.</li><li>Mit der Lieferung abgleichen und bei Bedarf Mengen, Preise, Rabatt und Pfandrückgabe anpassen.</li><li><strong>Eintragen</strong>. Erst jetzt wird gebucht und die Bestellung gilt als geliefert.</li></ol>
<h3 id="getraenke-und-abrechnung-einkauf">Getränkeeinkauf und Rechnungen</h3>
<h4 id="getraenke-und-abrechnung-einkauf-eintragen">Einkauf eintragen</h4>
<p>Auch ohne vorherige Bestellung tragen Sie eine Lieferung direkt ein.</p>
<ol><li>Im <strong>Getränkelager</strong> oben <strong>Getränkeeinkauf eintragen</strong> wählen.</li><li>Kisten und Flaschen je Sorte angeben. Ein geänderter Preis lässt sich direkt hier speichern und gilt dann dauerhaft für die Sorte.</li><li>Falls nötig Rabatt auf die Ware und die Pfandrückgabe für Leergut eintragen. Wird nur Leergut zurückgegeben, bleiben die Sorten leer.</li><li>Angeben, wie bezahlt wurde: <strong>aus der Getränkekasse</strong> oder <strong>von einem Mitglied ausgelegt</strong>. Im zweiten Fall wird dem Mitglied der Betrag gutgeschrieben.</li><li>Die Originalrechnung anhängen (optional) und <strong>Eintragen</strong>. Der Bestand steigt, die Kasse wird angepasst.</li></ol>
<h4 id="getraenke-und-abrechnung-rechnungen">Rechnungen ablegen</h4>
<p>Der Reiter <strong>Rechnungen</strong> zeigt alle Lieferungen und markiert die ohne Beleg mit „fehlt“. Ein Klick auf eine Zeile öffnet die Lieferung mit Posten, Betrag und Rechnung. Dort laden Sie PDF oder Foto (bis 15 MB) nach, mit Rechnungsnummer und Lieferant. Über <strong>Drucken</strong> erhalten Sie einen Beleg für die Kassenprüfung.</p>
<h3 id="getraenke-und-abrechnung-inventur-und-korrekturen">Entnahme, Inventur und Korrekturen</h3>
<h4 id="getraenke-und-abrechnung-entnahme">Entnahme oder Verlust</h4>
<p>Unter <strong>Entnahme</strong> buchen Sie, was ohne Personenkonto aus dem Lager geht: <strong>Verbrauch / Kühlschrank</strong> oder <strong>Verlust</strong> (Bruch, abgelaufen), mit Datum und Bemerkung. Das Bargeld ändert sich nicht; der Wert wird zum Einkaufspreis inklusive Pfand festgehalten.</p>
<h4 id="getraenke-und-abrechnung-inventur">Inventur</h4>
<ol><li>Reiter <strong>Inventur</strong> öffnen.</li><li>Den gezählten Bestand je Sorte eintragen, für eine leere Sorte „0“. Nicht gezählte Zeilen leer lassen, sie bleiben unverändert.</li><li>Speichern. Die Differenz zum gebuchten Bestand wird als Inventurbuchung festgehalten.</li></ol>
<p>Ein Fehlbestand wird zuerst von den gespendeten Flaschen abgezogen und kostet nichts. Nur der Rest wird als Verlust gebucht.</p>
<h4 id="getraenke-und-abrechnung-verlauf">Verlauf und Storno</h4>
<p>Der Reiter <strong>Verlauf</strong> zeigt jede Bewegung mit Menge, Bemerkung und Bearbeiter. <strong>Einkaufswert inkl. Pfand</strong> und <strong>Verkauf</strong> (der auf ein Konto gebuchte Betrag, sonst „–“) stehen getrennt nebeneinander. Von Hand gebuchte Entnahmen, Verluste und Inventuren lassen sich dort stornieren. Gelöscht wird nichts, es entsteht eine Gegenbuchung. Buchungen auf Personenkonten stornieren Sie in der Getränkekasse.</p>
<h3 id="getraenke-und-abrechnung-kasse">Kasse</h3>
<p>Die Seite <strong>Kasse</strong> zeigt den rechnerischen Bargeldbestand mit seinem Verlauf, den Wert des Lagerbestands, das Pfand, die bezahlten Lieferungen sowie Verbrauchs- und Verlustwerte. Lieferungen, Zahlungen der Mitglieder und Auszahlungen wirken sofort.</p>
<ol><li>Zum Prüfen <strong>Bargeld zählen</strong> wählen.</li><li>Gezählten Betrag, Datum und bei Bedarf eine Bemerkung eintragen.</li><li><strong>Zählung speichern</strong>. Eine Abweichung wird als Korrektur gebucht.</li></ol>
<h3 id="getraenke-und-abrechnung-monitor-und-mails">Monitor, PINs und Einstellungen</h3>
<ul><li><strong>Selbst buchen</strong> können Mitglieder am <a href="#monitore-4-getraenk-buchen">Getränkemonitor</a> (Rückgängig bis 3 Minuten) und im <a href="#mitgliederportal-getraenk-buchen">Mitgliederportal</a> (20 Sekunden).</li><li><strong>PINs</strong> legt jedes Mitglied selbst fest. Nach 5 Fehlversuchen ist die Eingabe 15 Minuten gesperrt. Unter <strong>Getränke-PINs</strong> lässt sich eine PIN löschen, danach wird am Monitor eine neue angelegt.</li><li><strong>Einsatzgetränk:</strong> In den Einstellungen legen Sie fest, wie lange nach dem Alarm ein Einsatz gilt und ob dann das erste Getränk je Mitglied, jedes oder keines kostenlos ist.</li><li><strong>Zahlungsinformationen:</strong> Barzahlung, PayPal und ein Hinweistext erscheinen im Portal beim Getränkekonto.</li><li><strong>Getränkewarte:</strong> Bis zu zwei Personen erhalten am Monatsersten per E-Mail Konten, Kassen- und Lagerstand; Mitglieder mit offenem Betrag bekommen ihren Stand.</li></ul>
<h3 id="getraenke-und-abrechnung-auswertung">Auswertung</h3>
<p>Unter <strong>Auswertung</strong> sehen Sie verkaufte Artikel nach Stückzahl und Betrag, Umsatz je Monat, Trinkzeiten, Getränke je Veranstaltung, Einkauf gegen Verkauf, Konsum je Mitglied sowie Spenden und Verluste.</p>
<p class="anleitung-zurueck"><a href="#inhalt"><i class="bi bi-arrow-up"></i> Zum Inhaltsverzeichnis</a></p>
</section>
<section id="karte-hydranten-und-objekte">
<h2>9. Karte, Hydranten und Objekte</h2>
<p>Hier pflegen Sie, was die Mannschaft im Einsatz über die Umgebung wissen muss: Löschwasser, besondere Gebäude und das Straßenverzeichnis. Sie finden alles im Menü unter <strong>Karte &amp; Hydranten</strong>.</p>
<h3 id="karte-hydranten-und-objekte-auf-einen-blick">Auf einen Blick</h3>
<p>Ein Klick in der Spalte „Weg“ springt zur ausführlichen Beschreibung.</p>
<div class="table-responsive"><table class="table anleitung-tabelle"><thead><tr><th>Ich möchte …</th><th>Weg</th></tr></thead><tbody><tr><td>Hydranten und Objekte auf der Karte sehen</td><td><a href="#karte-hydranten-und-objekte-einsatzkarte">Karte &amp; Hydranten</a></td></tr><tr><td>einen Hydranten suchen, anlegen oder drucken</td><td><a href="#karte-hydranten-und-objekte-hydranten">Hydranten</a></td></tr><tr><td>Gefährdungen und Anfahrt nachschlagen</td><td><a href="#karte-hydranten-und-objekte-objekte">Objekte</a></td></tr><tr><td>Straßen pflegen</td><td><a href="#karte-hydranten-und-objekte-strassen">Straßen</a></td></tr><tr><td>Listen vom Amt oder Versorger einlesen</td><td><a href="#karte-hydranten-und-objekte-import">Import</a></td></tr><tr><td>mit Nachbarn zusammenarbeiten</td><td><a href="#karte-hydranten-und-objekte-gemeinschaft">Gemeinschaft</a></td></tr></tbody></table></div>
<h3 id="karte-hydranten-und-objekte-einrichten">Einmalig einrichten: Lage der Einheit</h3>
<p>Die Karte braucht den Standort Ihres Gerätehauses. Ein Administrator setzt ihn unter <strong>Einstellungen → Lage der Einheit</strong>: entweder <strong>Aus Adresse ermitteln</strong> oder den Pin in die Karte klicken beziehungsweise ziehen, dann <strong>Speichern</strong>.</p>
<h3 id="karte-hydranten-und-objekte-einsatzkarte">Einsatzkarte</h3>
<ul><li>Zeigt Hydranten, Objekte und das Gerätehaus.</li><li>Oben filtern Sie nach <strong>Art</strong> des Hydranten und nach <strong>Straße</strong>.</li><li>Ist DIVERA 24/7 angebunden und liefert Fahrzeugpositionen, erscheinen auch die Fahrzeuge; die Ziffer ist der FMS-Status. Ein Schalter blendet sie aus.</li><li>Das Kartenbild stammt von OpenStreetMap und braucht eine Internetverbindung.</li></ul>
<h3 id="karte-hydranten-und-objekte-hydranten">Hydranten</h3>
<p>Das Verzeichnis lässt sich nach Straße, Hausnummer und Art durchsuchen. Lange Ergebnislisten werden auf 500 Zeilen begrenzt; grenzen Sie dann weiter ein.</p>
<h4 id="karte-hydranten-und-objekte-hydrant-anlegen">Hydrant anlegen oder ändern</h4>
<ol><li><strong>Hydrant anlegen</strong> wählen oder einen vorhandenen Hydranten öffnen.</li><li><strong>Straße</strong> und <strong>Art</strong> sind Pflicht. Fehlt die Straße in der Auswahl, legen Sie sie zuerst unter <a href="#karte-hydranten-und-objekte-strassen">Straßen</a> an.</li><li>Möglichst Hausnummer, Nennweite in Millimetern und Koordinaten ergänzen. Koordinaten dezimal eingeben, so wie eine Karten-App sie ausgibt.</li><li><strong>Speichern</strong>. Ohne Koordinaten erscheint der Hydrant nicht auf der Karte.</li></ol>
<p>Die Liste lässt sich auch drucken, auf Wunsch nur für eine Straße.</p>
<h3 id="karte-hydranten-und-objekte-objekte">Objekte</h3>
<p>Ein Objekt ist ein Gebäude oder Ort, über den man im Einsatz Bescheid wissen sollte, etwa Schule, Pflegeheim oder Betrieb.</p>
<ol><li><strong>Objekt anlegen</strong> wählen oder ein Objekt öffnen. Die Suche findet Name, Objektnummer und Straße.</li><li>Bezeichnung, Objektnummer, Anschrift und Koordinaten eintragen.</li><li>Unter <strong>Gefährdungen</strong> steht, worauf sofort zu achten ist. Der Text erscheint rot oben auf der Objektseite.</li><li>Die Anfahrt beschreiben, eine Zeile je Abschnitt.</li><li>Ansprechpartner, Bewohner, Personal, Öffnungszeiten und Ausrückebereich ergänzen.</li><li><strong>Speichern</strong>.</li></ol>
<p>Auf der Objektseite ordnen Sie Hydranten fest zu. Dazu schlägt das FMS die Hydranten im Umkreis von 500 Metern mit ihrer Entfernung vor, sofern Koordinaten vorhanden sind.</p>
<h3 id="karte-hydranten-und-objekte-strassen">Straßen</h3>
<p>Das Straßenverzeichnis ist die Grundlage für Hydranten, Objekte und die Auswertung nach Stadtteilen. Je Straße pflegen Sie Name, PLZ und Ort, einen Hinweis und wahlweise Koordinaten. Die Liste zeigt, wie viele Hydranten und Objekte an einer Straße hängen. Eine Straße mit Hydranten lässt sich nicht löschen.</p>
<h3 id="karte-hydranten-und-objekte-import">Daten importieren</h3>
<p>Straßen und Hydranten müssen Sie nicht abtippen, wenn Stadt oder Wasserversorger eine Tabelle liefern.</p>
<ol><li>Die Tabelle als CSV-Datei mit Kopfzeile speichern, getrennt durch Semikolon oder Komma.</li><li>Unter <strong>Import</strong> wählen, ob Sie Straßen oder Hydranten einlesen.</li><li>Die Datei wählen oder den Inhalt einfügen.</li><li>Die Spalten werden an ihrer Überschrift erkannt, die Reihenfolge ist egal. Vorschau und Ergebnis prüfen.</li></ol>
<div class="table-responsive"><table class="table anleitung-tabelle"><thead><tr><th>Liste</th><th>Pflichtspalte</th><th>Weitere Spalten</th></tr></thead><tbody><tr><td>Straßen</td><td>Name oder Straße</td><td>PLZ, Breitengrad, Längengrad</td></tr><tr><td>Hydranten</td><td>Straße</td><td>Hausnummer, Art (oder Typ), Nennweite (oder DN), Breitengrad, Längengrad</td></tr></tbody></table></div>
<p>Straßen, die beim Hydranten-Import noch fehlen, werden mit angelegt.</p>
<h3 id="karte-hydranten-und-objekte-gemeinschaft">Gemeinschaft mit Nachbareinheiten</h3>
<p>Einheiten im selben Gebiet können Straßen, Hydranten und Objekte gemeinsam pflegen. Anfragen, Freigeben und Abgleich dürfen nur Administratoren.</p>
<ol><li><strong>Gemeinschaft</strong> öffnen. Sie sehen ohne Namen, wie viele Daten in Ihrer Nähe vorhanden sind.</li><li><strong>Zugriff anfragen</strong>. Die angefragte Gemeinschaft erfährt, wer fragt, und wird per E-Mail benachrichtigt.</li><li>Sie gibt frei oder lehnt ab. Eine offene Anfrage können Sie zurückziehen.</li><li>Nach der Freigabe gleichen Sie doppelte Einträge ab: den der Gemeinschaft oder den eigenen behalten.</li><li><strong>Abgleich abschließen und beitreten</strong>. Danach arbeiten alle auf demselben Bestand.</li></ol>
<p><strong>Wichtig:</strong> Im gemeinsamen Bestand sind auch Ansprechpartner und Bewohner der Objekte für die beteiligten Einheiten sichtbar.</p>
<p class="anleitung-zurueck"><a href="#inhalt"><i class="bi bi-arrow-up"></i> Zum Inhaltsverzeichnis</a></p>
</section>
<section id="dokumente-und-e-mail">
<h2>10. Dokumente und E-Mail</h2>
<p>Unter <strong>Dokumente</strong> liegt das Schriftgut der Einheit, unter <strong>E-Mail</strong> verschicken Sie Nachrichten an Mitglieder.</p>
<h3 id="dokumente-und-e-mail-auf-einen-blick">Auf einen Blick</h3>
<p>Ein Klick in der Spalte „Weg“ springt zur ausführlichen Beschreibung.</p>
<div class="table-responsive"><table class="table anleitung-tabelle"><thead><tr><th>Ich möchte …</th><th>Weg</th></tr></thead><tbody><tr><td>ein Protokoll schreiben</td><td><a href="#dokumente-und-e-mail-protokolle">Dokumente → Protokolle</a></td></tr><tr><td>alle Protokolle eines Jahres ausgeben</td><td><a href="#dokumente-und-e-mail-export">Dokumente → Protokolle → Export</a></td></tr><tr><td>einen Brief schreiben</td><td><a href="#dokumente-und-e-mail-berichte-briefe">Dokumente → Briefe</a></td></tr><tr><td>den Jahresbericht ausgeben</td><td><a href="#statistik-jahresbericht-erstellen">Dokumente → Jahresbericht</a></td></tr><tr><td>Ausbildung, Einsätze und Termine als Text zusammenstellen</td><td><a href="#dokumente-und-e-mail-newsletter">Dokumente → Newsletter</a></td></tr><tr><td>eine E-Mail oder Einladung senden</td><td><a href="#dokumente-und-e-mail-neue-nachricht">E-Mail → Neue Nachricht</a></td></tr><tr><td>nachsehen, was verschickt wurde</td><td><a href="#dokumente-und-e-mail-postausgang">E-Mail → Postausgang</a></td></tr><tr><td>Adressen prüfen</td><td><a href="#dokumente-und-e-mail-adressbuch">E-Mail → Adressbuch</a></td></tr><tr><td>Texte der automatischen Mails anpassen</td><td><a href="#dokumente-und-e-mail-vorlagen">E-Mail → E-Mail Vorlagen und Signatur</a></td></tr></tbody></table></div>
<h3 id="dokumente-und-e-mail-protokolle">Protokolle</h3>
<ol><li>Unter <strong>Dokumente</strong> den Reiter für Protokolle wählen und ein neues anlegen.</li><li>Titel, Text, Jahr, Datum und Abteilung eintragen.</li><li>Bei Bedarf den <strong>Termin</strong> wählen, zu dem das Protokoll gehört.</li><li><strong>Speichern</strong>. In der Liste öffnen Sie es wieder oder zeigen die Druckvorschau an; dort drucken Sie oder speichern als PDF.</li></ol>
<h3 id="dokumente-und-e-mail-export">Protokolle eines Jahres exportieren</h3>
<ol><li>In der Protokollliste auf <strong>Export</strong> klicken.</li><li>Jahr wählen und die Terminkategorien ankreuzen.</li><li><strong>Vorschau</strong> ansehen, dann drucken oder als PDF speichern.</li></ol>
<h3 id="dokumente-und-e-mail-berichte-briefe">Briefe und Jahresbericht</h3>
<ul><li><strong>Briefe:</strong> Titel, Text, Jahr, Abteilung und ein Empfängerfeld, ein Name je Zeile. In der Liste filtern Sie nach Jahr und geben sie über die Druckvorschau aus.</li><li><strong>Jahresbericht:</strong> Der Reiter daneben liefert die <a href="#statistik-jahresbericht-erstellen">Zahlen eines Jahres</a> für die Versammlung.</li></ul>
<h3 id="dokumente-und-e-mail-newsletter">Newsletter zusammenstellen</h3>
<ol><li><strong>Newsletter</strong> öffnen und den <strong>Dienst</strong> wählen. Sein Datum ist der Bezugspunkt.</li><li>Festlegen, wie weit Einsätze zurückliegen und Termine und Brandsicherheitswachen voraus liegen sollen.</li><li>Auf Wunsch den Ausbildungsinhalt aufnehmen, Teilnehmer an Wachen namentlich nennen und Kategorien als „Optionale Termine“ gesondert aufführen.</li><li><strong>Kopieren</strong> und in Ihr Versandsystem einfügen. Im FMS wird nichts gespeichert.</li></ol>
<h3 id="dokumente-und-e-mail-neue-nachricht">E-Mail: neue Nachricht</h3>
<p>Versenden dürfen nur Administratoren. Der E-Mail-Versand muss in den Einstellungen eingeschaltet sein.</p>
<ol><li>Empfänger unter <strong>An</strong>, <strong>Kopie</strong> oder <strong>Blindkopie</strong> eintragen, mehrere durch Komma oder Zeilenumbruch getrennt.</li><li>Oder rechts Mitglieder aus dem Adressbuch ankreuzen, auf Wunsch je Abteilung. Sie landen in der Blindkopie, so sieht niemand die Adressen der anderen.</li><li>Für eine Einladung den Termin wählen und den vorbereiteten Text übernehmen.</li><li>Betreff und Text schreiben, Anhänge wählen (höchstens 10 MB je Datei, 20 MB zusammen; Programmdateien sind gesperrt).</li><li>Bei Bedarf <strong>Antwort an</strong> setzen und <strong>Senden</strong>.</li></ol>
<h3 id="dokumente-und-e-mail-postausgang">Postausgang</h3>
<p>Alle Nachrichten, die neueste zuerst, mit Empfängern, Text und Anhängen zum Herunterladen. Ist der Versand abgeschaltet, werden Nachrichten hier nur abgelegt und nicht verschickt.</p>
<h3 id="dokumente-und-e-mail-adressbuch">Adressbuch</h3>
<p>Mitglieder mit E-Mail-Adresse, mit Abteilung, erster und zweiter Adresse. Die Daten pflegen Sie in der Mitgliederakte. Wer dort für E-Mails gesperrt ist, lässt sich nicht als Empfänger wählen.</p>
<h3 id="dokumente-und-e-mail-vorlagen">E-Mail Vorlagen und Signatur</h3>
<ul><li><strong>E-Mail Vorlagen:</strong> die Einleitungen der automatischen Mails, getrennt nach Getränke und Brandsicherheitswachen. Platzhalter wie Vorname oder Kontostand fügen Sie per Klick ein. Ein leeres Feld bedeutet Standardtext.</li><li><strong>Signatur:</strong> wird unter jede versandte Nachricht gesetzt.</li></ul>
<p class="anleitung-zurueck"><a href="#inhalt"><i class="bi bi-arrow-up"></i> Zum Inhaltsverzeichnis</a></p>
</section>
<section id="statistik">
<h2>11. Statistik</h2>
<p>Die meisten Auswertungen stehen unter <strong>Statistik</strong> und lassen sich nach Jahr betrachten.</p>
<h3 id="statistik-auf-einen-blick">Auf einen Blick</h3>
<div class="table-responsive"><table class="table anleitung-tabelle"><thead><tr><th>Auswertung</th><th>Was Sie sehen</th></tr></thead><tbody><tr><td>Einsätze</td><td>je Monat, Wochentag und Tageszeit; nach Art, Stichwort und Stadtteil; Fahrzeug- und Kräftebeteiligung; Mannstunden und Ausrückezeiten</td></tr><tr><td>Brandsicherheitswachen</td><td>Mannstunden je Monat, Wochentage, Orte, Beteiligung je Mitglied</td></tr><tr><td>Dienste &amp; Termine</td><td>Termine je Kategorie und Abteilung, Wochentage, Mannstunden, Beteiligung</td></tr><tr><td>Atemschutz</td><td>Einträge je Träger, Geräteart, Verlauf; getrennt nach Einsatz, Übung und Strecke</td></tr><tr><td>Beteiligung je Mitglied</td><td>Dienstabende, Einsätze, Wachen und Sonstige; je Person auch je Monat und für fünf Jahre</td></tr><tr><td>Mitglieder</td><td>Stärke je Abteilung, Altersaufbau, Dienstgrade, Durchschnittsalter</td></tr><tr><td>Ausbildung</td><td>Inhalte, Ausbilder, Teilnahmen je Mitglied und Jahr, Lehrgänge</td></tr><tr><td>Getränke</td><td>verkaufte Artikel, Umsatz, Verbrauchszeiten, Einkauf gegen Verkauf, Konsum je Mitglied, Spenden und Verluste</td></tr><tr><td>Mitgliederportal: Nutzung</td><td>aktive Mitglieder, genutzte Bereiche, Anmeldungen; ohne Namen</td></tr><tr><td>Mitgliederportal: Änderungsanträge</td><td>Eingang, Entscheidung und Durchlaufzeit</td></tr><tr><td>Externe Apps</td><td>Anmeldungen je App, Tag und Monat; nur sichtbar, wenn eine App angebunden ist</td></tr><tr><td>Fahrzeugbelegung</td><td>wer bei welchem Termin auf welchem Platz saß</td></tr></tbody></table></div>
<p>Die <strong>Anwesenheit</strong> an Einsätzen und Diensten samt Entschuldigungen finden Sie unter <strong>Mitglieder → Anwesenheit</strong>.</p>
<h3 id="statistik-schritt-fuer-schritt">Schritt für Schritt</h3>
<h4 id="statistik-beteiligung-einer-person-pruefen">Beteiligung einer Person prüfen</h4>
<ol><li><strong>Statistik → Beteiligung je Mitglied</strong>.</li><li>Jahr und Gruppe wählen.</li><li>Das Mitglied anklicken.</li></ol>
<h4 id="statistik-drucken">Auswertung drucken</h4>
<ol><li>Die Auswertung öffnen und Jahr und Filter wählen.</li><li><strong>Drucken</strong> wählen, bei <strong>Beteiligung je Mitglied</strong> und <strong>Anwesenheit</strong> <strong>Mit Grafiken drucken</strong>. <strong>Liste drucken</strong> gibt dort nur die Liste aus.</li><li>In der A4-Vorschau mit Grafiken und den gewählten Filtern drucken oder als PDF speichern.</li></ol>
<h4 id="statistik-jahresbericht-erstellen">Jahresbericht erstellen</h4>
<ol><li><strong>Dokumente → Jahresbericht</strong>.</li><li>Das Jahr wählen.</li><li><strong>Drucken / als PDF speichern</strong>.</li></ol>
<p class="anleitung-zurueck"><a href="#inhalt"><i class="bi bi-arrow-up"></i> Zum Inhaltsverzeichnis</a></p>
</section>
<section id="monitore">
<h2>12. Monitore</h2>
<h3 id="monitore-auf-einen-blick">Auf einen Blick</h3>
<div class="table-responsive"><table class="table anleitung-tabelle"><thead><tr><th>Monitor</th><th>Zeigt</th><th>Adresse</th></tr></thead><tbody><tr><td>Einsatzmonitor (Terminanzeige)</td><td>Termine, letzter Einsatz, Uhr, Warnungen und mehr</td><td>einsatzmonitor<wbr>.feuerwehr<wbr>management<wbr>system.de</td></tr><tr><td>Getränkemonitor</td><td>Getränke selbst buchen</td><td>getraenkemonitor<wbr>.feuerwehr<wbr>management<wbr>system.de</td></tr></tbody></table></div>
<p>An den Monitoren meldet sich nur der passende <strong>Systembenutzer</strong> an. Persönliche Konten funktionieren dort nicht, auch nicht die eines Administrators.</p>
<h3 id="monitore-1-systembenutzer-anlegen">1. Systembenutzer anlegen</h3>
<p>Unter <strong>Benutzer</strong> finden Sie unten den Abschnitt <strong>Systembenutzer</strong>, je einen für Einsatz- und Getränkemonitor.</p>
<h4 id="monitore-variante-a-dummy-nutzer-am-schnellsten">Variante A: Dummy-Nutzer (am schnellsten)</h4>
<ol><li>Beim gewünschten Monitor auf den <strong>Zauberstab</strong> klicken.</li><li>Das FMS erzeugt eine Dummy-E-Mail-Adresse und ein Passwort.</li><li>Beides sofort notieren. Das Passwort wird nicht noch einmal angezeigt.</li></ol>
<h4 id="monitore-variante-b-eigene-zugangsdaten">Variante B: eigene Zugangsdaten</h4>
<ol><li>Beim Monitor auf den <strong>Stift</strong> klicken.</li><li>E-Mail-Adresse eintragen und das Passwort zweimal eingeben.</li><li><strong>Speichern</strong>.</li></ol>
<h3 id="monitore-2-bildschirm-anmelden">2. Bildschirm anmelden</h3>
<h4 id="monitore-direkt-am-geraet">Direkt am Gerät</h4>
<ol><li>Die Adresse des Monitors im Browser öffnen.</li><li>E-Mail-Adresse und Passwort des Systembenutzers eingeben.</li><li>Einen Gerätenamen vergeben, zum Beispiel „Fahrzeughalle“, und anmelden.</li></ol>
<h4 id="monitore-ohne-tippen-per-einrichtungslink">Ohne Tippen, per Einrichtungslink</h4>
<ol><li><strong>Einstellungen → Monitore</strong> öffnen.</li><li>Monitor, Gerätename und Gültigkeit (1, 7 oder 30 Tage) wählen.</li><li><strong>Link erzeugen</strong> und <strong>Kopieren</strong>. Der Link wird nur jetzt angezeigt.</li><li>Den Link auf dem Bildschirm öffnen.</li></ol>
<h3 id="monitore-3-einsatzmonitor-konfigurieren">3. Monitor-Konfiguration</h3>
<p>Was die Einsatzmonitore anzeigen, stellen Sie unter <strong>Einstellungen → Monitor-Konfiguration</strong> ein. Ändern können das nur Administratoren.</p>
<h4 id="monitore-seiten">Seiten auswählen und sortieren</h4>
<ol><li>Oben den Reiter des gewünschten Monitors wählen.</li><li>Bei jeder Seite <strong>zeigen</strong> an- oder abwählen und die Dauer in Sekunden eintragen (5 bis 600).</li><li>Die Reihenfolge ändern Sie, indem Sie die Zeilen am Griff ziehen.</li><li><strong>Seiten speichern</strong> nicht vergessen.</li></ol>
<div class="table-responsive"><table class="table anleitung-tabelle"><thead><tr><th>Seite</th><th>Vorgabe in Sekunden</th><th>Hinweis</th></tr></thead><tbody><tr><td>Fahrzeugeinteilung Dienstabend</td><td>60</td><td>2 Stunden vor bis 2 Stunden nach dem Dienstabend, nur mit Einteilung</td></tr><tr><td>Feste Fahrzeugeinteilungen</td><td>60</td><td>je Einteilung mit „am Monitor“ eine Seite</td></tr><tr><td>Reservierungen</td><td>20</td><td>ab 2 Stunden vor Beginn bis zum Ende</td></tr><tr><td>Termine &amp; letzter Einsatz</td><td>30</td><td></td></tr><tr><td>Große Uhr</td><td>15</td><td></td></tr><tr><td>Unwetterwarnung</td><td>20</td><td>für die eingestellte DWD-Warnzelle, die Seite nennt sie</td></tr><tr><td>Karte Warnlage</td><td>15</td><td>Karte des DWD</td></tr><tr><td>Waldbrandgefahrenindex, Graslandfeuerindex</td><td>je 15</td><td>Karten des DWD für heute, morgen und übermorgen; auf Wunsch nur in bestimmten Monaten</td></tr><tr><td>Nachrichten</td><td>20</td><td>ARD (Tagesschau) oder ZDF (ZDFheute)</td></tr><tr><td>Nächste Ausbildungsdienste</td><td>20</td><td></td></tr><tr><td>Termine 2. Mitgliedergruppe</td><td>20</td><td>Gruppe wählen</td></tr><tr><td>Wetter (meteoblue)</td><td>20</td><td></td></tr><tr><td>Einsatzstatistik</td><td>20</td><td></td></tr><tr><td>RSS-Feed</td><td>20</td><td>https-Adresse eintragen</td></tr><tr><td>Baustellen</td><td>20</td><td>https-Adresse eintragen</td></tr><tr><td>Hintergrundbild</td><td>20</td><td>Bild hochladen</td></tr><tr><td>Bundesliga-Ergebnisse</td><td>20</td><td>1., 2. Bundesliga oder 3. Liga</td></tr></tbody></table></div>
<p>Seiten ohne Inhalt oder Quelle werden übersprungen. Ab markantem Wetter erscheint auf jeder Seite ein Warnbalken. Änderungen übernimmt der Bildschirm nach spätestens 5 Minuten. Unten links stehen Gerätename und Versionsnummer.</p>
<h4 id="monitore-allgemeine-einstellungen">Allgemeine Einstellungen</h4>
<p>Der Knopf <strong>Allgemeine Einstellungen</strong> führt zu Quellen und Hintergrundbild. Sie gelten für alle Monitore.</p>
<ul><li><strong>Deutscher Wetterdienst:</strong> Bei <strong>DWD-Warnzelle</strong> Stadt oder Kreis eintippen und den Vorschlag wählen. Ist die Suchliste nicht erreichbar, geben Sie die neunstellige Nummer ein.</li><li><strong>Waldbrand- und Graslandfeuerindex:</strong> Monat <strong>von</strong> und <strong>bis</strong> wählen, zum Beispiel März bis Oktober. Außerhalb des Zeitraums entfällt die Seite. Der Zeitraum gilt jedes Jahr und darf über den Jahreswechsel reichen. Beide auf „immer“ heißt ohne Einschränkung.</li><li><strong>Weitere Quellen:</strong> Nachrichtensender, RSS-Feed, Baustellen, 2. Mitgliedergruppe und Fußball-Liga.</li><li><strong>Hintergrundbild:</strong> JPG, PNG oder WebP, höchstens 8 MB.</li></ul>
<p>Danach <strong>Einstellungen speichern</strong>.</p>
<h4 id="monitore-weitere-moeglichkeiten">Weitere Möglichkeiten</h4>
<ul><li><strong>Neuer Monitor</strong> (in der Monitor-Konfiguration): eigene Seitenauswahl, etwa für die Fahrzeughalle. Er übernimmt zunächst die Seiten des gewählten Monitors.</li><li>Unter <strong>Einstellungen → Monitore</strong> wählen Sie je Gerät, welchen Monitor es zeigt.</li><li><strong>Vorschau</strong> zeigt das Ergebnis im Browser.</li><li>Dort lassen sich Geräte auch umbenennen, sperren und abmelden.</li></ul>
<h3 id="monitore-4-getraenk-buchen">4. Getränk buchen</h3>
<ol><li>Am Getränkemonitor den eigenen Namen antippen.</li><li>PIN eingeben. Beim ersten Mal über „+“ neu festlegen.</li><li>Sorte wählen. Kurz danach lässt sich die Buchung rückgängig machen.</li></ol>
<p>Wer sich im Mitgliederportal anmeldet, kann <a href="#mitgliederportal-getraenk-buchen">auch dort buchen</a>.</p>
<p class="anleitung-zurueck"><a href="#inhalt"><i class="bi bi-arrow-up"></i> Zum Inhaltsverzeichnis</a></p>
</section>
<section id="verwaltung">
<h2>13. Verwaltung</h2>
<p>Hier stehen Konten, Rechte, das Mitgliederportal und die Einstellungen. Welche Menüpunkte Sie sehen, hängt von Ihrer Rechtegruppe ab. Manches ist Administratoren vorbehalten.</p>
<h3 id="verwaltung-auf-einen-blick">Auf einen Blick</h3>
<p>Ein Klick in der Spalte „Modul“ springt zur ausführlichen Beschreibung.</p>
<div class="table-responsive"><table class="table anleitung-tabelle"><thead><tr><th>Ich möchte …</th><th>Modul</th></tr></thead><tbody><tr><td>Rechte vergeben</td><td><a href="#verwaltung-rechtegruppen">Rechtegruppen</a></td></tr><tr><td>ein FMS-Konto anlegen, 2FA im FMS zurücksetzen</td><td><a href="#verwaltung-benutzer">Benutzer</a></td></tr><tr><td>Portal-Konten anlegen, sperren, freischalten</td><td><a href="#verwaltung-portalkonten">Mitgliederportal</a></td></tr><tr><td>Änderungsanträge entscheiden</td><td><a href="#verwaltung-antraege">Änderungsanträge</a></td></tr><tr><td>Dateien bereitstellen</td><td><a href="#verwaltung-teamordner">Teamordner</a></td></tr><tr><td>den belegten Speicherplatz sehen</td><td><a href="#verwaltung-speicherplatz">Speicherplatz</a></td></tr><tr><td>Kenntnisnahme einfordern</td><td><a href="#verwaltung-bestaetigen">Dokumente bestätigen</a></td></tr><tr><td>Vordrucke und Links hinterlegen</td><td><a href="#verwaltung-texte">Texte &amp; Dokumente</a></td></tr><tr><td>Apps für Mitglieder sperren</td><td><a href="#verwaltung-apps">Apps</a></td></tr><tr><td>Daten der Einheit, E-Mail, Logo, Anbindungen</td><td><a href="#verwaltung-einstellungen">Einstellungen</a></td></tr><tr><td>Auswahllisten pflegen</td><td><a href="#verwaltung-kategorien">Kategorie-Verwaltung</a></td></tr><tr><td>Bildschirme anmelden</td><td><a href="#verwaltung-monitore">Monitore</a></td></tr><tr><td>Mängel an Jira übergeben</td><td><a href="#verwaltung-jira">Jira-Anbindung</a></td></tr><tr><td>Zugriffe auf Personendaten prüfen</td><td><a href="#verwaltung-zugriffsprotokoll">Zugriffsprotokoll</a></td></tr></tbody></table></div>
<h3 id="verwaltung-rechtegruppen">Rechtegruppen</h3>
<p>Jedes FMS-Konto gehört zu genau einer Gruppe. Die Gruppe legt je Menüpunkt eine von drei Stufen fest: <strong>kein Zugriff</strong>, <strong>ansehen</strong> oder <strong>bearbeiten</strong>. Ein Menüpunkt umfasst alles, was dazugehört, bei „Einsätze“ also Liste, Einsatzmaske, Bericht und Ausdrucke.</p>
<ul><li>Gruppe neu anlegen: Name eingeben und als Vorlage „ohne Rechte“, „alles ansehen“, „alles bearbeiten“ oder die Rechte einer vorhandenen Gruppe übernehmen.</li><li>Rechte ändern: Gruppe wählen, je Menüpunkt die Stufe setzen (oder <strong>alle aus</strong>, <strong>alle ansehen</strong>, <strong>alle bearbeiten</strong>) und speichern.</li><li>Gruppen lassen sich umbenennen. Die Gruppe „Administrator“ darf immer alles und lässt sich nicht einschränken.</li></ul>
<h3 id="verwaltung-benutzer">Benutzer</h3>
<p>Konten für das FMS selbst. Die Konten der Mitglieder im Portal verwalten Sie getrennt davon.</p>
<h4 id="verwaltung-fms-konto-anlegen">FMS-Konto anlegen</h4>
<ol><li>Unter <a href="#verwaltung-rechtegruppen">Rechtegruppen</a> die passende Gruppe prüfen.</li><li><strong>Benutzer → Konto anlegen</strong>: Name, Benutzername, E-Mail-Adresse und Rechtegruppe. Die E-Mail-Adresse dient zur Anmeldung und darf nur einmal vorkommen; der Benutzername lässt sich später nicht ändern.</li><li>Das Startpasswort kommt per E-Mail. Beim ersten Anmelden legt die Person ein eigenes fest.</li></ol>
<h4 id="verwaltung-konto-pflegen">Konten pflegen</h4>
<div class="table-responsive"><table class="table anleitung-tabelle"><thead><tr><th>Aufgabe</th><th>So geht es</th></tr></thead><tbody><tr><td>Passwort vergessen</td><td>In der Zeile „Neues Passwort schicken“</td></tr><tr><td>Handy verloren</td><td>In der Zeile „Zwei-Faktor zurücksetzen“</td></tr><tr><td>vorübergehend sperren</td><td>Konto öffnen und „abgeschaltet“ setzen</td></tr><tr><td>Konto entfernen</td><td>Löschen; gelöschte Konten lassen sich wiederherstellen</td></tr></tbody></table></div>
<p>Das Hauptkonto der Einheit lässt sich weder löschen noch abschalten. Im Abschnitt <strong>Systembenutzer</strong> pflegen Sie die Konten für die Monitore, siehe <a href="#monitore-1-systembenutzer-anlegen">Systembenutzer anlegen</a>.</p>
<h3 id="verwaltung-portalkonten">Mitgliederportal: Konten</h3>
<p>Die Liste zeigt je Mitglied, ob es ein Konto gibt, womit es sich anmeldet und wann es zuletzt da war. Sie lässt sich nach Gruppe und „mit oder ohne Konto“ filtern. Angemeldet wird mit der E-Mail-Adresse aus den Mitgliederdaten.</p>
<h4 id="verwaltung-portal-zugang-geben">Zugang geben</h4>
<ol><li>Die Mitglieder auswählen.</li><li><strong>Konten für Ausgewählte anlegen</strong>.</li><li>Die Startpasswörter per E-Mail senden, als Zugangsbriefe (PDF) ausgeben oder notieren. Sie werden nur einmal angezeigt.</li></ol>
<h4 id="verwaltung-portal-funktionen">Konten verwalten und Funktionen freischalten</h4>
<div class="table-responsive"><table class="table anleitung-tabelle"><thead><tr><th>Schalter oder Knopf</th><th>Wirkung</th></tr></thead><tbody><tr><td>Neues Startpasswort</td><td>ersetzt das bisherige Passwort</td></tr><tr><td>Sperren / Freigeben</td><td>Anmeldung abschalten oder wieder zulassen</td></tr><tr><td>Zwei-Faktor zurücksetzen</td><td>bei verlorenem Handy; Passwort und Konto bleiben</td></tr><tr><td>Einsätze melden</td><td>Seite „Einsatz melden“ im Portal</td></tr><tr><td>Fahrtenbuch führen</td><td>Fahrtenbuch für alle Fahrzeuge</td></tr><tr><td>Arbeitsbericht führen</td><td>für Gerätewarte</td></tr><tr><td>Reservierungen anfragen</td><td>Fahrzeug oder Gerätehaus anfragen</td></tr><tr><td>Teamordner-Gruppen</td><td>bestimmt, welche Ordner das Mitglied zusätzlich sieht</td></tr><tr><td>Konto löschen</td><td>entfernt den Portalzugang</td></tr></tbody></table></div>
<p>Konten mit zweitem Faktor tragen das Kennzeichen <strong>2FA</strong>. Prüfen Sie vor dem Zurücksetzen, ob die Bitte wirklich vom Mitglied kommt.</p>
<h3 id="verwaltung-antraege">Änderungsanträge</h3>
<p>Ändert ein Mitglied im Portal seine Daten, meldet eine Übung oder lädt etwas hoch, landet das hier. Erst die Übernahme schreibt ins FMS. Die Zahl am Menüpunkt zeigt die offenen Anträge.</p>
<ol><li>Bisherigen und neuen Wert vergleichen. Wurde der Wert im FMS inzwischen geändert, wird das angezeigt.</li><li>Auf Wunsch eine Bemerkung an das Mitglied eintragen.</li><li><strong>Ausgewählte übernehmen</strong> oder <strong>Ausgewählte ablehnen</strong>.</li></ol>
<p>Bei gemeldeten Übungen gibt es zusätzlich <strong>Übernehmen mit Termin und Atemschutzbuch</strong>: einen Termin anlegen oder einen vorhandenen desselben Tages wählen, das Mitglied wird als anwesend eingetragen. Mit Tragezeit, Gerät und Trupp entsteht auch der Eintrag im Atemschutzbuch.</p>
<h3 id="verwaltung-teamordner">Teamordner</h3>
<p>Die gemeinsame Dateiablage für FMS und Portal; Sie finden sie unter <strong>Mitgliederportal → Teamordner</strong>. In der Verwaltung sehen Sie alle Ordner.</p>
<ul><li><strong>Ordner:</strong> anlegen, umbenennen, verschieben und je Ordner festlegen, wer ihn sehen darf. Beim Löschen eines gefüllten Ordners müssen Sie das gesondert bestätigen.</li><li><strong>Dateien:</strong> hochladen (höchstens 50 MB je Datei), herunterladen und löschen, auch fremde.</li><li><strong>Beschreibung:</strong> erscheint im Portal hinter einem Info-Symbol neben der Datei.</li><li><strong>Gruppen:</strong> eigene Teamordner-Gruppen anlegen und bei den Portal-Konten zuweisen. Beim Umbenennen ziehen Ordner und Mitglieder mit.</li></ul>
<h3 id="verwaltung-speicherplatz">Speicherplatz</h3>
<p>Für die Dateien einer Einheit kann ein Speicherlimit gelten. Ist es erreicht, lassen sich keine neuen Dateien mehr hochladen, auch nicht im Mitgliederportal. Belegung und Limit zeigt die Info-Seite; Sie öffnen sie über den Link ganz unten auf der Seite im FMS.</p>
<h3 id="verwaltung-bestaetigen">Dokumente bestätigen</h3>
<p>Für Unterweisungen, Dienstanweisungen oder Merkblätter, deren Kenntnisnahme Sie nachweisen wollen.</p>
<ol><li>Die Datei in den <a href="#verwaltung-teamordner">Teamordner</a> hochladen.</li><li><strong>Neues Dokument zum Bestätigen</strong>: Datei, Titel, Hinweis, Abteilung, auf Wunsch nur bestimmte Teamordner-Gruppen.</li><li>Frist und E-Mail-Erinnerung einstellen. Ohne Frist gibt es keine Erinnerung.</li><li>Freigeben. In der Übersicht sehen Sie je Mitglied, wer wann bestätigt hat und wer erinnert wurde.</li></ol>
<p>Wer kein aktives Portalkonto hat, kann nicht bestätigen; das FMS weist darauf hin. Löschen entfernt die Bestätigungen, die Datei im Teamordner bleibt.</p>
<h3 id="verwaltung-texte">Texte &amp; Dokumente</h3>
<p>Vordrucke, Links und Hinweise, die FMS und Portal an festen Stellen zeigen. Wo ein Eintrag erscheint, steht an seiner Karte.</p>
<div class="table-responsive"><table class="table anleitung-tabelle"><thead><tr><th>Eintrag</th><th>Zweck</th></tr></thead><tbody><tr><td>Antragsvordruck Verdienstausfall</td><td>Datei für Arbeitgeber</td></tr><tr><td>Buchung der Atemschutzstrecke</td><td>Link oder Hinweis</td></tr><tr><td>Termin zur arbeitsmedizinischen Untersuchung</td><td>Link oder Hinweis</td></tr><tr><td>Dokument zur Lehrgangsmeldung</td><td>Mitglieder laden es unter „Lehrgänge“ herunter</td></tr><tr><td>Linksammlung im Portal</td><td>eigene Links mit Titel und Kurzbeschreibung</td></tr></tbody></table></div>
<h3 id="verwaltung-apps">Apps</h3>
<p>Ist für Ihre Einheit eine App angebunden, dürfen zunächst alle Mitglieder mit Portalkonto sie nutzen. Hier sperren Sie einzelne Mitglieder je App oder lassen sie wieder zu. Die Liste lässt sich nach Gruppe und Portalkonto filtern.</p>
<h3 id="verwaltung-einstellungen">Einstellungen</h3>
<p>Die meisten Karten kann nur ein Administrator ändern.</p>
<div class="table-responsive"><table class="table anleitung-tabelle"><thead><tr><th>Karte</th><th>Was Sie dort festlegen</th></tr></thead><tbody><tr><td>Werte der Einheit</td><td>Name, Träger, Anschrift und weitere Angaben für Ausdrucke, Portal und Statistik; Fehlalarm und Schutzziele in Minuten</td></tr><tr><td>Lage der Einheit</td><td>Standort des Gerätehauses für die Karte</td></tr><tr><td>Logo der Einheit</td><td>eigenes Logo (PNG, JPG oder WebP, höchstens 2 MB)</td></tr><tr><td>E-Mail-Versand</td><td>ein- oder ausschalten</td></tr><tr><td>Getränkemonitor</td><td>wie lange nach einem Alarm ein Einsatz gilt und ob es dann kostenlose Getränke gibt</td></tr><tr><td>Getränkewarte</td><td>zuständige Personen, Bar- und PayPal-Angaben, Hinweis für die Mitglieder</td></tr><tr><td>Getränkebereich zurücksetzen</td><td>löscht die Buchungen; vorher die Saldenliste herunterladen. Nicht umkehrbar</td></tr><tr><td>Dashboard</td><td>ab wie vielen Monaten ohne Anwesenheit ein Mitglied gemeldet wird</td></tr><tr><td>BSW-Absagen</td><td>wer eine Mail bekommt, wenn jemand eine Wache absagt</td></tr><tr><td>Mängelmeldungen</td><td>im FMS führen oder an Jira übergeben</td></tr><tr><td>Arbeitsberichte</td><td>Terminkategorie; ohne Auswahl sind Arbeitsberichte abgeschaltet</td></tr><tr><td>Website-Anbindung</td><td>Einsätze an die Website Ihrer Einheit senden</td></tr><tr><td>Homepage-Anbindung</td><td>geänderte Inhalte regelmäßig an die eigene Homepage senden</td></tr></tbody></table></div>
<h3 id="verwaltung-kategorien">Kategorie-Verwaltung</h3>
<p>Alle Auswahllisten an einer Stelle. Oben wählen Sie den Bereich, darunter die Liste.</p>
<div class="table-responsive"><table class="table anleitung-tabelle"><thead><tr><th>Bereich</th><th>Listen</th></tr></thead><tbody><tr><td>Einsätze</td><td>Stichworte, Stichwort-Kategorien, andere Organisationen</td></tr><tr><td>Mitglieder</td><td>Mitgliedergruppen, Dienstgrade, Anreden</td></tr><tr><td>Ausbildung</td><td>Lehrgangsarten, <a href="#atemschutz-ausbildung-und-lehrgaenge-werdegang">Konfiguration Werdegang</a></td></tr><tr><td>Fahrzeuge</td><td>Fahrzeugkategorien</td></tr><tr><td>Termine</td><td>Terminkategorien</td></tr></tbody></table></div>
<h3 id="verwaltung-monitore">Monitore</h3>
<p>Unter <strong>Einstellungen → Monitore</strong> melden Sie die Bildschirme im Gerätehaus an, benennen sie um, sperren sie und melden sie ab. Seiten, Reihenfolge und Quellen legen Sie unter <strong>Einstellungen → Monitor-Konfiguration</strong> fest. Die Schritte stehen im Kapitel <a href="#monitore">Monitore</a>.</p>
<h3 id="verwaltung-jira">Jira-Anbindung</h3>
<p>Nur nötig, wenn Sie Mängel in Jira bearbeiten.</p>
<ol><li>Jira-Adresse (https://NAME.atlassian.net), E-Mail des Atlassian-Kontos und API-Token eintragen und speichern.</li><li>Projekt und Vorgangstyp wählen und erneut speichern.</li><li>Unter <a href="#verwaltung-einstellungen">Einstellungen</a> bei den Mängelmeldungen auf Jira umstellen.</li></ol>
<p>Das Token wird nach dem Speichern nicht mehr angezeigt. Ein leeres Feld lässt es unverändert.</p>
<h3 id="verwaltung-zugriffsprotokoll">Zugriffsprotokoll</h3>
<p>Nur für Administratoren. Es zeigt, welches Konto wann welche Personendaten angesehen hat, außerdem An- und Abmeldungen, Fehlversuche und Zwei-Faktor-Ereignisse.</p>
<ul><li>Filtern nach Mitglied, Benutzerkonto, Zeitraum und Art.</li><li>Ist ein Mitglied gewählt, erzeugt „Drucken / als PDF speichern“ eine Auskunft nach Art. 15 DSGVO.</li></ul>
<p class="anleitung-zurueck"><a href="#inhalt"><i class="bi bi-arrow-up"></i> Zum Inhaltsverzeichnis</a></p>
</section>
    </div>
</main>

<footer class="site-footer">
    <div class="container d-flex flex-column flex-md-row justify-content-between align-items-center gap-2">
        <a class="footer-brand" href="index.php#start"><img src="assets/fms-logo.png" alt="" width="30" height="30"> FeuerwehrManagementSystem</a>
        <span>© <?= date('Y') ?> FeuerwehrManagementSystem · <a href="impressum.php">Impressum</a> · <a href="datenschutz.php">Datenschutz</a></span>
    </div>
</footer>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous"></script>
<script src="assets/menu.js"></script>
</body>
</html>
