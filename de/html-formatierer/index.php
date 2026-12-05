<?php

declare(strict_types=1);

// Start output buffering for HTML minification
ob_start();

// Alias page: runs codeFormatterTool with a preset (see config/tools.php)
$toolId = 'htmlFormatter';
$lang = 'de';
$featuresSectionTitle = 'Funktionen';
$resourcesSectionTitle = 'Nützliche Ressourcen';

$features = [
    'HTML formatieren: ein Tag pro Zeile, saubere Einrückung',
    'Einrückung mit 2 Leerzeichen, 4 Leerzeichen oder Tab',
    'Leere Elemente und selbstschließende SVG-Tags verschieben die Einrückung nicht',
    'Minifizieren entfernt Kommentare und Zeilenumbrüche wieder',
    'Ergebnis kopieren oder als .html-Datei herunterladen',
    'Läuft im Browser, Ausgabe als reiner Text, kein Upload'
];

$additionalSections = [
    [
        'title' => 'Wann Sie HTML formatieren sollten',
        'icon' => 'info-circle',
        'content' => <<<HTML
<p>HTML aus Build-Tools, CMS-Editoren, Newsletter-Baukästen oder dem Seitenquelltext steht oft in einer einzigen, endlos langen Zeile. Ein <strong>HTML-Formatierer</strong> setzt jedes Tag in eine eigene Zeile und rückt jede Verschachtelungsebene ein. So erkennen Sie sofort, welches Element in welchem steckt, finden ein fehlendes schließendes Tag und kopieren einzelne Blöcke sauber heraus.</p>
<p>Der Rückweg ist nur einen Klick entfernt: <strong>Minifizieren</strong> entfernt Kommentare und Zeilenumbrüche wieder, etwa bevor Sie ein Snippet in ein Template einfügen. Alles läuft in Ihrem Browser, das Markup wird nicht hochgeladen.</p>
HTML
    ],
    [
        'title' => 'So geht das Tool mit Ihrem Markup um',
        'icon' => 'list-nested',
        'content' => <<<HTML
<ul>
  <li><strong>Zeilenumbrüche:</strong> Eine neue Zeile beginnt dort, wo ein Tag endet und das nächste anfängt. Fließtext mit Inline-Tags bleibt zusammen, <code>&lt;p&gt;Hello &lt;strong&gt;world&lt;/strong&gt;!&lt;/p&gt;</code> also unverändert.</li>
  <li><strong>Elemente, die nur Text enthalten</strong>, etwa <code>&lt;li&gt;One&lt;/li&gt;</code> oder ein Custom Element wie <code>&lt;my-badge&gt;New&lt;/my-badge&gt;</code>, bleiben in einer Zeile und öffnen keine neue Ebene.</li>
  <li><strong>Leere Elemente</strong> (<code>br</code>, <code>img</code>, <code>input</code>, <code>meta</code>, <code>link</code>, <code>hr</code> und die übrigen Void-Elemente) sowie Tags mit <code>/&gt;</code> am Ende, etwa <code>&lt;path/&gt;</code>, <code>&lt;circle/&gt;</code> in SVG, erhöhen die Einrückung nie.</li>
  <li><strong>Kommentare und der DOCTYPE</strong> behalten ihre eigene Zeile.</li>
  <li><strong>Einrückung:</strong> standardmäßig 4 Leerzeichen, wahlweise 2 Leerzeichen oder ein Tab.</li>
  <li><strong>Sonst ändert sich nichts:</strong> Tag-Namen behalten ihre Schreibweise, Attribute ihre Reihenfolge und Anführungszeichen. Der Inhalt von <code>&lt;script&gt;</code> und <code>&lt;style&gt;</code> wird nicht umformatiert; dafür stellen Sie das Format auf CSS oder JavaScript um.</li>
</ul>
HTML
    ],
    [
        'title' => 'Beispiel: ein Formular formatieren und minifizieren',
        'icon' => 'code-slash',
        'content' => <<<HTML
<p>Eingabe in einer Zeile:</p>
<pre class="bg-body-secondary p-3 rounded"><code>&lt;form&gt;&lt;!-- Suche --&gt;&lt;label for="q"&gt;Suchen&lt;/label&gt;&lt;input id="q" name="q"&gt;&lt;button&gt;Los&lt;/button&gt;&lt;/form&gt;</code></pre>
<p>Ergebnis mit 2 Leerzeichen Einrückung:</p>
<pre class="bg-body-secondary p-3 rounded"><code>&lt;form&gt;
  &lt;!-- Suche --&gt;
  &lt;label for="q"&gt;Suchen&lt;/label&gt;
  &lt;input id="q" name="q"&gt;
  &lt;button&gt;Los&lt;/button&gt;
&lt;/form&gt;</code></pre>
<p>Wieder minifiziert, Kommentar und Zeilenumbrüche sind verschwunden:</p>
<pre class="bg-body-secondary p-3 rounded"><code>&lt;form&gt;&lt;label for="q"&gt;Suchen&lt;/label&gt;&lt;input id="q" name="q"&gt;&lt;button&gt;Los&lt;/button&gt;&lt;/form&gt;</code></pre>
HTML
    ],
    [
        'title' => 'Stolperfallen und Tipps',
        'icon' => 'exclamation-triangle',
        'content' => <<<HTML
<ul>
  <li><strong>Keine geschützten Bereiche:</strong> <code>&lt;pre&gt;</code>, <code>&lt;textarea&gt;</code>, <code>&lt;script&gt;</code> und <code>&lt;style&gt;</code> werden wie jedes andere Element behandelt. Beim Verschönern rutscht ein <code>&lt;code&gt;</code> innerhalb von <code>&lt;pre&gt;</code> in eine eigene, eingerückte Zeile, und der Browser zeigt den Block anders an. Beim Minifizieren wird jede Folge von Leerraum zu einem Leerzeichen, auch in <code>&lt;pre&gt;</code> und <code>&lt;textarea&gt;</code>; ein <code>//</code>-Kommentar in einem Inline-Script verschluckt dann den restlichen Code. Lagern Sie Scripts besser in eigene Dateien aus oder minifizieren Sie sie im JavaScript-Modus.</li>
  <li><strong>Leerzeichen zwischen Inline-Elementen:</strong> Minifizieren löscht Leerraum zwischen zwei Tags, aus <code>&lt;strong&gt;Hi&lt;/strong&gt; &lt;em&gt;there&lt;/em&gt;</code> wird <code>&lt;strong&gt;Hi&lt;/strong&gt;&lt;em&gt;there&lt;/em&gt;</code>, und die Wörter kleben zusammen. Verschönern bewirkt das Gegenteil: <code>&lt;span&gt;a&lt;/span&gt;&lt;span&gt;b&lt;/span&gt;</code> landet in zwei Zeilen, und der Browser zeigt dazwischen ein Leerzeichen.</li>
  <li><strong>Kommentare fallen beim Minifizieren weg</strong>, auch Conditional Comments wie <code>&lt;!--[if IE]&gt;</code>.</li>
  <li><strong>Kein Validator:</strong> Ein nicht geschlossenes Tag verschiebt die Einrückung aller folgenden Zeilen. Wirkt die Einrückung schief, prüfen Sie das Markup mit einem Validator.</li>
  <li><strong>Sicher auch mit fremdem HTML:</strong> Das Ergebnis erscheint als reiner Text in einem schreibgeschützten Feld. Das Markup wird nie gerendert, enthaltene Scripts laufen nicht.</li>
</ul>
HTML
    ]
];

$usefulResources = [
    [
        'url' => 'https://de.wikipedia.org/wiki/HTML-Element',
        'title' => 'Wikipedia: HTML-Element',
        'description' => 'Wie Elemente, Tags, Attribute und Verschachtelung in HTML zusammenspielen'
    ],
    [
        'url' => 'https://developer.mozilla.org/de/docs/Glossary/Void_element',
        'title' => 'MDN: Leere Elemente',
        'description' => 'Welche HTML-Elemente nie Inhalt und kein schließendes Tag haben'
    ],
    [
        'url' => 'https://developer.mozilla.org/de/docs/Web/CSS/Guides/Text/Whitespace',
        'title' => 'MDN: Umgang mit Leerzeichen',
        'description' => 'Warum Leerzeichen und Umbrüche zwischen Inline-Elementen sichtbar werden können'
    ],
    [
        'url' => 'https://html.spec.whatwg.org/multipage/syntax.html',
        'title' => 'HTML Living Standard: Syntax',
        'description' => 'Die offiziellen Regeln für Tags, Kommentare und leere Elemente (auf Englisch)'
    ],
    [
        'url' => 'https://validator.w3.org/',
        'title' => 'W3C Markup Validation Service',
        'description' => 'Findet nicht geschlossene Tags und andere Fehler im HTML (auf Englisch)'
    ]
];

require_once __DIR__ . '/../../partials/tool-base.php';
