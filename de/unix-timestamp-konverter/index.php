<?php

declare(strict_types=1);

// Start output buffering for HTML minification
ob_start();

// Alias page: runs the Data Converter in timestamp mode (see config/tools.php)
$toolId = 'unixTimestampConverter';
$lang = 'de';
$featuresSectionTitle = 'Funktionen';
$resourcesSectionTitle = 'Nützliche Ressourcen';

$features = [
    'Unix-Timestamps in lesbare Daten umrechnen (UTC)',
    'Daten zurück in Unix-Timestamps umrechnen',
    'Sekunden und Millisekunden',
    'Aktueller Unix-Timestamp, sekündlich aktualisiert',
    'Automatische Umrechnung beim Tippen',
    'Läuft komplett im Browser, nichts wird hochgeladen'
];

$additionalSections = [
    [
        'title' => 'Was ist ein Unix-Timestamp?',
        'icon' => 'info-circle',
        'content' => <<<HTML
<p>
  Ein <strong>Unix-Timestamp</strong> (auch <em>Unixzeit</em>, <em>Epoch-Zeit</em> oder <em>POSIX-Zeit</em>) zählt
  die Sekunden seit dem <strong>1. Januar 1970, 00:00:00 UTC</strong>, der sogenannten Unix-Epoche.
  Der Timestamp <code>1700000000</code> entspricht zum Beispiel <code>2023-11-14 22:13:20 UTC</code>.
</p>
<p>
  Weil er eine einzige Zahl ohne Zeitzone ist, steht ein Timestamp überall auf der Welt für denselben Moment.
  Deshalb speichern Datenbanken, Logdateien, APIs und JWT-Tokens (<code>iat</code>, <code>exp</code>)
  Zeitpunkte meist so. Erst bei der Anzeige wird daraus eine lokale Uhrzeit.
</p>
HTML
    ],
    [
        'title' => 'Sekunden oder Millisekunden?',
        'icon' => 'stopwatch',
        'content' => <<<HTML
<p>Nicht jedes System zählt in Sekunden. Meist verrät die Anzahl der Stellen, welche Einheit vorliegt:</p>
<ul>
  <li><strong>10 Stellen</strong>, z. B. <code>1700000000</code>: Sekunden. So rechnen Unix, PHP <code>time()</code>, Python <code>time.time()</code>, MySQL und JWT.</li>
  <li><strong>13 Stellen</strong>, z. B. <code>1700000000000</code>: Millisekunden. So rechnen JavaScript <code>Date.now()</code>, Java <code>System.currentTimeMillis()</code> und viele JSON-APIs.</li>
</ul>
<p>
  Wählen Sie über dem Eingabefeld die passende Einheit. Mit der falschen liegt das Ergebnis um den Faktor 1000 daneben:
  <code>1700000000</code> als Millisekunden gelesen ergibt den 20. Januar 1970.
</p>
HTML
    ],
    [
        'title' => 'Den aktuellen Timestamp im Code ermitteln',
        'icon' => 'code-slash',
        'content' => <<<HTML
<p>Der aktuelle Unix-Timestamp in Sekunden, in den gängigsten Sprachen:</p>
<pre class="bg-body-secondary p-3 rounded"><code>// JavaScript (Node.js, browser)
Math.floor(Date.now() / 1000)

# Python
import time
int(time.time())

// PHP
time();

# Bash / Linux / macOS
date +%s

-- MySQL
SELECT UNIX_TIMESTAMP();

-- PostgreSQL
SELECT EXTRACT(EPOCH FROM now())::bigint;</code></pre>
HTML
    ],
    [
        'title' => 'Typische Fehler',
        'icon' => 'exclamation-triangle',
        'content' => <<<HTML
<ul>
  <li><strong>Zeitzonen:</strong> Ein Timestamp ist immer UTC. Dieses Tool zeigt Ergebnisse in UTC und liest Daten ohne Zeitzone als UTC. Für deutsche Ortszeit hängen Sie den Versatz an, z. B. <code>2023-11-14T23:13:20+01:00</code> (Winterzeit) oder <code>+02:00</code> (Sommerzeit).</li>
  <li><strong>Sekunden statt Millisekunden:</strong> Ein Datum im Jahr 1970 oder Zehntausende Jahre in der Zukunft bedeutet fast immer die falsche Einheit.</li>
  <li><strong>Das Jahr-2038-Problem:</strong> Systeme, die Timestamps als vorzeichenbehaftete 32-Bit-Zahl speichern, laufen nach <code>2147483647</code> über, also am 19. Januar 2038 um 03:14:07 UTC. Neuer Code sollte 64-Bit-Zahlen verwenden.</li>
  <li><strong>Schaltsekunden:</strong> Die Unixzeit ignoriert sie, jeder Tag hat genau 86.400 Sekunden. Im Alltag spielt das keine Rolle.</li>
</ul>
HTML
    ]
];

$usefulResources = [
    [
        'url' => 'https://de.wikipedia.org/wiki/Unixzeit',
        'title' => 'Wikipedia: Unixzeit',
        'description' => 'Einführung in die Unixzeit, ihre Geschichte und den Umgang mit Schaltsekunden'
    ],
    [
        'url' => 'https://pubs.opengroup.org/onlinepubs/9799919799/basedefs/V1_chap04.html',
        'title' => 'POSIX: Seconds Since the Epoch',
        'description' => 'Die offizielle Definition der Unixzeit im POSIX-Standard (Abschnitt 4, englisch)'
    ],
    [
        'url' => 'https://developer.mozilla.org/de/docs/Web/JavaScript/Reference/Global_Objects/Date/now',
        'title' => 'MDN: Date.now()',
        'description' => 'Wie JavaScript die aktuelle Zeit in Millisekunden liefert'
    ],
    [
        'url' => 'https://de.wikipedia.org/wiki/Jahr-2038-Problem',
        'title' => 'Wikipedia: Jahr-2038-Problem',
        'description' => 'Warum 32-Bit-Timestamps im Januar 2038 überlaufen'
    ],
    [
        'url' => 'https://datatracker.ietf.org/doc/html/rfc3339',
        'title' => 'RFC 3339: Date and Time on the Internet',
        'description' => 'Das auf ISO 8601 basierende Datumsformat der meisten APIs (englisch)'
    ]
];

require_once __DIR__ . '/../../partials/tool-base.php';
