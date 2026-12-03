<?php
/**
 * Stolz Consulting – Kontaktformular-Handler
 * Versendet die Anfrage per mail() an die unten hinterlegte Adresse.
 * Voraussetzung: PHP-Hosting mit funktionierendem Mailversand (noch auf dem Zielserver zu testen).
 *
 * - Antwort immer als JSON: {"ok": true|false, "code": "...", "message": "..."} – "message" in der
 *   Sprache des Formulars (de/en/fr). Die Website-Texte stehen zusätzlich in i18n/<sprache>.py.
 * - Pflichtfelder: name, email, message, consent. Honeypot-Feld: "website" (muss leer bleiben).
 * - Header-Injection: Zeilenumbrüche in Name/E-Mail/Betreff führen zur Ablehnung; im Mail-Header
 *   stehen nur feste Werte bzw. die validierte E-Mail-Adresse.
 * - Orientierungs-Check (Popup, assets/js/analyse.js): gleiche Felder plus source=analyse, analyse_topics
 *   (kommagetrennte IDs), analyse_phase, analyse_size. Die Nachricht ist dort optional. IDs werden nur über
 *   die Whitelists unten in Klartext (Deutsch) für die Mail übersetzt; unbekannte Werte werden ignoriert.
 * RECHTLICH/DATENSCHUTZ: von Fachperson zu prüfen (Einwilligungsnachweis, Speicherdauer der Mails).
 */

header('Content-Type: application/json; charset=utf-8');
header('X-Content-Type-Options: nosniff');
header('Cache-Control: no-store');

const RECIPIENT = 'office@stolz-consulting.net';
const FROM      = 'no-reply@stolz-consulting.net';

const MESSAGES = [
    'de' => [
        'ok'      => 'Vielen Dank, Ihre Nachricht ist bei mir eingegangen.',
        'invalid' => 'Bitte füllen Sie alle Pflichtfelder aus, geben Sie eine gültige E-Mail-Adresse an und bestätigen Sie die Datenschutzerklärung.',
        'error'   => 'Die Nachricht konnte leider nicht gesendet werden. Bitte versuchen Sie es später noch einmal oder schreiben Sie direkt an office@stolz-consulting.net.',
    ],
    'en' => [
        'ok'      => 'Thank you, your message has reached me.',
        'invalid' => 'Please fill in all required fields, enter a valid email address and confirm the privacy policy.',
        'error'   => 'Unfortunately, your message could not be sent. Please try again later or write directly to office@stolz-consulting.net.',
    ],
    'fr' => [
        'ok'      => "Merci, votre message m’est bien parvenu.",
        'invalid' => "Veuillez remplir tous les champs obligatoires, indiquer une adresse e-mail valide et confirmer la politique de confidentialité.",
        'error'   => "Votre message n’a malheureusement pas pu être envoyé. Veuillez réessayer plus tard ou écrire directement à office@stolz-consulting.net.",
    ],
];

// Orientierungs-Check: erlaubte IDs -> Klartext für die Mail an die Beraterin (immer Deutsch)
const ANALYSE_TOPICS = [
    'controlling'   => 'Controlling und Finanzsteuerung',
    'finanzierung'  => 'Finanzierung',
    'international' => 'Wachstum und Internationalisierung',
    'erp'           => 'ERP und IT-Prozesse',
    'training'      => 'Schulung und Training',
    'unklar'        => 'Noch unklar',
];
// Antworten der Folgefrage, wortgleich wie in i18n/analyse_de.py: Frage (Themen-ID bzw. "multi" ab zwei Themen) -> Antwort-ID
const ANALYSE_ANSWERS = [
    'controlling' => [
        'plan' => 'Ich plane den Aufbau oder Umbau noch',
        'act' => 'Es gibt konkreten Handlungsbedarf',
        'second' => 'Ich suche eine zweite Meinung zu bestehenden Lösungen',
    ],
    'finanzierung' => [
        'plan' => 'Ich plane noch und sondiere Möglichkeiten',
        'act' => 'Es steht eine konkrete Entscheidung an',
        'second' => 'Ich möchte ein bestehendes Angebot oder Konzept gegenprüfen',
    ],
    'international' => [
        'plan' => 'Ich überlege noch, ob und wie',
        'act' => 'Es gibt konkrete Pläne oder Handlungsbedarf',
        'second' => 'Ich suche eine zweite Meinung zu bestehenden Plänen',
    ],
    'erp' => [
        'plan' => 'Ich plane eine Einführung oder Änderung noch',
        'act' => 'Es gibt konkreten Handlungsbedarf im laufenden Betrieb',
        'second' => 'Ich suche eine zweite Meinung zu einer Lösung oder einem Angebot',
    ],
    'training' => [
        'plan' => 'Ich plane noch und sammle Ideen',
        'act' => 'Es gibt einen konkreten Bedarf oder Termin',
        'assess' => 'Ich suche eine Einschätzung zu Inhalt und Format',
    ],
    'unklar' => [
        'first' => 'Eine erste Einordnung meiner Situation',
        'second' => 'Eine zweite Meinung',
        'info' => 'Ich möchte mich zunächst informieren',
    ],
    'multi' => [
        'plan' => 'Ich plane noch und sondiere Möglichkeiten',
        'act' => 'Bei mindestens einem Thema gibt es konkreten Handlungsbedarf',
        'second' => 'Ich suche eine zweite Meinung zu bestehenden Überlegungen oder Lösungen',
        'prio' => 'Ich möchte zuerst klären, was Vorrang hat',
    ],
];
const ANALYSE_SIZES = [
    'micro' => 'Kleinstunternehmen',
    'sme'   => 'KMU bis 249 Mitarbeitende',
    'large' => 'Größeres Unternehmen',
];

function respond(int $status, bool $ok, string $code, string $lang): void {
    http_response_code($status);
    $key = $ok ? 'ok' : ($code === 'invalid' ? 'invalid' : 'error');
    echo json_encode(['ok' => $ok, 'code' => $code, 'message' => MESSAGES[$lang][$key]], JSON_UNESCAPED_UNICODE);
    exit;
}

function field(string $key, int $max = 500): string {
    $v = $_POST[$key] ?? '';
    if (!is_string($v)) {
        return '';
    }
    $v = trim(str_replace("\0", '', $v));
    return mb_substr($v, 0, $max);
}

date_default_timezone_set('Europe/Vienna'); // Zeitstempel der Einwilligung in Ortszeit

$rawLang = field('lang', 2);
$lang    = array_key_exists($rawLang, MESSAGES) ? $rawLang : 'de';

if (($_SERVER['REQUEST_METHOD'] ?? '') !== 'POST') {
    header('Allow: POST');
    respond(405, false, 'method', $lang);
}

// Honeypot gegen Spam-Bots: scheinbarer Erfolg, es wird nichts versendet
if (field('website', 200) !== '') {
    respond(200, true, 'ok', $lang);
}

$name    = field('name', 120);
$company = field('company', 160);
$email   = field('email', 160);
$phone   = field('phone', 60);
$subject = field('subject', 160);
$message = field('message', 5000);
$consent = field('consent', 5) !== '';
$analyse = field('source', 20) === 'analyse';

// Header-Injection: einzeilige Felder dürfen keine Zeilenumbrüche enthalten -> ablehnen
foreach ([$name, $company, $email, $phone, $subject] as $single) {
    if (preg_match('/[\r\n]/', $single)) {
        respond(422, false, 'invalid', $lang);
    }
}

// Beim Orientierungs-Check ist die Nachricht optional
if ($name === '' || ($message === '' && !$analyse) || !$consent || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
    respond(422, false, 'invalid', $lang);
}

$topics = [];
$ids    = [];
if ($analyse) {
    foreach (explode(',', field('analyse_topics', 120)) as $id) {
        if (isset(ANALYSE_TOPICS[$id]) && !in_array(ANALYSE_TOPICS[$id], $topics, true)) {
            $topics[] = ANALYSE_TOPICS[$id];
            $ids[]    = $id;
        }
    }
    // Welche Folgefrage wurde gestellt? (wie followUp() in analyse.js)
    $question = count($ids) > 1 ? 'multi' : ($ids[0] ?? '');
    $phase = ANALYSE_ANSWERS[$question][field('analyse_phase', 20)] ?? '-';
    $size  = ANALYSE_SIZES[field('analyse_size', 20)] ?? '-';
    $subject = 'Orientierungsgespräch (Orientierungs-Check)';
}

$mailSubject = 'Website-Anfrage' . ($subject !== '' ? ': ' . $subject : '') . ' (' . strtoupper($lang) . ')';

$body  = "Neue Anfrage über stolz-consulting.net\n\n";
$body .= "Name:        $name\n";
$body .= "Unternehmen: " . ($company !== '' ? $company : '-') . "\n";
$body .= "E-Mail:      $email\n";
$body .= "Telefon:     " . ($phone !== '' ? $phone : '-') . "\n";
$body .= "Sprache:     " . strtoupper($lang) . "\n";
$body .= "Einwilligung Datenschutzerklärung: ja (" . date('Y-m-d H:i:s T') . ")\n\n";
if ($analyse) {
    $body .= "--- Orientierungs-Check (Angaben des Besuchers) ---\n";
    $body .= "Thema(en):    " . ($topics ? implode('; ', $topics) : '-') . "\n";
    $body .= "Situation:    $phase\n";
    $body .= "Größe:        $size\n";
    $body .= "Wunsch:       unverbindliches Orientierungsgespräch\n\n";
}
$body .= "Nachricht:\n" . ($message !== '' ? $message : '-') . "\n";

$headers = [
    'From: Stolz Consulting Website <' . FROM . '>',
    'Reply-To: ' . $email,
    'MIME-Version: 1.0',
    'Content-Type: text/plain; charset=utf-8',
    'X-Mailer: PHP/' . phpversion(),
];

$sent = mail(
    RECIPIENT,
    '=?UTF-8?B?' . base64_encode($mailSubject) . '?=',
    $body,
    implode("\r\n", $headers)
);

if ($sent) {
    respond(200, true, 'ok', $lang);
}
respond(500, false, 'send', $lang);
