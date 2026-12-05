<?php

declare(strict_types=1);

// Start output buffering for HTML minification
ob_start();

// Alias page: runs dataConverterTool with a preset (see config/tools.php)
$toolId = 'xmlToJsonConverter';
$lang = 'de';
$featuresSectionTitle = 'Funktionen';
$resourcesSectionTitle = 'Nützliche Ressourcen';

$features = [
    'XML per Klick oder schon beim Tippen in JSON umwandeln',
    'Attribute bleiben in einem @attributes-Objekt erhalten',
    'Wiederholte Elemente werden zu JSON-Arrays',
    'Versteht CDATA, Entities und Namespace-Präfixe',
    'Einrückung mit 2 oder 4 Leerzeichen, Tabs oder kompakt',
    'Läuft komplett im Browser, es wird nichts hochgeladen'
];

$additionalSections = [
    [
        'title' => 'Wofür XML in JSON umwandeln?',
        'icon' => 'info-circle',
        'content' => <<<HTML
<p>XML steckt überall dort, wo Schnittstellen älter oder formeller sind: in <strong>SOAP</strong>-Webservices, <strong>RSS- und Atom-Feeds</strong>, XML-<strong>Sitemaps</strong>, Konfigurationsdateien von Maven oder Android und in Exporten aus ERP-, Buchhaltungs- oder Banksoftware, etwa bei der <strong>E-Rechnung</strong> im XRechnung-Format. Moderner Code erwartet dagegen JSON: JavaScript verarbeitet es direkt, REST-APIs liefern es, Dokumentdatenbanken speichern es.</p>
<p>Wenn Sie eine XML-Antwort in JSON umwandeln, erkennen Sie die Struktur auf einen Blick, können Testdaten anlegen oder prüfen, welche Felder eine Alt-Schnittstelle tatsächlich liefert, bevor Sie einen Parser schreiben. XML einfügen, umwandeln, dann das Ergebnis kopieren oder als <code>converted.json</code> herunterladen.</p>
HTML
    ],
    [
        'title' => 'So werden Elemente, Attribute und Text abgebildet',
        'icon' => 'diagram-3',
        'content' => <<<HTML
<p>XML kennt Dinge, die es in JSON nicht gibt. Jeder Konverter braucht deshalb Regeln, dieser arbeitet so:</p>
<ul>
  <li><strong>Wurzelelement:</strong> Sein Name entfällt, sein Inhalt wird zum obersten JSON-Objekt.</li>
  <li><strong>Attribute</strong> landen mit ihrem genauen Namen in einem Objekt <code>@attributes</code>.</li>
  <li><strong>Text:</strong> Ein Element, das nur Text enthält, wird zum String. Hat es zusätzlich Attribute, steht der Text unter <code>#text</code>.</li>
  <li><strong>Wiederholte Elemente</strong> gleichen Namens werden zu einem Array, ein einzelnes Element bleibt ein Objekt.</li>
  <li><strong>Leerraum</strong> aus der Einrückung wird ignoriert, Text an beiden Enden gekürzt.</li>
  <li><strong>CDATA</strong> gilt als normaler Text, Entities wie <code>&amp;amp;</code> werden aufgelöst, Kommentare und Processing Instructions fallen weg.</li>
  <li><strong>Namespaces:</strong> Präfixe bleiben Teil des Schlüssels (<code>soap:Body</code>), <code>xmlns</code>-Deklarationen erscheinen unter <code>@attributes</code>.</li>
</ul>
<p>Das JSON lässt sich mit 2 oder 4 Leerzeichen bzw. Tabs einrücken oder kompakt in einer Zeile ausgeben. Die Felder für Wurzel- und Elementnamen wirken nur in der Gegenrichtung JSON → XML.</p>
HTML
    ],
    [
        'title' => 'Beispiel: ein kleiner Buchkatalog',
        'icon' => 'code-slash',
        'content' => <<<HTML
<p>Zwei <code>book</code>-Elemente mit Attributen und ein CDATA-Abschnitt:</p>
<pre class="bg-body-secondary p-3 rounded"><code>&lt;?xml version="1.0" encoding="UTF-8"?&gt;
&lt;catalog&gt;
  &lt;book id="b1"&gt;
    &lt;title&gt;XML Basics&lt;/title&gt;
    &lt;price currency="EUR"&gt;19.90&lt;/price&gt;
  &lt;/book&gt;
  &lt;book id="b2"&gt;
    &lt;title&gt;&lt;![CDATA[Tips &amp; Tricks]]&gt;&lt;/title&gt;
    &lt;price&gt;9.50&lt;/price&gt;
  &lt;/book&gt;
&lt;/catalog&gt;</code></pre>
<p>Ergebnis mit 2 Leerzeichen Einrückung:</p>
<pre class="bg-body-secondary p-3 rounded"><code>{
  "book": [
    {
      "@attributes": {
        "id": "b1"
      },
      "title": "XML Basics",
      "price": {
        "@attributes": {
          "currency": "EUR"
        },
        "#text": "19.90"
      }
    },
    {
      "@attributes": {
        "id": "b2"
      },
      "title": "Tips &amp; Tricks",
      "price": "9.50"
    }
  ]
}</code></pre>
<p>Aus dem wiederholten <code>book</code> wurde ein Array, <code>id</code> steht unter <code>@attributes</code>, und der Preis mit Währungsattribut behält seinen Wert in <code>#text</code>. Der CDATA-Inhalt ist jetzt gewöhnlicher Text.</p>
HTML
    ],
    [
        'title' => 'Typische Stolperfallen',
        'icon' => 'exclamation-triangle',
        'content' => <<<HTML
<ul>
  <li><strong>Eins oder viele:</strong> Ein Feed mit nur einem <code>item</code> ergibt ein Objekt, mit zweien ein Array. Code, der das JSON liest, sollte beide Fälle abfangen.</li>
  <li><strong>Alles ist String:</strong> <code>&lt;age&gt;30&lt;/age&gt;</code> wird zu <code>"30"</code>, nicht zur Zahl 30, und auch <code>true</code> bleibt ein String. Ohne Schema kennt XML keine Datentypen.</li>
  <li><strong>Leere Elemente</strong> wie <code>&lt;note/&gt;</code> werden zum leeren Objekt <code>{}</code>.</li>
  <li><strong>Gemischter Inhalt:</strong> Bei <code>&lt;p&gt;Hallo &lt;b&gt;Welt&lt;/b&gt;&lt;/p&gt;</code> wird der Text in einem einzigen <code>#text</code> neben <code>b</code> gesammelt, seine Position geht verloren. Für HTML-ähnliche Dokumente ist JSON das falsche Ziel.</li>
  <li><strong>Ungültiges XML:</strong> Der Parser ist streng. Nicht geschlossene Tags, ein einzelnes <code>&amp;</code>, HTML-Entities wie <code>&amp;nbsp;</code> oder zwei Wurzelelemente führen zur Meldung „Ungültiges XML“ ohne Zeilenangabe. Finden Sie den Fehler nicht, prüfen Sie das XML zuerst mit einem Validator.</li>
</ul>
HTML
    ]
];

$usefulResources = [
    [
        'url' => 'https://de.wikipedia.org/wiki/Extensible_Markup_Language',
        'title' => 'Wikipedia: Extensible Markup Language',
        'description' => 'Überblick über XML, seinen Aufbau und typische Einsatzgebiete'
    ],
    [
        'url' => 'https://de.wikipedia.org/wiki/JavaScript_Object_Notation',
        'title' => 'Wikipedia: JavaScript Object Notation',
        'description' => 'Das JSON-Format und seine Datentypen im Überblick'
    ],
    [
        'url' => 'https://developer.mozilla.org/de/docs/Web/API/DOMParser',
        'title' => 'MDN: DOMParser',
        'description' => 'Die Browser-Schnittstelle, die XML-Text in ein Dokument zerlegt'
    ],
    [
        'url' => 'https://de.wikipedia.org/wiki/Namensraum_(XML)',
        'title' => 'Wikipedia: Namensraum (XML)',
        'description' => 'Wie Präfixe und xmlns-Deklarationen Elementnamen eindeutig machen'
    ],
    [
        'url' => 'https://www.w3.org/TR/xml/',
        'title' => 'W3C: Extensible Markup Language (XML) 1.0',
        'description' => 'Die offizielle XML-Spezifikation mit CDATA und Entities (auf Englisch)'
    ]
];

require_once __DIR__ . '/../../partials/tool-base.php';
