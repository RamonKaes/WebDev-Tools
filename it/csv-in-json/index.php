<?php

declare(strict_types=1);

// Start output buffering for HTML minification
ob_start();

// Alias page: runs dataConverterTool with a preset (see config/tools.php)
$toolId = 'csvToJsonConverter';
$lang = 'it';
$featuresSectionTitle = 'Funzionalità';
$resourcesSectionTitle = 'Risorse utili';

$features = [
    'Converte le righe CSV in un array JSON di oggetti',
    'Virgola, punto e virgola o tabulazione come separatore',
    'La riga di intestazione diventa le chiavi, altrimenti column1, column2 …',
    'Campi tra virgolette con separatori, a capo e virgolette raddoppiate',
    'Rientro di 2 o 4 spazi, tabulazione o output compatto',
    'Funziona interamente nel tuo browser, nessun dato viene caricato'
];

$additionalSections = [
    [
        'title' => 'Quando ti serve convertire CSV in JSON',
        'icon' => 'table',
        'content' => <<<HTML
<p>Excel, Google Fogli, il gestionale o il database esportano le tabelle in CSV, mentre le API REST, il codice JavaScript e database come MongoDB lavorano con JSON. Se devi caricare un catalogo prodotti su un sito, preparare dati di test per un’API o popolare un database, ti serve proprio questo passaggio.</p>
<p>Il convertitore trasforma ogni riga in un oggetto JSON e li raccoglie tutti in un array. I nomi delle colonne nella prima riga diventano le chiavi.</p>
HTML
    ],
    [
        'title' => 'Come il convertitore legge il tuo CSV',
        'icon' => 'sliders',
        'content' => <<<HTML
<p>In Italia la virgola è il separatore decimale, perciò Excel salva di solito il CSV con il <strong>punto e virgola</strong>. In questo caso scegli <em>Punto e virgola (;)</em> qui sopra.</p>
<ul>
<li><strong>Separatore:</strong> virgola, punto e virgola o tabulazione. Altri caratteri come la barra verticale <code>|</code> non sono disponibili.</li>
<li><strong>Intestazione:</strong> attiva per impostazione predefinita. Senza intestazione le chiavi si chiamano <code>column1</code>, <code>column2</code> e così via.</li>
<li><strong>Virgolette secondo la RFC 4180:</strong> un campo tra <code>"…"</code> può contenere il separatore, ritorni a capo e virgolette scritte due volte (<code>""</code>).</li>
<li><strong>Le righe vuote</strong> vengono saltate; funzionano sia i fine riga di Windows sia quelli di Unix.</li>
<li><strong>Tutti i valori restano testo.</strong> <code>0,15</code> diventa <code>"0,15"</code> e <code>00184</code> resta <code>"00184"</code>: niente viene interpretato come numero, quindi la virgola decimale e gli zeri iniziali del CAP si conservano.</li>
</ul>
HTML
    ],
    [
        'title' => 'Esempio con punto e virgola',
        'icon' => 'code-square',
        'content' => <<<HTML
<p>Un tipico export di Excel in italiano, letto con il punto e virgola e l’intestazione attiva:</p>
<pre class="bg-body-secondary p-3 rounded"><code>Articolo;Prezzo;Giacenza
"Vite; zincata";0,15;1200
Dado M8;0,08;</code></pre>
<p>Risultato con il rientro predefinito di 2 spazi:</p>
<pre class="bg-body-secondary p-3 rounded"><code>[
  {
    "Articolo": "Vite; zincata",
    "Prezzo": "0,15",
    "Giacenza": "1200"
  },
  {
    "Articolo": "Dado M8",
    "Prezzo": "0,08",
    "Giacenza": ""
  }
]</code></pre>
<p>Il punto e virgola nel primo articolo resta al suo posto perché il campo è tra virgolette, e l’ultimo campo vuoto diventa una stringa vuota.</p>
HTML
    ],
    [
        'title' => 'Errori comuni',
        'icon' => 'exclamation-triangle',
        'content' => <<<HTML
<ul>
<li><strong>Separatore sbagliato:</strong> se ogni oggetto ha una sola chiave con tutta la riga, il file usa un altro separatore. Cambialo e fai di nuovo clic su Converti.</li>
<li><strong>Spazi dopo il separatore:</strong> restano, quindi <code>Nome; Città</code> produce la chiave <code>" Città"</code>.</li>
<li><strong>Righe di lunghezza diversa:</strong> i campi mancanti a fine riga non compaiono nell’oggetto; quelli in più finiscono sotto la chiave <code>"undefined"</code>.</li>
<li><strong>Colonne con lo stesso nome:</strong> vince l’ultima.</li>
<li><strong>Virgoletta non chiusa:</strong> tutto il resto viene letto come un unico campo, senza messaggio di errore.</li>
</ul>
HTML
    ]
];

$usefulResources = [
    [
        'url' => 'https://it.wikipedia.org/wiki/Comma-separated_values',
        'title' => 'Wikipedia: Comma-separated values',
        'description' => 'Che cos’è il formato CSV e perché ne esistono tante varianti'
    ],
    [
        'url' => 'https://it.wikipedia.org/wiki/JavaScript_Object_Notation',
        'title' => 'Wikipedia: JavaScript Object Notation',
        'description' => 'Introduzione a JSON, alla sua sintassi e ai tipi di dati'
    ],
    [
        'url' => 'https://datatracker.ietf.org/doc/html/rfc4180',
        'title' => 'RFC 4180: formato CSV',
        'description' => 'La specifica di virgolette, separatori e ritorni a capo (in inglese)'
    ],
    [
        'url' => 'https://datatracker.ietf.org/doc/html/rfc8259',
        'title' => 'RFC 8259: formato JSON',
        'description' => 'Lo standard attuale di JSON, incluse stringhe ed escape (in inglese)'
    ],
    [
        'url' => 'https://support.microsoft.com/it-it/office/importare-o-esportare-file-di-testo-txt-o-csv-5250ac4c-663c-47ce-937b-339e391393ba',
        'title' => 'Microsoft: Importare o esportare file di testo (.txt o .csv)',
        'description' => 'Come salvare un foglio Excel in CSV e scegliere il separatore'
    ]
];

require_once __DIR__ . '/../../partials/tool-base.php';
