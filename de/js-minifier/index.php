<?php

declare(strict_types=1);

// Start output buffering for HTML minification
ob_start();

// Alias page: runs codeFormatterTool with a preset (see config/tools.php)
$toolId = 'jsMinifier';
$lang = 'de';
$featuresSectionTitle = 'Funktionen';
$resourcesSectionTitle = 'Nützliche Ressourcen';

$features = [
    'JavaScript mit Terser 5.31 minifizieren',
    'Entfernt Leerzeichen, Zeilenumbrüche und alle Kommentare',
    'Streicht unerreichbaren Code und unbenutzte lokale Variablen',
    'Variablen- und Funktionsnamen bleiben unverändert lesbar',
    'Ergebnis kopieren oder als .js-Datei herunterladen',
    'Verarbeitung im Browser, es wird nichts hochgeladen'
];

$additionalSections = [
    [
        'title' => 'Was beim Minifizieren von JavaScript passiert',
        'icon' => 'info-circle',
        'content' => <<<HTML
<p>Einrückungen, Leerzeilen und Kommentare sind für Menschen da, der Browser braucht sie nicht. Wer <strong>JavaScript minifiziert</strong>, entfernt genau diesen Ballast. Die Datei wird kleiner, lädt schneller und ist schneller geparst. Ein Minifier arbeitet meist in vier Schritten:</p>
<ul>
  <li><strong>Leerraum und Kommentare</strong> werden gestrichen.</li>
  <li><strong>Komprimierung:</strong> Der Code wird in eine kürzere, gleichwertige Form gebracht, etwa durch zusammengefasste Deklarationen oder überflüssige Klammern, die wegfallen.</li>
  <li><strong>Toter Code:</strong> Zweige, die nie ausgeführt werden, und nie genutzte lokale Variablen verschwinden.</li>
  <li><strong>Umbenennen (Mangling):</strong> Viele Minifier kürzen außerdem lokale Namen, aus <code>gesamtPreis</code> wird dann <code>t</code>.</li>
</ul>
<p>Dieses Tool erledigt die ersten drei Schritte. Das Umbenennen ist bewusst abgeschaltet.</p>
HTML
    ],
    [
        'title' => 'So arbeitet dieser Minifier',
        'icon' => 'gear',
        'content' => <<<HTML
<p>Beim ersten Minifizieren lädt die Seite <strong>Terser 5.31.0</strong> vom CDN jsDelivr. Das Script-Tag trägt einen Subresource-Integrity-Hash; wurde die Datei unterwegs verändert, verweigert der Browser sie. Danach läuft alles lokal in Ihrem Browser, Ihr Code verlässt den Rechner nicht.</p>
<ul>
  <li>Der <code>compress</code>-Schritt von Terser ist aktiv, einschließlich Entfernen von totem Code.</li>
  <li>Aufrufe von <code>console.*</code> und <code>debugger</code>-Anweisungen <strong>bleiben erhalten</strong>.</li>
  <li>Namen werden <strong>nicht verkürzt</strong>. Die Ausgabe bleibt lesbar und Fehlermeldungen zeigen Ihre eigenen Bezeichner, dafür ist sie etwas größer als mit Mangling.</li>
  <li><strong>Alle</strong> Kommentare fallen weg, auch Lizenzhinweise im Format <code>/*! … */</code>.</li>
  <li>Eine Source Map wird nicht erzeugt.</li>
</ul>
<p>Enthält der Code einen Syntaxfehler, gibt es keine Ausgabe, sondern die Fehlermeldung des Terser-Parsers. Lässt sich Terser nicht laden (offline, CDN blockiert), meldet das Tool einen Fehler; einen Ersatz-Minifier gibt es nicht. Versuchen Sie es dann einfach erneut.</p>
HTML
    ],
    [
        'title' => 'Beispiel',
        'icon' => 'code-slash',
        'content' => <<<HTML
<pre class="bg-body-secondary p-3 rounded"><code>/*! my-lib v1.0 | MIT */
// Preise aufsummieren
function total(items) {
  const debug = false;
  let sum = 0;
  for (const item of items) {
    sum += item.price;
  }
  if (debug) {
    console.log("sum", sum);
  }
  return sum;
}
console.log(total([{ price: 2 }, { price: 3 }]));</code></pre>
<p>Nach dem Minifizieren steht alles in einer Zeile. Beide Kommentare sind verschwunden, auch der Lizenzhinweis. Da <code>debug</code> immer <code>false</code> ist, entfernt Terser die Variable samt dem kompletten <code>if</code>-Block. Die geschweiften Klammern um den einzeiligen Schleifenrumpf entfallen ebenfalls. Das letzte <code>console.log</code> bleibt stehen, und <code>total</code>, <code>items</code>, <code>sum</code> sowie <code>item</code> behalten ihre Namen.</p>
HTML
    ],
    [
        'title' => 'Tipps vor dem Deployment',
        'icon' => 'lightbulb',
        'content' => <<<HTML
<ul>
  <li><strong>Original aufbewahren:</strong> Minifizierter Code lässt sich kaum pflegen. Ändern Sie immer die Quelldatei und minifizieren Sie neu.</li>
  <li><strong>Source Maps zum Debuggen:</strong> In einer Build-Pipeline sollte Ihr Bundler oder die Terser-CLI eine Source Map schreiben, damit die Entwicklertools die Originalzeilen anzeigen. Dieses Tool ist für schnelle Einzeldateien gedacht.</li>
  <li><strong>Lizenzkommentare:</strong> Verlangt eine Lizenz den Hinweis, setzen Sie ihn wieder an den Anfang der Ausgabe.</li>
  <li><strong>Globaler Code bleibt:</strong> Unbenutzte Funktionen und Variablen auf oberster Ebene werden nicht entfernt, denn ein anderes Script der Seite könnte sie verwenden.</li>
  <li><strong>Syntax:</strong> ES-Module (<code>import</code>/<code>export</code>) und moderne Sprachmittel funktionieren, soweit Terser 5.31 sie unterstützt. TypeScript und JSX müssen vorher zu JavaScript kompiliert werden.</li>
</ul>
HTML
    ]
];

$usefulResources = [
    [
        'url' => 'https://developer.mozilla.org/de/docs/Glossary/Minification',
        'title' => 'MDN: Minifizierung',
        'description' => 'Kurze Erklärung, was Minifizierung ist und wozu sie dient'
    ],
    [
        'url' => 'https://developer.mozilla.org/de/docs/Glossary/Source_map',
        'title' => 'MDN: Source Map',
        'description' => 'Wie Source Maps minifizierten Code mit den Originaldateien verknüpfen'
    ],
    [
        'url' => 'https://de.wikipedia.org/wiki/Toter_Code',
        'title' => 'Wikipedia: Toter Code',
        'description' => 'Was toter Code ist und warum Compiler und Minifier ihn entfernen'
    ],
    [
        'url' => 'https://terser.org/docs/api-reference/',
        'title' => 'Terser: API-Referenz',
        'description' => 'Offizielle Dokumentation des hier verwendeten Minifiers mit allen Optionen (auf Englisch)'
    ],
    [
        'url' => 'https://developer.mozilla.org/de/docs/Web/Security/Subresource_Integrity',
        'title' => 'MDN: Subresource Integrity',
        'description' => 'Wie Integritäts-Hashes Scripte von einem CDN absichern'
    ]
];

require_once __DIR__ . '/../../partials/tool-base.php';
