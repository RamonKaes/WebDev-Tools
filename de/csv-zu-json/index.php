<?php

declare(strict_types=1);

// Start output buffering for HTML minification
ob_start();

// Alias page: runs dataConverterTool with a preset (see config/tools.php)
$toolId = 'csvToJsonConverter';
$lang = 'de';
$featuresSectionTitle = 'Funktionen';
$resourcesSectionTitle = 'Nützliche Ressourcen';

$features = [
    'CSV-Zeilen in ein JSON-Array aus Objekten umwandeln',
    'Komma, Semikolon oder Tab als Trennzeichen',
    'Kopfzeile wird zu JSON-Schlüsseln, sonst column1, column2 …',
    'Felder in Anführungszeichen mit Trennzeichen, Zeilenumbrüchen und doppelten Anführungszeichen',
    'Einrückung mit 2 oder 4 Leerzeichen, Tabs oder kompakt',
    'Läuft komplett im Browser, keine Daten werden hochgeladen'
];

$additionalSections = [
    [
        'title' => 'Wofür Sie CSV in JSON umwandeln',
        'icon' => 'table',
        'content' => <<<HTML
<p>Excel, DATEV, Shop-Systeme und Datenbanken exportieren Tabellen als CSV. Webanwendungen, REST-APIs und JavaScript arbeiten dagegen mit JSON. Wer eine Artikelliste in einen Online-Shop laden, Testdaten für eine API bauen oder eine Datenbank befüllen will, braucht deshalb oft genau diesen Zwischenschritt.</p>
<p>Der Konverter macht aus jeder Datenzeile ein JSON-Objekt und sammelt alle Objekte in einem Array. Die Spaltennamen aus der ersten Zeile werden zu Schlüsseln.</p>
HTML
    ],
    [
        'title' => 'Semikolon statt Komma: CSV aus dem deutschen Excel',
        'icon' => 'sliders',
        'content' => <<<HTML
<p>Weil im Deutschen das Komma das Dezimalzeichen ist, speichert Excel CSV-Dateien hierzulande meist mit <strong>Semikolon</strong> als Trennzeichen. Stellen Sie deshalb oben <em>Semikolon (;)</em> ein. So verhält sich das Tool:</p>
<ul>
<li><strong>Trennzeichen:</strong> Komma, Semikolon oder Tab. Andere Zeichen wie der senkrechte Strich <code>|</code> stehen nicht zur Wahl.</li>
<li><strong>Kopfzeile:</strong> standardmäßig aktiv. Ohne Kopfzeile heißen die Schlüssel <code>column1</code>, <code>column2</code> usw.</li>
<li><strong>Anführungszeichen nach RFC 4180:</strong> Ein Feld in <code>"…"</code> darf das Trennzeichen, Zeilenumbrüche und verdoppelte Anführungszeichen (<code>""</code>) enthalten.</li>
<li><strong>Leerzeilen</strong> werden übersprungen, Windows- und Unix-Zeilenenden funktionieren beide.</li>
<li><strong>Alle Werte bleiben Text.</strong> Aus <code>0,15</code> wird <code>"0,15"</code>, aus <code>01067</code> wird <code>"01067"</code>. Es wird nichts als Zahl interpretiert, Dezimalkommas und führende Nullen bei Postleitzahlen bleiben also erhalten.</li>
</ul>
HTML
    ],
    [
        'title' => 'Beispiel: Artikelliste mit Semikolon',
        'icon' => 'code-square',
        'content' => <<<HTML
<p>Ein typischer Export aus dem deutschen Excel, eingelesen mit Semikolon und aktivierter Kopfzeile:</p>
<pre class="bg-body-secondary p-3 rounded"><code>Artikel;Preis;Bestand
"Schraube; verzinkt";0,15;1200
Mutter M8;0,08;</code></pre>
<p>Ergebnis mit der Standard-Einrückung von 2 Leerzeichen:</p>
<pre class="bg-body-secondary p-3 rounded"><code>[
  {
    "Artikel": "Schraube; verzinkt",
    "Preis": "0,15",
    "Bestand": "1200"
  },
  {
    "Artikel": "Mutter M8",
    "Preis": "0,08",
    "Bestand": ""
  }
]</code></pre>
<p>Das Semikolon im ersten Artikelnamen bleibt erhalten, weil das Feld in Anführungszeichen steht. Das leere letzte Feld wird zu einem leeren String.</p>
HTML
    ],
    [
        'title' => 'Typische Stolperfallen',
        'icon' => 'exclamation-triangle',
        'content' => <<<HTML
<ul>
<li><strong>Falsches Trennzeichen:</strong> Hat jedes Objekt nur einen Schlüssel mit der ganzen Zeile, passt das Trennzeichen nicht. Wählen Sie das richtige und klicken Sie erneut auf Konvertieren.</li>
<li><strong>Leerzeichen nach dem Trennzeichen</strong> bleiben stehen: <code>Name; Ort</code> ergibt den Schlüssel <code>" Ort"</code>.</li>
<li><strong>Ungleich lange Zeilen:</strong> Fehlende Felder am Zeilenende fehlen im Objekt, überzählige landen unter dem Schlüssel <code>"undefined"</code>.</li>
<li><strong>Doppelte Spaltennamen:</strong> Die letzte Spalte mit diesem Namen gewinnt.</li>
<li><strong>Nicht geschlossenes Anführungszeichen:</strong> Der gesamte Rest wird als ein Feld gelesen, ohne Fehlermeldung.</li>
</ul>
HTML
    ]
];

$usefulResources = [
    [
        'url' => 'https://de.wikipedia.org/wiki/CSV_(Dateiformat)',
        'title' => 'Wikipedia: CSV (Dateiformat)',
        'description' => 'Aufbau von CSV-Dateien und warum im deutschsprachigen Raum das Semikolon üblich ist'
    ],
    [
        'url' => 'https://de.wikipedia.org/wiki/JavaScript_Object_Notation',
        'title' => 'Wikipedia: JavaScript Object Notation',
        'description' => 'Einführung in JSON, seine Datentypen und Syntax'
    ],
    [
        'url' => 'https://datatracker.ietf.org/doc/html/rfc4180',
        'title' => 'RFC 4180: CSV-Format',
        'description' => 'Die Spezifikation für Anführungszeichen, Trennzeichen und Zeilenumbrüche (auf Englisch)'
    ],
    [
        'url' => 'https://developer.mozilla.org/de/docs/Web/JavaScript/Reference/Global_Objects/JSON',
        'title' => 'MDN: JSON',
        'description' => 'Wie Sie das erzeugte JSON in JavaScript einlesen und ausgeben'
    ],
    [
        'url' => 'https://support.microsoft.com/de-de/office/importieren-oder-exportieren-von-textdateien-txt-oder-csv-5250ac4c-663c-47ce-937b-339e391393ba',
        'title' => 'Microsoft: Textdateien (.txt oder .csv) importieren oder exportieren',
        'description' => 'So speichern Sie eine Excel-Tabelle als CSV und ändern das Trennzeichen'
    ]
];

require_once __DIR__ . '/../../partials/tool-base.php';
