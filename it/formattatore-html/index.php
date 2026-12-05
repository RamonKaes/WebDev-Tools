<?php

declare(strict_types=1);

// Start output buffering for HTML minification
ob_start();

// Alias page: runs codeFormatterTool with a preset (see config/tools.php)
$toolId = 'htmlFormatter';
$lang = 'it';
$featuresSectionTitle = 'Funzionalità';
$resourcesSectionTitle = 'Risorse utili';

$features = [
    'Formatta l’HTML con un tag per riga e un’indentazione pulita',
    'Indentazione con 2 spazi, 4 spazi o tabulazione',
    'Elementi vuoti e tag SVG autochiudenti non spostano l’indentazione',
    'La modalità Minifica rimuove di nuovo commenti e a capo',
    'Copia il risultato o scaricalo come file .html',
    'Funziona nel browser, risultato come testo semplice, nessun upload'
];

$additionalSections = [
    [
        'title' => 'Quando serve formattare l’HTML',
        'icon' => 'info-circle',
        'content' => <<<HTML
<p>L’HTML prodotto da strumenti di build, editor di CMS, generatori di newsletter o dal sorgente di una pagina arriva spesso su un’unica riga infinita. Un <strong>formattatore HTML</strong> mette ogni tag su una riga propria e indenta ogni livello di annidamento. Così vedi subito quale elemento sta dentro quale, trovi un tag di chiusura mancante e copi un blocco senza errori.</p>
<p>Tornare indietro richiede un clic: <strong>Minifica</strong> elimina di nuovo commenti e a capo, per esempio prima di incollare uno snippet in un template. Tutto avviene nel tuo browser; il codice non viene mai caricato su un server.</p>
HTML
    ],
    [
        'title' => 'Come lo strumento tratta il tuo markup',
        'icon' => 'list-nested',
        'content' => <<<HTML
<ul>
  <li><strong>A capo:</strong> una nuova riga inizia dove un tag finisce e comincia il successivo. Il testo scritto insieme a tag inline resta su una riga, quindi <code>&lt;p&gt;Hello &lt;strong&gt;world&lt;/strong&gt;!&lt;/p&gt;</code> rimane com’è.</li>
  <li><strong>Gli elementi che contengono solo testo</strong>, come <code>&lt;li&gt;One&lt;/li&gt;</code> o un elemento personalizzato come <code>&lt;my-badge&gt;New&lt;/my-badge&gt;</code>, restano su una riga e non aprono un nuovo livello.</li>
  <li><strong>Gli elementi vuoti</strong> (<code>br</code>, <code>img</code>, <code>input</code>, <code>meta</code>, <code>link</code>, <code>hr</code> e gli altri elementi void) e i tag chiusi con <code>/&gt;</code>, come <code>&lt;path/&gt;</code>, <code>&lt;circle/&gt;</code> in SVG, non aumentano mai l’indentazione.</li>
  <li><strong>I commenti e il DOCTYPE</strong> mantengono una riga propria.</li>
  <li><strong>Indentazione:</strong> 4 spazi di default, oppure 2 spazi o una tabulazione.</li>
  <li><strong>Nient’altro cambia:</strong> i nomi dei tag mantengono maiuscole e minuscole, gli attributi il loro ordine e le virgolette, e il contenuto di <code>&lt;script&gt;</code> e <code>&lt;style&gt;</code> non viene riformattato. Per quello, passa al formato CSS o JavaScript.</li>
</ul>
HTML
    ],
    [
        'title' => 'Esempio: formattare e minificare un modulo',
        'icon' => 'code-slash',
        'content' => <<<HTML
<p>Input su un’unica riga:</p>
<pre class="bg-body-secondary p-3 rounded"><code>&lt;form&gt;&lt;!-- ricerca --&gt;&lt;label for="q"&gt;Cerca&lt;/label&gt;&lt;input id="q" name="q"&gt;&lt;button&gt;Vai&lt;/button&gt;&lt;/form&gt;</code></pre>
<p>Risultato con indentazione di 2 spazi:</p>
<pre class="bg-body-secondary p-3 rounded"><code>&lt;form&gt;
  &lt;!-- ricerca --&gt;
  &lt;label for="q"&gt;Cerca&lt;/label&gt;
  &lt;input id="q" name="q"&gt;
  &lt;button&gt;Vai&lt;/button&gt;
&lt;/form&gt;</code></pre>
<p>Di nuovo minificato, senza commento e senza a capo:</p>
<pre class="bg-body-secondary p-3 rounded"><code>&lt;form&gt;&lt;label for="q"&gt;Cerca&lt;/label&gt;&lt;input id="q" name="q"&gt;&lt;button&gt;Vai&lt;/button&gt;&lt;/form&gt;</code></pre>
HTML
    ],
    [
        'title' => 'Insidie e consigli',
        'icon' => 'exclamation-triangle',
        'content' => <<<HTML
<ul>
  <li><strong>Nessuna zona protetta:</strong> <code>&lt;pre&gt;</code>, <code>&lt;textarea&gt;</code>, <code>&lt;script&gt;</code> e <code>&lt;style&gt;</code> vengono trattati come qualsiasi altro elemento. Con Abbellisci, un <code>&lt;code&gt;</code> dentro <code>&lt;pre&gt;</code> finisce su una riga propria e indentata, e il browser mostra il blocco in modo diverso. Con Minifica, ogni sequenza di spazi bianchi diventa un singolo spazio, anche dentro <code>&lt;pre&gt;</code> e <code>&lt;textarea&gt;</code>, e un commento <code>//</code> in uno script inline si mangia il codice che segue. Meglio tenere gli script in file separati o minificarli in modalità JavaScript.</li>
  <li><strong>Spazi tra elementi inline:</strong> la minificazione cancella lo spazio tra due tag, quindi <code>&lt;strong&gt;Hi&lt;/strong&gt; &lt;em&gt;there&lt;/em&gt;</code> diventa <code>&lt;strong&gt;Hi&lt;/strong&gt;&lt;em&gt;there&lt;/em&gt;</code> e le parole si attaccano. Abbellisci fa il contrario: <code>&lt;span&gt;a&lt;/span&gt;&lt;span&gt;b&lt;/span&gt;</code> finisce su due righe e il browser mostra uno spazio in mezzo.</li>
  <li><strong>I commenti vengono rimossi durante la minificazione</strong>, compresi i commenti condizionali come <code>&lt;!--[if IE]&gt;</code>.</li>
  <li><strong>Non è un validatore:</strong> un tag non chiuso sposta l’indentazione di tutto ciò che segue. Se l’indentazione sembra strana, controlla il markup con un validatore.</li>
  <li><strong>Sicuro anche con HTML di terzi:</strong> il risultato compare come testo semplice in un campo di sola lettura. Il markup non viene mai renderizzato e i suoi script non vengono eseguiti.</li>
</ul>
HTML
    ]
];

$usefulResources = [
    [
        'url' => 'https://it.wikipedia.org/wiki/Elemento_HTML',
        'title' => 'Wikipedia: Elemento HTML',
        'description' => 'Come si combinano elementi, tag, attributi e annidamento in HTML'
    ],
    [
        'url' => 'https://developer.mozilla.org/en-US/docs/Glossary/Void_element',
        'title' => 'MDN: Void element',
        'description' => 'Quali elementi HTML non hanno mai contenuto né tag di chiusura (in inglese)'
    ],
    [
        'url' => 'https://developer.mozilla.org/en-US/docs/Web/CSS/Guides/Text/Whitespace',
        'title' => 'MDN: How whitespace is handled',
        'description' => 'Perché gli spazi tra elementi inline possono diventare visibili (in inglese)'
    ],
    [
        'url' => 'https://html.spec.whatwg.org/multipage/syntax.html',
        'title' => 'HTML Living Standard: sintassi',
        'description' => 'Le regole ufficiali per tag, commenti ed elementi vuoti (in inglese)'
    ],
    [
        'url' => 'https://validator.w3.org/',
        'title' => 'W3C Markup Validation Service',
        'description' => 'Trova tag non chiusi e altri errori nel tuo HTML (in inglese)'
    ]
];

require_once __DIR__ . '/../../partials/tool-base.php';
