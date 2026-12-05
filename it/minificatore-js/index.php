<?php

declare(strict_types=1);

// Start output buffering for HTML minification
ob_start();

// Alias page: runs codeFormatterTool with a preset (see config/tools.php)
$toolId = 'jsMinifier';
$lang = 'it';
$featuresSectionTitle = 'Funzionalità';
$resourcesSectionTitle = 'Risorse utili';

$features = [
    'Minifica JavaScript con Terser 5.31',
    'Rimuove spazi, a capo e tutti i commenti',
    'Elimina codice irraggiungibile e variabili locali inutilizzate',
    'I nomi di variabili e funzioni restano invariati',
    'Copia il risultato o scaricalo come file .js',
    'Tutto avviene nel tuo browser, nulla viene caricato'
];

$additionalSections = [
    [
        'title' => 'Cosa succede quando minifichi JavaScript',
        'icon' => 'info-circle',
        'content' => <<<HTML
<p>Rientri, righe vuote e commenti servono a chi legge il codice, non al browser. <strong>Minificare JavaScript</strong> significa togliere tutto questo: il file diventa più leggero, si scarica prima e viene analizzato più in fretta. Un minificatore di solito lavora in quattro passaggi:</p>
<ul>
  <li><strong>Spazi e commenti:</strong> vengono eliminati.</li>
  <li><strong>Compressione:</strong> il codice viene riscritto in una forma equivalente più corta, per esempio unendo dichiarazioni o togliendo parentesi graffe inutili.</li>
  <li><strong>Codice morto:</strong> rami che non vengono mai eseguiti e variabili locali mai usate spariscono.</li>
  <li><strong>Rinomina (mangling):</strong> molti minificatori accorciano anche i nomi locali, da <code>prezzoTotale</code> a <code>t</code>.</li>
</ul>
<p>Questo strumento esegue i primi tre passaggi. La rinomina è disattivata di proposito.</p>
HTML
    ],
    [
        'title' => 'Come lavora questo minificatore',
        'icon' => 'gear',
        'content' => <<<HTML
<p>Alla prima minificazione la pagina carica <strong>Terser 5.31.0</strong> dalla CDN jsDelivr. Il tag script ha un hash di Subresource Integrity, quindi il browser rifiuta il file se è stato alterato. Da quel momento tutto avviene nel tuo browser e il tuo codice non lascia il computer.</p>
<ul>
  <li>Il passaggio <code>compress</code> di Terser è attivo, compresa la rimozione del codice morto.</li>
  <li>Le chiamate a <code>console.*</code> e le istruzioni <code>debugger</code> <strong>restano</strong>.</li>
  <li>I nomi <strong>non vengono accorciati</strong>: l’output resta leggibile e i messaggi di errore mostrano i tuoi identificatori, al prezzo di un file un po’ più grande.</li>
  <li>Vengono rimossi <strong>tutti</strong> i commenti, anche le note di licenza nel formato <code>/*! … */</code>.</li>
  <li>Non viene generata alcuna source map.</li>
</ul>
<p>Se il codice contiene un errore di sintassi non c’è output: vedi il messaggio del parser di Terser. Se Terser non si carica (offline o CDN bloccata), lo strumento mostra un errore e non passa a un metodo alternativo; riprova quando la connessione funziona.</p>
HTML
    ],
    [
        'title' => 'Esempio',
        'icon' => 'code-slash',
        'content' => <<<HTML
<pre class="bg-body-secondary p-3 rounded"><code>/*! my-lib v1.0 | MIT */
// Somma tutti i prezzi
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
<p>Dopo la minificazione resta una sola riga. I due commenti spariscono, compresa la nota di licenza. Poiché <code>debug</code> vale sempre <code>false</code>, Terser elimina la variabile insieme all’intero blocco <code>if</code>. Cadono anche le graffe attorno al corpo del ciclo, che contiene una sola istruzione. L’ultimo <code>console.log</code> rimane, e <code>total</code>, <code>items</code>, <code>sum</code> e <code>item</code> mantengono il loro nome.</p>
HTML
    ],
    [
        'title' => 'Consigli prima della pubblicazione',
        'icon' => 'lightbulb',
        'content' => <<<HTML
<ul>
  <li><strong>Conserva l’originale:</strong> il codice minificato è quasi impossibile da mantenere. Modifica sempre il file sorgente e minifica di nuovo.</li>
  <li><strong>Source map per il debug:</strong> in una pipeline di build lascia che il bundler o la CLI di Terser generino una source map, così gli strumenti del browser mostrano le righe originali. Questo strumento è pensato per file singoli e veloci.</li>
  <li><strong>Commenti di licenza:</strong> se la licenza richiede la nota, rimettila in cima all’output.</li>
  <li><strong>Il codice globale resta:</strong> funzioni e variabili di primo livello inutilizzate non vengono rimosse, perché un altro script della pagina potrebbe usarle.</li>
  <li><strong>Sintassi:</strong> moduli ES (<code>import</code>/<code>export</code>) e sintassi moderna funzionano nella misura in cui Terser 5.31 li supporta. TypeScript e JSX vanno prima compilati in JavaScript.</li>
</ul>
HTML
    ]
];

$usefulResources = [
    [
        'url' => 'https://it.wikipedia.org/wiki/Codice_morto',
        'title' => 'Wikipedia: Codice morto',
        'description' => 'Cos’è il codice morto e perché compilatori e minificatori lo eliminano'
    ],
    [
        'url' => 'https://it.wikipedia.org/wiki/JavaScript',
        'title' => 'Wikipedia: JavaScript',
        'description' => 'Storia e caratteristiche del linguaggio JavaScript'
    ],
    [
        'url' => 'https://terser.org/docs/api-reference/',
        'title' => 'Terser: riferimento API',
        'description' => 'Documentazione ufficiale del minificatore usato da questo strumento (in inglese)'
    ],
    [
        'url' => 'https://developer.mozilla.org/en-US/docs/Glossary/Source_map',
        'title' => 'MDN: Source map',
        'description' => 'Come le source map collegano il codice minificato ai file originali (in inglese)'
    ],
    [
        'url' => 'https://tc39.es/source-map/',
        'title' => 'ECMA-426: formato source map',
        'description' => 'Specifica ufficiale del formato delle source map (in inglese)'
    ]
];

require_once __DIR__ . '/../../partials/tool-base.php';
