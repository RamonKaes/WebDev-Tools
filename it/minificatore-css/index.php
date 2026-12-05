<?php

declare(strict_types=1);

// Start output buffering for HTML minification
ob_start();

// Alias page: runs codeFormatterTool with a preset (see config/tools.php)
$toolId = 'cssMinifier';
$lang = 'it';
$featuresSectionTitle = 'Funzionalità';
$resourcesSectionTitle = 'Risorse utili';

$features = [
    'Minificare CSS: rimuove commenti e spazi superflui',
    'Stringhe intatte, ultimo punto e virgola eliminato',
    'Riformatta il CSS minificato con un clic',
    'Indentazione in formattazione: 2 spazi, 4 spazi o tab',
    'Formattazione automatica mentre scrivi, copia o scarica come .css',
    'Funziona interamente nel tuo browser, nulla viene caricato'
];

$additionalSections = [
    [
        'title' => 'Cosa fai risparmiare minificando il CSS',
        'icon' => 'file-earmark-zip',
        'content' => <<<HTML
<p>I fogli di stile si scrivono per le persone: indentazione, a capo, righe vuote tra le regole e commenti che spiegano perché serve un workaround. Al browser non serve nulla di tutto questo. <strong>Minificare</strong> toglie quei caratteri: il file diventa più leggero e si scarica prima, mentre la pagina resta identica.</p>
<p>Quanto risparmi dipende da come è scritto il CSS. Un codice ben commentato e con indentazione abbondante spesso si riduce di un quarto o più, come nell’esempio qui sotto; un codice già compatto guadagna poco. La minificazione <strong>si somma alla compressione gzip o Brotli</strong> del server, non la sostituisce: la compressione riduce gli schemi ripetuti, la minificazione elimina byte prima ancora della compressione. Usale entrambe.</p>
HTML
    ],
    [
        'title' => 'Come funziona questo minificatore',
        'icon' => 'gear',
        'content' => <<<HTML
<p>Il minificatore legge il tuo foglio di stile in ordine e distingue commenti, stringhe tra virgolette e il CSS che sta in mezzo. Così può togliere molto senza cambiare il significato del CSS:</p>
<ul>
  <li>rimuove i commenti <code>/* … */</code></li>
  <li>riduce a capo, tab e spazi ripetuti; spariscono gli spazi intorno a <code>{</code> <code>}</code> <code>;</code> <code>,</code> <code>&gt;</code> <code>~</code>, dopo <code>:</code> e <code>(</code> e prima di <code>)</code></li>
  <li>elimina l’ultimo punto e virgola di ogni blocco: <code>body { color: red; }</code> diventa <code>body{color:red}</code></li>
  <li>copia le stringhe tra virgolette senza modifiche, quindi <code>content: "x , y ; { z }"</code> mantiene ogni carattere</li>
  <li>lascia gli spazi che servono a <code>calc()</code> intorno a <code>+</code> e <code>-</code>, così <code>calc(100% - 2rem)</code> resta valido</li>
</ul>
<p>Niente viene rinominato, unito o accorciato: colori come <code>#ffffff</code>, unità come <code>0px</code> e regole duplicate restano come li hai scritti. Lo strumento è quindi adatto a risparmi rapidi, frammenti dentro <code>&lt;style&gt;</code> e CSS da incollare in un CMS. Per la massima compressione nelle build di produzione, un minificatore nella fase di build come <strong>Lightning CSS</strong>, <strong>cssnano</strong> o <strong>esbuild</strong> va oltre.</p>
HTML
    ],
    [
        'title' => 'Esempio: minificare e riformattare',
        'icon' => 'code-slash',
        'content' => <<<HTML
<p>Questo foglio di stile contiene un commento, un elenco di selettori e l’indentazione (121 caratteri):</p>
<pre class="bg-body-secondary p-3 rounded"><code>/* Pulsanti */
.btn,
.btn-primary {
  padding: 8px 16px;
  color: #fff;
}

.nav &gt; a:hover {
  width: calc(100% - 2rem);
}</code></pre>
<p>Minificato, diventa una sola riga di 83 caratteri:</p>
<pre class="bg-body-secondary p-3 rounded"><code>.btn,.btn-primary{padding:8px 16px;color:#fff}.nav&gt;a:hover{width:calc(100% - 2rem)}</code></pre>
<p>Per leggere CSS minificato, passa alla modalità <strong>Abbellisci</strong>. Ogni regola e ogni dichiarazione torna su una riga propria, con l’indentazione che scegli (qui 2 spazi). Non tornano né il commento, né gli spazi dopo i due punti, né l’ultimo punto e virgola: il risultato è leggibile, ma non identico all’originale:</p>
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
        'title' => 'Consigli prima della pubblicazione',
        'icon' => 'lightbulb',
        'content' => <<<HTML
<ul>
  <li><strong>Conserva l’originale.</strong> Modifica il file leggibile e minifica una copia. Questo strumento non crea source map; gli strumenti di build possono scrivere un file <code>.map</code> così che i DevTools mostrino le tue righe originali invece di un’unica riga lunga.</li>
  <li><strong>Spariscono anche i commenti di licenza.</strong> I commenti che iniziano con <code>/*!</code> vengono rimossi come tutti gli altri. Se una licenza richiede l’avviso, aggiungilo di nuovo a mano.</li>
  <li><strong>Spazio prima dei due punti.</strong> Nelle dichiarazioni sparisce: <code>color : #fff</code> diventa <code>color:#fff</code>. Nei selettori resta, perché <code>div :first-child</code> (qualsiasi primo figlio dentro un div) non significa la stessa cosa di <code>div:first-child</code>.</li>
</ul>
HTML
    ]
];

$usefulResources = [
    [
        'url' => 'https://it.wikipedia.org/wiki/CSS',
        'title' => 'Wikipedia: CSS',
        'description' => 'Panoramica sui fogli di stile, la loro sintassi e la loro storia'
    ],
    [
        'url' => 'https://developer.mozilla.org/en-US/docs/Glossary/Minification',
        'title' => 'MDN: Minification',
        'description' => 'Breve definizione di ciò che la minificazione toglie dal codice (in inglese)'
    ],
    [
        'url' => 'https://developer.mozilla.org/en-US/docs/Web/HTTP/Guides/Compression',
        'title' => 'MDN: Compression in HTTP',
        'description' => 'Come gzip e Brotli si affiancano alla minificazione (in inglese)'
    ],
    [
        'url' => 'https://lightningcss.dev/',
        'title' => 'Lightning CSS',
        'description' => 'Minificatore CSS veloce per la fase di build in produzione (in inglese)'
    ],
    [
        'url' => 'https://www.w3.org/TR/css-syntax-3/',
        'title' => 'W3C: CSS Syntax Module Level 3',
        'description' => 'Le regole ufficiali su come il CSS gestisce commenti e spazi (in inglese)'
    ]
];

require_once __DIR__ . '/../../partials/tool-base.php';
