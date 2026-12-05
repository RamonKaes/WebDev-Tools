<?php

declare(strict_types=1);

// Start output buffering for HTML minification
ob_start();

// Alias page: runs codeFormatterTool with a preset (see config/tools.php)
$toolId = 'cssMinifier';
$lang = 'de';
$featuresSectionTitle = 'Funktionen';
$resourcesSectionTitle = 'Nützliche Ressourcen';

$features = [
    'CSS minifizieren: Kommentare raus, Leerraum zusammengefasst',
    'Strings bleiben unangetastet, letztes Semikolon entfällt',
    'Minifiziertes CSS mit einem Klick wieder lesbar machen',
    'Einrückung beim Formatieren: 2 oder 4 Leerzeichen oder Tab',
    'Automatisch beim Tippen, kopieren oder als .css speichern',
    'Läuft komplett im Browser, nichts wird hochgeladen'
];

$additionalSections = [
    [
        'title' => 'Was CSS-Minifizierung bringt',
        'icon' => 'file-earmark-zip',
        'content' => <<<HTML
<p>Stylesheets schreibt man für Menschen: mit Einrückung, Zeilenumbrüchen, Leerzeilen zwischen den Regeln und Kommentaren, die erklären, warum ein Workaround nötig ist. Der Browser braucht davon nichts. Beim <strong>Minifizieren</strong> fallen diese Zeichen weg. Die Datei wird kleiner und lädt schneller, die Seite sieht genauso aus wie vorher.</p>
<p>Wie viel Sie sparen, hängt vom Schreibstil ab. Gut kommentierter, großzügig eingerückter Code schrumpft oft um ein Viertel oder mehr, wie im Beispiel unten; bereits kompakter Code gewinnt wenig. Minifizierung ergänzt die <strong>gzip- oder Brotli-Komprimierung</strong> des Servers, ersetzt sie aber nicht: Die Komprimierung verkleinert wiederkehrende Muster, die Minifizierung entfernt Bytes, bevor überhaupt komprimiert wird. Nutzen Sie beides.</p>
HTML
    ],
    [
        'title' => 'So arbeitet dieser Minifier',
        'icon' => 'gear',
        'content' => <<<HTML
<p>Der Minifier liest Ihr Stylesheet der Reihe nach und unterscheidet Kommentare, Strings in Anführungszeichen und das CSS dazwischen. So kann er viel entfernen, ohne die Bedeutung des CSS zu ändern:</p>
<ul>
  <li>Kommentare <code>/* … */</code> werden entfernt.</li>
  <li>Zeilenumbrüche, Tabs und mehrfache Leerzeichen fallen zusammen; Leerzeichen rund um <code>{</code> <code>}</code> <code>;</code> <code>,</code> <code>&gt;</code> <code>~</code>, nach <code>:</code> und <code>(</code> sowie vor <code>)</code> verschwinden.</li>
  <li>Das letzte Semikolon eines Blocks entfällt: Aus <code>body { color: red; }</code> wird <code>body{color:red}</code>.</li>
  <li>Strings in Anführungszeichen bleiben unverändert, <code>content: "x , y ; { z }"</code> behält jedes Zeichen.</li>
  <li>Die Leerzeichen, die <code>calc()</code> rund um <code>+</code> und <code>-</code> braucht, bleiben stehen, <code>calc(100% - 2rem)</code> bleibt also gültig.</li>
</ul>
<p>Umbenannt, zusammengelegt oder verkürzt wird nichts: Farben wie <code>#ffffff</code>, Einheiten wie <code>0px</code> und doppelte Regeln bleiben, wie Sie sie geschrieben haben. Damit eignet sich das Tool für schnelle Einsparungen, Inline-Snippets in <code>&lt;style&gt;</code> und CSS, das Sie in ein CMS kopieren. Für maximale Kompression im Produktions-Build geht ein Minifier im Build-Schritt wie <strong>Lightning CSS</strong>, <strong>cssnano</strong> oder <strong>esbuild</strong> weiter.</p>
HTML
    ],
    [
        'title' => 'Beispiel: minifizieren und wieder formatieren',
        'icon' => 'code-slash',
        'content' => <<<HTML
<p>Dieses Stylesheet enthält einen Kommentar, eine Selektorliste und Einrückungen (121 Zeichen):</p>
<pre class="bg-body-secondary p-3 rounded"><code>/* Buttons */
.btn,
.btn-primary {
  padding: 8px 16px;
  color: #fff;
}

.nav &gt; a:hover {
  width: calc(100% - 2rem);
}</code></pre>
<p>Minifiziert wird daraus eine einzige Zeile mit 83 Zeichen:</p>
<pre class="bg-body-secondary p-3 rounded"><code>.btn,.btn-primary{padding:8px 16px;color:#fff}.nav&gt;a:hover{width:calc(100% - 2rem)}</code></pre>
<p>Um minifiziertes CSS zu lesen, stellen Sie den Modus auf <strong>Verschönern</strong>. Jede Regel und jede Deklaration steht dann in einer eigenen Zeile, eingerückt mit der gewählten Breite (hier 2 Leerzeichen). Weder der Kommentar noch die Leerzeichen nach den Doppelpunkten oder das letzte Semikolon kommen zurück; das Ergebnis ist lesbar, aber nicht identisch mit Ihrem Original:</p>
<pre class="bg-body-secondary p-3 rounded"><code>.btn, .btn-primary {
  padding:8px 16px;
  color:#fff
}
.nav&gt;a:hover {
  width:calc(100% - 2rem)
}</code></pre>
HTML
    ],
    [
        'title' => 'Tipps vor dem Deployment',
        'icon' => 'lightbulb',
        'content' => <<<HTML
<ul>
  <li><strong>Behalten Sie das Original.</strong> Bearbeiten Sie die lesbare Datei und minifizieren Sie eine Kopie. Dieses Tool erzeugt keine Source Maps; Build-Tools können eine <code>.map</code>-Datei schreiben, damit die DevTools Ihre Originalzeilen statt einer langen Zeile zeigen.</li>
  <li><strong>Auch Lizenzkommentare verschwinden.</strong> Kommentare, die mit <code>/*!</code> beginnen, werden wie alle anderen entfernt. Verlangt eine Lizenz den Hinweis, fügen Sie ihn von Hand wieder ein.</li>
  <li><strong>Leerzeichen vor dem Doppelpunkt.</strong> Schreiben Sie <code>color : #fff</code>, bleibt das Leerzeichen vor dem Doppelpunkt stehen (<code>a{color :#fff}</code>), weil sein Entfernen Selektoren wie <code>div :first-child</code> zerstören würde. Ohne dieses Leerzeichen geschrieben, sparen Sie das Byte.</li>
</ul>
HTML
    ]
];

$usefulResources = [
    [
        'url' => 'https://developer.mozilla.org/de/docs/Glossary/Minification',
        'title' => 'MDN: Minifizierung',
        'description' => 'Kurze Erklärung, was beim Minifizieren aus dem Code entfernt wird'
    ],
    [
        'url' => 'https://developer.mozilla.org/de/docs/Web/HTTP/Guides/Compression',
        'title' => 'MDN: Komprimierung in HTTP',
        'description' => 'Wie gzip und Brotli zusammen mit der Minifizierung Daten sparen'
    ],
    [
        'url' => 'https://developer.mozilla.org/de/docs/Web/CSS/Guides/Syntax/Comments',
        'title' => 'MDN: CSS-Kommentare',
        'description' => 'Wie Kommentare in CSS aufgebaut sind und wo sie stehen dürfen'
    ],
    [
        'url' => 'https://de.wikipedia.org/wiki/Cascading_Style_Sheets',
        'title' => 'Wikipedia: Cascading Style Sheets',
        'description' => 'Überblick über CSS, seine Syntax und Geschichte'
    ],
    [
        'url' => 'https://lightningcss.dev/',
        'title' => 'Lightning CSS',
        'description' => 'Schneller CSS-Minifier für den Build-Schritt in Produktionsprojekten (auf Englisch)'
    ]
];

require_once __DIR__ . '/../../partials/tool-base.php';
