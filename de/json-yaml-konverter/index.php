<?php

declare(strict_types=1);

// Start output buffering for HTML minification
ob_start();

// Alias page: runs dataConverterTool with a preset (see config/tools.php)
$toolId = 'jsonYamlConverter';
$lang = 'de';
$featuresSectionTitle = 'Funktionen';
$resourcesSectionTitle = 'Nützliche Ressourcen';

$features = [
    'JSON in YAML umwandeln und YAML zurück in JSON',
    'YAML im Blockstil mit zwei Leerzeichen Einrückung',
    'Setzt Anführungszeichen, wo YAML sonst falsch liest, etwa bei „yes“, „8080“ oder „nginx:1.27“',
    'Liest Kommentare, Strings in Anführungszeichen, verschachtelte Listen und Objektlisten',
    'JSON-Ausgabe mit 2 oder 4 Leerzeichen, Tab oder kompakt',
    'Läuft komplett im Browser, nichts wird hochgeladen'
];

$additionalSections = [
    [
        'title' => 'JSON und YAML: Wann Sie umwandeln müssen',
        'icon' => 'info-circle',
        'content' => <<<HTML
<p><strong>YAML</strong> enthält dieselben Daten wie <strong>JSON</strong> (Objekte, Listen, Strings, Zahlen, Wahrheitswerte und null), gliedert sie aber über Einrückung statt Klammern und erlaubt Kommentare. Deshalb stehen Konfigurationen meist in YAML: <strong>Kubernetes-Manifeste</strong>, die <strong>docker-compose.yml</strong>, Workflows für <strong>GitHub Actions</strong> und viele <strong>OpenAPI</strong>-Spezifikationen.</p>
<p>APIs und Skripte arbeiten dagegen mit JSON. JSON in YAML umwandeln lohnt sich, wenn eine API-Antwort in ein Manifest wandern soll; den umgekehrten Weg brauchen Sie, wenn Code oder ein System, das nur JSON annimmt, Ihre Konfiguration verarbeiten soll. Die Seite startet mit JSON → YAML, YAML → JSON finden Sie im selben Auswahlfeld.</p>
HTML
    ],
    [
        'title' => 'So schreibt der Konverter YAML',
        'icon' => 'gear',
        'content' => <<<HTML
<ul>
  <li><strong>Einrückung:</strong> immer zwei Leerzeichen pro Ebene, Listeneinträge stehen eingerückt unter ihrem Schlüssel. Die Einstellung „Einrückung“ wirkt nur auf die JSON-Ausgabe (YAML → JSON).</li>
  <li><strong>Anführungszeichen:</strong> Ein String bekommt sie nur, wenn ein YAML-Parser ihn sonst anders lesen würde: zahlenähnliche Werte (<code>"8080"</code>, <code>"3.8"</code>), Wörter wie <code>"yes"</code>, <code>"no"</code>, <code>"on"</code>, <code>"off"</code>, <code>"true"</code> oder <code>"null"</code>, leere Strings und alles mit <code>:</code>, <code>#</code> oder Anführungszeichen. Für Schlüssel gilt dieselbe Regel.</li>
  <li><strong>Zeilenumbrüche</strong> bleiben als <code>\n</code> in doppelten Anführungszeichen erhalten; Blöcke mit <code>|</code> oder <code>&gt;</code> schreibt der Konverter nicht.</li>
  <li><strong>Leere Objekte und Listen</strong> werden zu <code>{}</code> und <code>[]</code>.</li>
</ul>
HTML
    ],
    [
        'title' => 'Beispiel: ein Service aus docker-compose',
        'icon' => 'code-slash',
        'content' => <<<HTML
<p>Aus diesem JSON</p>
<pre class="bg-body-secondary p-3 rounded"><code>{"services":{"web":{"image":"nginx:1.27","ports":["8080:80"],"environment":{"DEBUG":"false"},"restart":"always"}}}</code></pre>
<p>wird dieses YAML:</p>
<pre class="bg-body-secondary p-3 rounded"><code>services:
  web:
    image: "nginx:1.27"
    ports:
      - "8080:80"
    environment:
      DEBUG: "false"
    restart: always</code></pre>
<p>Image-Tag und Port-Zuordnung stehen wegen des Doppelpunkts in Anführungszeichen, und <code>"false"</code> bleibt ein String, statt zum Wahrheitswert zu werden. Wechseln Sie auf YAML → JSON und fügen das Ergebnis wieder ein, erhalten Sie dieselben Daten als JSON zurück.</p>
HTML
    ],
    [
        'title' => 'YAML in JSON: Was der Parser versteht',
        'icon' => 'exclamation-triangle',
        'content' => <<<HTML
<p>Der YAML-Leser deckt ab, was typische Konfigurationsdateien enthalten: verschachtelte Mappings, Listen (auch auf derselben Einrückung wie ihr Schlüssel), Objektlisten wie <code>- name: web</code>, Kommentare, Strings in einfachen und doppelten Anführungszeichen, Werte mit Doppelpunkt wie <code>nginx:1.27</code>, <code>true</code>/<code>false</code>, <code>null</code>/<code>~</code>, ganze Zahlen, Dezimalzahlen und einfache Inline-Listen wie <code>[main, dev]</code>. Ein vollständiger YAML-Parser ist er nicht:</p>
<ul>
  <li><strong>Anker, Aliase und Merge-Keys</strong> (<code>&amp;base</code>, <code>*base</code>, <code>&lt;&lt;:</code>) werden nicht aufgelöst: Sie bleiben als Text stehen oder führen zu einem Fehler.</li>
  <li><strong>Block-Scalars</strong> (<code>|</code> und <code>&gt;</code>), wie sie oft in <code>run:</code>-Schritten stehen, brechen mit einem Einrückungsfehler ab.</li>
  <li><strong>Inline-Objekte</strong> wie <code>{a: 1}</code> bleiben ein String, und ein Komma in einem Listeneintrag mit Anführungszeichen teilt den Eintrag.</li>
  <li><strong>Mehrere Dokumente:</strong> Trenner <code>---</code> werden übersprungen, die Dokumente landen also in einem einzigen Objekt.</li>
  <li><strong>Typen:</strong> Nur kleingeschriebenes <code>true</code> und <code>false</code> wird zum Wahrheitswert; <code>yes</code>, <code>on</code>, <code>True</code>, <code>1e5</code>, <code>0x1F</code> und Datumsangaben bleiben Strings.</li>
</ul>
<p>Für Dateien, die auf diese Funktionen angewiesen sind, nehmen Sie besser eine vollständige YAML-Bibliothek.</p>
HTML
    ]
];

$usefulResources = [
    [
        'url' => 'https://de.wikipedia.org/wiki/YAML',
        'title' => 'Wikipedia: YAML',
        'description' => 'Überblick über Syntax, Geschichte und Einsatzgebiete von YAML'
    ],
    [
        'url' => 'https://yaml.org/spec/1.2.2/',
        'title' => 'YAML 1.2.2 Specification',
        'description' => 'Die offizielle YAML-Spezifikation mit Ankern, Block-Scalars und Typregeln (auf Englisch)'
    ],
    [
        'url' => 'https://developer.mozilla.org/de/docs/Web/JavaScript/Reference/Global_Objects/JSON',
        'title' => 'MDN: JSON',
        'description' => 'Wie JavaScript JSON mit JSON.parse() und JSON.stringify() liest und schreibt'
    ],
    [
        'url' => 'https://docs.github.com/de/actions/writing-workflows/workflow-syntax-for-github-actions',
        'title' => 'GitHub Docs: Workflowsyntax für GitHub Actions',
        'description' => 'Referenz der YAML-Schlüssel in Workflow-Dateien von GitHub Actions'
    ],
    [
        'url' => 'https://docs.docker.com/reference/compose-file/',
        'title' => 'Docker: Compose file reference',
        'description' => 'Aufbau und Schlüssel der docker-compose.yml (auf Englisch)'
    ]
];

require_once __DIR__ . '/../../partials/tool-base.php';
