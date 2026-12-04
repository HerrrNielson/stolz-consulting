# Stolz Consulting – Website

Statische Neuauflage von [stolz-consulting.net](https://www.stolz-consulting.net/)
(Mag. Dr. Sabine Stolz, MSc) – drei Sprachen: Deutsch unter `/`, Englisch `/en/`,
Französisch `/fr/`. Die frühere russische Version wurde entfernt; `.htaccess` leitet `/ru/…` per 301 auf `/`.

Inhalte, Farben und Bilder stammen von der bestehenden Website. EN/FR sind
Übersetzungen der deutschen Originaltexte.
**FR (insbesondere die rechtlichen Seiten) müssen vor dem Livegang von
Muttersprachler/innen bzw. einer Fachperson geprüft werden.**

## Seiten

| Seite | DE | EN | FR |
|---|---|---|---|
| Start | `/` | `/en/` | `/fr/` |
| Leistungen | `/leistungen/` | `/en/services/` | `/fr/services/` |
| Profil | `/profil/` | `/en/profile/` | `/fr/profil/` |
| Referenzen | `/referenzen/` | `/en/references/` | `/fr/references/` |
| Kontakt | `/kontakt/` | `/en/contact/` | `/fr/contact/` |
| Impressum | `/impressum/` | `/en/imprint/` | `/fr/mentions-legales/` |
| Datenschutz | `/datenschutz/` | `/en/privacy/` | `/fr/confidentialite/` |

## Struktur

```
build.py              Seitengenerator: HTML-Templates, Layout, hreflang, Sitemap
i18n/                 Texte – eine Datei je Sprache (de.py, en.py, fr.py)
contact.php           Handler für das Kontaktformular (versendet per PHP mail())
assets/css/fonts.css  lokale @font-face-Regeln (Inter, Source Serif 4; latin, latin-ext)
assets/css/style.css  Stylesheet (Tokens, Komponenten, Motion, Responsive)
mapdata.py            Kartengeometrie (erzeugt von tools/make_map.py, nicht von Hand bearbeiten)
tools/make_map.py     erzeugt mapdata.py aus Natural-Earth-Daten
tools/make_icons.py   erzeugt Favicon und App-Icons (siehe „Favicon und Icons“)
.gitattributes        hält die Zeilenenden der .vcf-Dateien
favicon.ico           Favicon 16/32/48 (muss im Wurzelverzeichnis liegen)
assets/css/map.css, assets/js/map.js   Weltkarte (nur auf der Referenzseite geladen)
assets/js/main.js     Header, Menü, Sprachumschalter, Einblenden, Akkordeon-Anker, Logo-Laufband (Hover-Pause), Formular
assets/fonts/         WOFF2-Schriften (selbst gehostet, DSGVO-freundlich)
assets/img/           Optimierte Bilder; original/ = unveränderte Downloads
sitemap.xml, robots.txt, 404.html   werden von build.py erzeugt
site.webmanifest      Web-App-Manifest (Name, Farben, Icons)
.htaccess             Apache: HTTPS/www-Umleitung, Sicherheits-Header (CSP), Caching, 404
index.html, */        Generierte Seiten (nicht direkt bearbeiten)
```

## Befehle

```bash
python build.py                 # alle Seiten, sitemap.xml und robots.txt neu erzeugen
python -m http.server 8080      # lokal ansehen: http://localhost:8080
```

Nach jeder Textänderung in `i18n/*.py` bzw. Template-Änderung in `build.py` neu bauen.
Es werden keine Zusatzpakete benötigt (nur Python 3).

## Texte und Sprachen

- Texte stehen ausschließlich in `i18n/<sprache>.py` (ein `DATA`-Dictionary je Sprache).
  `*Wort*` in Überschriften wird zu kursivem Gold-Akzent (unterstrichen).
- **Neue Sprache:** `i18n/xx.py` nach dem Muster von `de.py` anlegen, in `i18n/__init__.py`
  in `LANGUAGES` eintragen, bauen. hreflang, Sitemap und Umschalter folgen automatisch.
- Französische Typografie (geschützte Leerzeichen vor `? ! : ;`) setzt `build.py` automatisch.
- Kennzahlen im Zahlenband: 2005 (seit), Anzahl `REFERENCES` in `build.py` und Anzahl der Leistungsfelder
  (`leistungen.fields` in den i18n-Dateien) werden automatisch eingesetzt (`{refs}`, `{svc}`, `{n}`). Keine weiteren Zahlen erfinden.

## Inhalte (Paket 2)

- **Leistungsseite:** Leistungsfelder (Titel, Nutzen, „Wann das hilfreich ist“, Fachtags) und die drei
  Arbeitsschritte stehen in `i18n/<sprache>.py` unter `leistungen`. Die Startseite verlinkt jedes Feld per Anker.
- **Referenzen:** `REFERENCES` in `build.py`; Gruppierung nur über `REF_GROUP_OF` (Bildung, Dienstleistung/Gesundheit –
  nur wo der Name es eindeutig hergibt, der Rest steht unter „Weitere Unternehmen“).
- **Fallbeispiele und Kundenstimmen:** Struktur vorbereitet (`CASE_STUDIES`, `TESTIMONIALS` in `build.py`,
  TODO-Kommentar). Solange die Listen leer sind, wird **nichts** ausgegeben. Nur mit echten, freigegebenen Inhalten füllen.
- **Rechtstexte:** Impressum (`impressum.rows` = Bezeichnung, Wert, optional Link; dazu `sections`) ist ausgefüllt.
  In der Datenschutzerklärung steht noch der sichtbar markierte `[BITTE ERGÄNZEN]`-Platzhalter zum Hosting
  (`python build.py` meldet ihn am Ende). Alle Rechtstexte (alle Sprachen) sind **von einer Fachperson zu prüfen**.
- **Herkunft der Impressum-Angaben (Stand 1.12.2026):**
  - Amtlich belegt über die [GISA-Abfrage](https://www.gisa.gv.at/abfrage) (GISA-Zahl 20247416, aufrecht seit 14.10.2014):
    Gewerbewortlaut „Unternehmensberatung einschließlich der Unternehmensorganisation“, Standort 8444 St. Andrä-Höch.
  - Abgeleitet (vor Livegang bestätigen): Gewerbebehörde BH Leibnitz (nach Standort), Kammer WKO Steiermark,
    Fachgruppe UBIT (Mitgliedschaft folgt aus der Gewerbeberechtigung), Unternehmensgegenstand, Berufsbezeichnung.
  - Keine Firmenbuch-Angaben (nicht eingetragen). Keine UID: keine gefunden; falls vorhanden, als Zeile ergänzen (ECG § 5).
  - **Offen:** GISA führt die Berechtigung unter einem abweichenden Familiennamen. Mit Frau Stolz klären, welcher Name
    im Impressum stehen muss (GewO § 63), bevor die Seite live geht.

## Weltkarte (Referenzseite)

Auf `/referenzen/` (und `/en/references/`, `/fr/references/`) zeigt eine Inline-SVG-Weltkarte, wo Auslandserfahrung besteht:
Sitz Österreich (Ring-Marker mit sanftem Puls), Auslandserfahrung in Russland, Baltikum, China, USA, Frankreich, Deutschland (Punkt-Marker,
gestrichelte Bögen vom Sitz). Darunter eine Legende/Liste (auch für Screenreader und Mobil). Keine externen Bibliotheken oder Requests.

- **Orte ergänzen:** `MAP_PLACES` oben in `build.py` – ein Eintrag je Ort (`id`, `kind` "home"/"abroad", `lon`/`lat`, `iso`, `region`,
  `label` in DE/EN/FR, `stations`). Nur belegte Orte eintragen. Ein Land, das noch nicht in `HIGHLIGHT` (`tools/make_map.py`) steht,
  dort ergänzen und `python tools/make_map.py <ne_110m_admin_0_countries.geojson>` ausführen (erzeugt `mapdata.py`), dann `python build.py`.
  Die Marker stehen nur ungefähr im Land bzw. in der Region (keine Stadtangabe). Das Baltikum ist eine Region (Estland/Lettland/Litauen
  zart getönt), nicht auf ein Land festgelegt.
- **Belege (Stand Nov. 2026, Profil „Berufliche Laufbahn“, in `i18n/de.py`):** VAE AG – Russland, Baltikum; AVL – Russland, China, USA, Frankreich;
  Ceram Catalysts – Frankreich, Deutschland. Auf den öffentlichen Seiten /profil/ und /referenzen/ werden keine weiteren Orte als Stationen genannt
  (Steiermark/Graz/Hamburg stehen nur in Namen von Kunden und sind bewusst nicht aufgenommen).
- **Texte:** `map_*`-Schlüssel unter `referenzen` in `i18n/<sprache>.py`; Überschrift „Auslandserfahrung auf drei Kontinenten“ (Europa, Asien/China, Nordamerika/USA).
- **Quelle/Lizenz der Geometrie:** Natural Earth, `ne_110m_admin_0_countries` (Public Domain, naturalearthdata.com), vereinfacht
  (Douglas-Peucker), Miller-Projektion, Ausschnitt 56° S – 80° N; Frankreich ohne Überseegebiete. Hinweis steht auch als Kommentar im SVG.
- **Animation:** beim Einscrollen (Intersection Observer): Länder blenden gestaffelt ein, Bögen werden gezeichnet (`stroke-dashoffset` auf einer Maske),
  Marker „poppen“ auf, Ring am Sitz pulsiert 3×, danach Ruhe. `prefers-reduced-motion` und ohne JavaScript: fertige statische Karte.
  Staffelung über Klassen `.s0`–`.s12`, keine Inline-Styles (CSP); der Tooltip wird per CSSOM positioniert.
- **Bedienung:** Hover, Tastaturfokus (Tab) oder Tippen auf einen Marker zeigt „Ort: Stationen“; Esc/Klick daneben schließt. Auf Mobil sind die Marker vergrößert.
- **Ungeprüft:** Screenreader, echte Touch-Geräte, emuliertes `prefers-reduced-motion` im Browser (nur per Code/CSS geprüft), Safari.

## Smartphone-Ansicht

- Bis 640 px: Kennzahlen untereinander und zentriert, Porträt mittig, der Orientierungs-Button ist rund und zeigt nur
  das Symbol (Text bleibt für Screenreader), in der Fußzeile stehen die Sprachen in einer eigenen Zeile.
- Bis 900 px: Navigations-, Fußzeilen- und Kontaktlinks haben mindestens 44 px Tippfläche (Links im Fließtext nicht).
  Die Marker der Weltkarte sind kleiner (ca. 12–19 px); die Liste darunter zeigt dieselben Angaben.
- Gedankenstriche bekommen beim Bauen ein geschütztes Leerzeichen davor (kein Strich am Zeilenanfang).
- Referenzlogos mit viel Weißraum (voestalpine, Frauenthal, Security KAG) sind in `assets/img/referenzen/` beschnitten.
- Geprüft mit Edge (headless, Handy-Emulation) bei 320/375/390/430 px, nicht auf echten Geräten und nicht in Safari.

## Favicon und Icons

Weißes „S“ (Source Serif 4, 600; als Pfad, keine Schrift-Abhängigkeit) auf rundem Gold `#8f6934`. Dateien: `favicon.ico`
(16/32/48), `assets/img/favicon.svg`, `favicon-48.png`, `favicon-96.png`, `icon-192.png`, `icon-512.png`,
`apple-touch-icon.png` (180, deckendes Quadrat, iOS rundet selbst ab). Die Links setzt `icon_links()` in `build.py`
auf allen Seiten inkl. 404. Neu erzeugen: `python tools/make_icons.py` (nur dafür nötig: `fonttools`, `brotli`, `Pillow`);
danach `ICON_VERSION` in `build.py` und die `?v=` in `site.webmanifest` erhöhen (Browser-Cache). Suchmaschinen
übernehmen ein neues Favicon erst beim nächsten Crawlen (kann Tage bis Wochen dauern).
Die bisherige Live-Website verlinkt kein Favicon (Stand 3.12.2026).

## Visitenkarte (vCard)

Die Kontaktseite (nur sie) hat in allen Sprachen den Button „Kontakt speichern“. `vcard()` in `build.py` erzeugt je Sprache
`sabine-stolz.vcf` neben der Kontaktseite (vCard 3.0, UTF-8, CRLF; ohne Foto) aus `CONTACT`; Funktion (`vcard_job`) und
Land kommen aus `i18n/<sprache>.py`. Reiner Download-Link, funktioniert ohne JavaScript. `.htaccess` setzt den Typ
`text/vcard`, `.gitattributes` hält die CRLF-Zeilenenden. Auf echten Geräten (iOS/Android) noch nicht getestet.

## Erweiterungspunkte

- Weitere Skripte/Styles/Markup für alle Seiten: `EXTRA_SCRIPTS`, `EXTRA_STYLES`, `EXTRA_BODY` in `build.py`.

## Orientierungs-Check (Popup, Paket 3)

Dezenter Dialog „Orientierungs-Check“ in 4 Schritten: Thema (Mehrfachauswahl, „Noch unklar“ schließt andere aus) →
Folgefrage zum Thema + optional Unternehmensgröße → kurze, allgemeine Rückmeldung → Kontakt (Name, E-Mail, optional
Telefon/Nachricht, Datenschutz-Checkbox) → Erfolgs- bzw. Fehleransicht. Ziel ist ein *unverbindliches Orientierungsgespräch*
(kein „gratis“, kein Countdown, keine Knappheit).

- **Folgefrage:** bei genau einem Thema die Frage aus `topics[]`, ab zwei Themen die übergreifende aus `multi` (mit
  `fb_intro_multi`); „Noch unklar“ hat eigene Frage und Rückmeldung. Ändert sich die Themenauswahl, wird die
  frühere Antwort verworfen. Antwort-IDs (`plan/act/second/assess/first/info/prio`) müssen in `fb_kind` und in
  `ANALYSE_ANSWERS` (`contact.php`) vorkommen.
- **Dateien:** `assets/js/analyse.js`, `assets/css/analyse.css`, Texte in `i18n/analyse_<de|en|fr>.py`
  (von `build.py` als JSON `#analyse-data` je Seite eingebettet – im JS stehen keine Texte), `analyse_block()` in `build.py`,
  Handler `contact.php` (`source=analyse`).
- **Auslöser:** frühestens nach 40 s **oder** ca. 50 % Scrolltiefe (was zuerst eintritt), nur einmal pro Besuch
  (`sessionStorage` `sc-analyse-shown`), nach dem Schließen 14 Tage Pause (`localStorage` `sc-analyse-closed`).
  Nicht auf Impressum, Datenschutz und Kontakt (`NO_ANALYSE` in `build.py`). Dauerhafter Einstieg: Button unten rechts
  „Orientierungsgespräch“ (ohne JavaScript ein Link zur Kontaktseite); er öffnet den Dialog immer.
- **Sperre zurücksetzen (wichtig beim Testen):** Nach dem Schließen gilt 14 Tage Ruhe, pro Besuch öffnet sich der Dialog nur einmal. Wer lokal getestet und ihn geschlossen hat, sieht ihn deshalb nicht mehr automatisch. Zurücksetzen: URL `?analyse=reset` aufrufen, oder Konsole `StolzAnalyse.reset()`, oder `sessionStorage.removeItem("sc-analyse-shown"); localStorage.removeItem("sc-analyse-closed")`. In einem Hintergrund-Tab wartet der Auslöser, bis der Tab sichtbar ist.
- **Größen-Kacheln:** Umbruchstelle per `|` im Label (`sizes` in `analyse_<sprache>.py`, z. B. `Kleinst|unternehmen`); ab 3 Spalten (>600 px) wird dort umgebrochen (mit Bindestrich), einspaltig nicht.
- **Testen:** `?analyse=now` öffnet sofort (ignoriert die Speicherregeln), `?analyse=reset` löscht die Einträge;
  in der Konsole `StolzAnalyse.open()` / `StolzAnalyse.reset()`. Werte (40 s, 0,5, 14 Tage) stehen oben in `analyse.js`.
- **Verhalten/Barrierefreiheit:** `role="dialog"`, `aria-modal`, Fokusfalle, Hintergrund `inert`, Scroll-Lock, Schließen per
  X/ESC/Klick auf den Hintergrund, Fokus zurück an den Auslöser, Fortschrittsanzeige (`role="progressbar"`), Zurück-Button,
  Auswahl über echte Checkboxen/Radios, `prefers-reduced-motion`, ab 600 px Breite zentriert, darunter Bottom-Sheet (getestet bis 320 px).
- **Datenschutz:** keine Tracker, keine Cookies, keine externen Dienste. Antworten liegen nur im Arbeitsspeicher und gehen
  erst beim Absenden an `contact.php`. Die Datenschutzseite hat in allen Sprachen einen Abschnitt dazu (rechtlich zu prüfen).
- **Mail:** `contact.php` übersetzt die IDs über Whitelists (`ANALYSE_TOPICS/ANSWERS/SIZES`) in einen übersichtlichen Block
  „Orientierungs-Check“. „Situation“ ist die gewählte Antwort wortgleich auf Deutsch, passend zur gestellten Frage (auch bei
  EN/FR-Anfragen). `python build.py` bricht ab, wenn `ANALYSE_ANSWERS` und `analyse_de.py` abweichen. Bei `source=analyse` ist
  die Nachricht optional. Neue Themen: in `analyse_<sprache>.py` (alle 3) und in den Whitelists ergänzen.
- **Ungeprüft:** echter Mailversand und `php -l` (PHP lokal nicht installiert); FR-Texte brauchen Muttersprachler/innen-Prüfung.

## Kontaktformular

Das Formular sendet an `contact.php`, das die Anfrage an `office@stolz-consulting.net`
weiterleitet (Formularsprache DE/EN/FR wird im Betreff vermerkt). Voraussetzung ist ein
Webspace mit PHP und funktionierendem Mailversand. Ist kein PHP verfügbar, öffnet sich als
Fallback das E-Mail-Programm des Besuchers mit der vorausgefüllten Nachricht.

Pflichtfelder: Name, E-Mail, Nachricht und Zustimmung zur Datenschutzerklärung (Checkbox mit Link). Spamschutz per
Honeypot-Feld `website`. `contact.php` validiert serverseitig, lehnt Zeilenumbrüche in einzeiligen Feldern ab
(Header-Injection) und antwortet als JSON (`ok`, `code`, `message`) in der Sprache des Formulars. Das Skript zeigt
klare Erfolgs-/Fehlermeldungen (Texte in `i18n/*.py` unter `kontakt`); eine Antwortzeit wird bewusst nicht zugesagt.

Noch offen: Mailversand auf dem Zielserver testen (`contact.php` wurde lokal nicht mit PHP ausgeführt).

## Design und Technik

Designsystem „Weiß · Beige · Gold“ (Farbwelt der ursprünglichen Website; Tokens oben in `assets/css/style.css`):

- **Farben:** Weiß `#ffffff` (Grund) und **ein** Beige `#f5f1ea` (Wechselflächen, Karten auf Weiß, Footer, Eingabefelder; die Tokens
  `--paper-2` und `--sand` sind nur Aliase darauf). Gold `#b88b4a` ist die Hauptakzentfarbe (Buttons, Linien, Icons), tieferes Gold `#8f6934`
  (große Zahlen), Gold als Text `#7a5727`; Text/aktive Elemente warmes Dunkelbraun `#2a2118`, Muted `#5f594c`.
  Chips (Fachtags, Qualifikationen, Seminarthemen): etwas dunkleres Beige `#e9dfcd` (`--chip`) mit feiner Goldlinie und Dunkelbraun-Text. Kein Grün in der Website.
  Hintergründe wechseln Weiß → Beige; Heroes laufen sehr weich von Beige nach Weiß (nur helle Töne, nie dunkel/Gold-Verläufe).
  Der Footer ist eine flache beige Fläche. Kontraste (WCAG AA): Text/Weiß ≈ 15,8:1, Muted/Beige ≈ 6,2:1, Gold-Text/Weiß ≈ 6,5:1
  (Beige ≈ 5,8:1), Button dunkel/Gold ≈ 5,7:1, Chip-Text Braun/`#e9dfcd` ≈ 11:1. Favicon, Touch-Icons, Manifest und `og-image.jpg` folgen der Palette.
- **Buttons:** runde Pillen; Primär in Gold (heller Gold-Verlauf, dunkler Text) mit Lift, Glanzstreifen, wanderndem Pfeil und leichtem
  Magnet-Effekt (nur Maus), Sekundär als Linie mit dunkler Füllung beim Hover; gilt auch für den schwebenden Orientierungs-Button.
  `prefers-reduced-motion` schaltet Lift, Glanz und Magnet ab.
- **Porträt:** überall dieselbe Klasse `.frame` (abgerundetes Rechteck, Radius 14 px, versetzte Goldlinie), Format 5:6.
  `assets/img/portrait-v2.jpg`/`.webp` sind bereits auf 313×376 zugeschnitten (aus `original/portrait.jpg`, 313×474,
  Zeilen 40–416). Bei neuem Zuschnitt neuen Dateinamen vergeben (Browser-Cache). `og-image.jpg` (1200×624) enthält das Porträt
  fest eingerechnet, im selben 5:6-Ausschnitt mit abgerundeten Ecken und versetzter Goldlinie (Stand 3.12.2026).
- **Schriften:** Source Serif 4 (Überschriften, Gewicht 500) und Inter (Text) – **lokal gehostet** (`assets/fonts/`,
  `font-display: swap`, Preload). Keine Verbindung zu Google Fonts.
- **Prinzipien:** ruhig und viel Weißraum, flache Karten (Radius 16 px, 1-px-Linie), runde Buttons, Serif-Überschriften im Gewicht 400,
  ein Hero je Startseite, Details in Akkordeons (`<details>`),
  Prozess-Diagramm in 3 Schritten, nur belegte Kennzahlen, keine erfundenen Inhalte. **Icons nur sparsam:** eigene Inline-SVG-Icons
  (`SERVICE_ICONS` in `build.py`) nur bei den Leistungskarten; Referenz-Schwerpunkte (Nummern), Ausbildung (Haarlinien),
  Kontaktdaten (Beschriftung) und Listenpunkte (feine Goldlinie) kommen ohne Icons aus.
- **Umbrüche:** keine automatische Silbentrennung (`hyphens: manual`, kein `&shy;` im Einsatz), `overflow-wrap: normal`
  (nur Mail-/Telefonlinks dürfen notfalls umbrechen), `text-wrap: balance` (Überschriften, Buttons) bzw. `pretty` (Text),
  `clamp()`-Schriftgrößen, ab 380 px etwas kleinere Überschriften. Prüfung per Skript: Wörter, die über
  Zeilen umbrechen, und horizontaler Überlauf bei 320/375/768/1024/1440 px auf allen Seiten + 404 – keine Funde.
- **Bewegung:** nur kurzes, leises Einblenden (0,6 s, 12 px) per Intersection Observer, Fortschrittslinie, View Transitions als
  Progressive Enhancement; Buttons mit dezentem Hover (1 px). `prefers-reduced-motion` schaltet alles ab. Ohne JavaScript bleiben
  alle Inhalte sichtbar. Anker auf der Leistungsseite (`#erp` …) öffnen das passende Akkordeon; standardmäßig sind alle Punkte zugeklappt, ein sanfter Gold-Ring am Chevron-Button „atmet“ 4× (CSS, endet bei erster Bedienung; aus bei `prefers-reduced-motion`).
- **CSP:** keine Inline-Styles im HTML (`style-src 'self'`); Abstände über Klassen.
- Barrierefreiheit: Skip-Link, Landmarks, sichtbare Fokus-Stile, Pfeiltasten im Sprachumschalter, Menü mit Fokusfalle und Esc,
  Logo-Laufband pausiert bei Hover und steht bei `prefers-reduced-motion` still (Logos in Originalfarbe), Akkordeons nativ per Tastatur bedienbar.

## Referenz-Logos freischalten

Kundenlogos sind marken- und urheberrechtlich geschützt. Darum zeigt die Seite (Laufband auf der Startseite und
Raster auf der Referenzseite) standardmäßig **nur den Firmennamen als Text**. Ein Logo erscheint erst, wenn der Name
in `build.py` in `LOGO_FREIGABE` steht, genau so geschrieben wie in `REFERENCES` (z. B. `"voestalpine AG"`).
Vorher die schriftliche Zustimmung des Kunden einholen (E-Mail genügt) und aufbewahren. Danach `python build.py`.

## Veröffentlichen

**Voraussetzungen:** Webspace mit PHP (für `contact.php` und `mail()`), HTTPS-Zertifikat, Apache mit
`mod_rewrite`, `mod_headers`, `mod_expires` (bei den meisten Anbietern Standard).

1. `python build.py` ausführen und den **gesamten Ordnerinhalt** per (S)FTP in das Web-Root der Domain hochladen
   (`.htaccess` nicht vergessen – versteckte Datei). `build.py`, `i18n/`, `README.md` werden vom Server nicht
   ausgeliefert (Sperre in `.htaccess`), müssen aber nicht hochgeladen werden.
2. **Domain/DNS prüfen:** `www.stolz-consulting.net` und `stolz-consulting.net` müssen auf den neuen Webspace zeigen;
   das Zertifikat muss **beide** Namen abdecken. `.htaccess` leitet `http://` und die Adresse ohne `www` per 301 auf
   `https://www.stolz-consulting.net` um (Canonical, Sitemap und hreflang verwenden genau diese Adresse). Soll die Domain
   ohne `www` die Hauptadresse sein, `DOMAIN` in `build.py` und die Rewrite-Regel in `.htaccess` anpassen und neu bauen.
3. **Mail-Test:** über `/kontakt/` (und über den Orientierungs-Check) je ein Testformular absenden, prüfen, dass die Mail an
   `office@stolz-consulting.net` ankommt (auch Spam-Ordner; Absenderadresse/SPF beim Hoster prüfen). Kommt nichts an,
   `mail()`-Freischaltung beim Hoster erfragen. Ohne PHP greift nur der mailto-Fallback.
4. **Header kontrollieren** (z. B. Browser-Entwicklertools, Netzwerk → Antwort-Header): `Content-Security-Policy`,
   `X-Content-Type-Options`, `Referrer-Policy` vorhanden? Wenn der Hoster `.htaccess` ignoriert, die Werte dort im
   Kundenbereich setzen. Browser-Konsole auf CSP-Meldungen prüfen. Das Inline-Skript im `<head>` ist per Hash erlaubt –
   Änderungen daran erfordern einen neuen Hash in `.htaccess`. HSTS ist vorbereitet, aber auskommentiert: erst aktivieren,
   wenn HTTPS dauerhaft funktioniert.
5. **404-Seite:** eine nicht existierende Adresse aufrufen (z. B. `/gibtsnicht`) → `404.html` erscheint.
6. **Suchmaschinen:** `https://www.stolz-consulting.net/sitemap.xml` in der Google Search Console / Bing Webmaster Tools
   einreichen; Social-Vorschau mit dem Facebook-Sharing-Debugger bzw. LinkedIn Post Inspector testen.
7. **Offene Punkte schließen:** `python build.py` listet am Ende alle offenen `[BITTE ERGÄNZEN]`-Stellen (derzeit
   Hosting im Datenschutz). Namen, Behörde, Kammer und UID im Impressum bestätigen lassen (siehe „Inhalte“) und die
   Rechtstexte juristisch prüfen lassen.
8. Alte Website: Vor dem Umschalten die alten URLs prüfen; wenn sie sich unterscheiden, 301-Weiterleitungen in `.htaccess` ergänzen.

**Andere Server:** nginx/IIS ignorieren `.htaccess`. Dort gleichwertig einrichten: Weiterleitung auf `https://www…`,
`error_page 404 /404.html`, die Header aus `.htaccess`, Cache-Zeiten (HTML kurz, Schriften 1 Jahr, CSS/JS 1 Woche) und
`contact.php` über PHP-FPM.

### Cloudflare Workers (automatisch bei jedem Push auf `main`)

Einmalig im Cloudflare-Dashboard: Workers & Pages → Worker `stolz-consulting` → Settings → Builds →
Repository `HerrrNielson/stolz-consulting` verbinden, Branch `main`, und eintragen:

- **Build command:** `python3 tools/dist.py` (baut alle Seiten, kopiert nur Auslieferbares nach `dist/`, schreibt `_headers`)
- **Deploy command:** `npx wrangler deploy` (lädt `dist/` laut `wrangler.jsonc` hoch)

Danach veröffentlicht jeder Push auf `main` die Seite (Status als Check am Commit auf GitHub); Pushes auf andere Branches erzeugen nur eine Vorschau-Version.
Lokal testen: `python tools/dist.py` und `npx wrangler dev` (Vorschau unter http://localhost:8787).

Unterschiede zu Apache: `.htaccess` und `contact.php` werden nicht ausgeführt. Die Header stehen in `tools/dist.py`
(→ `dist/_headers`, `dist/_redirects` für `/ru/`); die Weiterleitung auf `https://www…` wird in Cloudflare eingerichtet (SSL/TLS → „Always Use HTTPS“,
Rules → Redirect Rule „Redirect from root to WWW“). Das Kontaktformular fällt ohne PHP auf `mailto:` zurück.

## Qualitätssicherung (Paket 4)

Geprüft: alle Seiten bei 320/375/768/1440 px auf horizontalen Überlauf und abgeschnittenen Text (keine Funde),
Überschriftenhierarchie, Alt-Texte, tote interne Links, deutsche Reste in EN/FR, Farbkontraste, Formular- und
Popup-Bedienung (Tastatur, Esc, Fokus), keine externen Requests, CLS 0. Nicht automatisch prüfbar: Lighthouse (nicht
ausgeführt), echter Mailversand, `php -l`, Screenreader.

**Endprüfung (3.12.2026, Headless-Edge per Skript):** alle 22 Seiten bei 320/375/390/430/768/1024/1280/1440/1920 px
(auch mit `prefers-reduced-motion`): kein Überlauf, keine Wortbrüche außer an Bindestrichen, keine Konsolenfehler,
keine externen Requests; Links, Anker, Sprachumschalter, hreflang, canonical, Sitemap geprüft. Orientierungs-Check:
alle 32 Themenauswahlen × alle Antworten × 3 Sprachen (366 Durchläufe, Versand simuliert) plus Verhalten (Exklusivität,
Zurück/Ändern, Fokus, ESC, Fehlerfälle, Auslöser 40 s/50 %). Abkürzungen wie „z. B.“ setzt `build.py` mit geschütztem Leerzeichen.
