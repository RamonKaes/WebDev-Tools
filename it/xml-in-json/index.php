<?php

declare(strict_types=1);

// Start output buffering for HTML minification
ob_start();

// Alias page: runs dataConverterTool with a preset (see config/tools.php)
$toolId = 'xmlToJsonConverter';
$lang = 'it';
$featuresSectionTitle = 'Funzionalità';
$resourcesSectionTitle = 'Risorse utili';

$features = [
    'Converte XML in JSON con un clic o mentre scrivi',
    'Attributi conservati in un oggetto @attributes',
    'Gli elementi ripetuti diventano array JSON',
    'Gestisce CDATA, entità e prefissi di namespace',
    'Indentazione a 2 o 4 spazi, tabulazioni o output compatto',
    'Funziona interamente nel browser, nessun caricamento'
];

$additionalSections = [
    [
        'title' => 'A cosa serve convertire XML in JSON?',
        'icon' => 'info-circle',
        'content' => <<<HTML
<p>L’XML resiste ovunque le integrazioni siano datate o molto formali: servizi web <strong>SOAP</strong>, feed <strong>RSS e Atom</strong>, <strong>sitemap</strong> XML, file di configurazione di Maven o Android e, in Italia, la <strong>fattura elettronica</strong> nel formato FatturaPA. Il codice moderno invece si aspetta JSON: JavaScript lo gestisce in modo nativo, le API REST lo usano e i database documentali lo salvano.</p>
<p>Convertire una risposta XML in JSON ti permette di capirne la struttura al volo, preparare dati di test o verificare quali campi restituisce davvero un’API legacy prima di scrivere un parser. Incolla l’XML, converti e copia il risultato o scaricalo come <code>converted.json</code>.</p>
HTML
    ],
    [
        'title' => 'Come vengono mappati elementi, attributi e testo',
        'icon' => 'diagram-3',
        'content' => <<<HTML
<p>L’XML ha concetti che il JSON non conosce, quindi ogni convertitore ha bisogno di convenzioni. Questo segue queste regole:</p>
<ul>
  <li><strong>Elemento radice:</strong> il nome viene scartato e il contenuto diventa l’oggetto JSON principale.</li>
  <li><strong>Attributi:</strong> finiscono in un oggetto <code>@attributes</code> con il loro nome esatto.</li>
  <li><strong>Testo:</strong> un elemento che contiene solo testo diventa una stringa. Se ha anche attributi, il testo va in <code>#text</code>.</li>
  <li><strong>Elementi ripetuti</strong> con lo stesso nome formano un array; un elemento singolo resta un oggetto.</li>
  <li><strong>Spazi bianchi</strong> dell’indentazione vengono ignorati e il testo viene ripulito alle due estremità.</li>
  <li><strong>CDATA</strong> è trattato come testo normale, le entità come <code>&amp;amp;</code> vengono decodificate, commenti e istruzioni di elaborazione vengono scartati.</li>
  <li><strong>Namespace:</strong> il prefisso fa parte della chiave (<code>soap:Body</code>) e le dichiarazioni <code>xmlns</code> compaiono in <code>@attributes</code>.</li>
</ul>
<p>Puoi indentare il JSON con 2 o 4 spazi o con tabulazioni, oppure lasciarlo compatto su una riga. I campi per elemento radice ed elemento figlio valgono solo nella direzione opposta, JSON → XML.</p>
HTML
    ],
    [
        'title' => 'Esempio: un piccolo catalogo di libri',
        'icon' => 'code-slash',
        'content' => <<<HTML
<p>Due elementi <code>book</code> con attributi e una sezione CDATA:</p>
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
<p>Risultato con indentazione a 2 spazi:</p>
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
<p>Il <code>book</code> ripetuto è diventato un array, <code>id</code> si trova in <code>@attributes</code> e il prezzo con l’attributo di valuta conserva il valore in <code>#text</code>. Il contenuto CDATA ora è testo semplice.</p>
HTML
    ],
    [
        'title' => 'Errori comuni',
        'icon' => 'exclamation-triangle',
        'content' => <<<HTML
<ul>
  <li><strong>Uno o tanti:</strong> un feed con un solo <code>item</code> produce un oggetto, con due un array. Il codice che legge il JSON deve gestire entrambi i casi.</li>
  <li><strong>Tutto è stringa:</strong> <code>&lt;age&gt;30&lt;/age&gt;</code> diventa <code>"30"</code>, non il numero 30, e anche <code>true</code> resta una stringa. Senza uno schema l’XML non ha tipi di dati.</li>
  <li><strong>Elementi vuoti</strong> come <code>&lt;note/&gt;</code> diventano un oggetto vuoto <code>{}</code>.</li>
  <li><strong>Contenuto misto:</strong> in <code>&lt;p&gt;Ciao &lt;b&gt;mondo&lt;/b&gt;&lt;/p&gt;</code> il testo viene raccolto in un unico <code>#text</code> accanto a <code>b</code> e la sua posizione si perde. Per documenti simili all’HTML il JSON non è il formato giusto.</li>
  <li><strong>XML non valido:</strong> il parser è rigoroso. Tag non chiusi, una <code>&amp;</code> isolata, entità HTML come <code>&amp;nbsp;</code> o due elementi radice producono il messaggio «Formato XML non valido», senza numero di riga. Se non trovi l’errore, controlla prima l’XML con un validatore.</li>
</ul>
HTML
    ]
];

$usefulResources = [
    [
        'url' => 'https://it.wikipedia.org/wiki/XML',
        'title' => 'Wikipedia: XML',
        'description' => 'Introduzione all’XML, alla sua sintassi e ai suoi usi'
    ],
    [
        'url' => 'https://it.wikipedia.org/wiki/JavaScript_Object_Notation',
        'title' => 'Wikipedia: JavaScript Object Notation',
        'description' => 'Il formato JSON e i suoi tipi di dati'
    ],
    [
        'url' => 'https://it.wikipedia.org/wiki/CDATA',
        'title' => 'Wikipedia: CDATA',
        'description' => 'Cosa sono le sezioni CDATA e quando servono'
    ],
    [
        'url' => 'https://developer.mozilla.org/en-US/docs/Web/API/DOMParser',
        'title' => 'MDN: DOMParser',
        'description' => 'L’API del browser che trasforma testo XML in un documento (in inglese)'
    ],
    [
        'url' => 'https://www.w3.org/TR/xml/',
        'title' => 'W3C: Extensible Markup Language (XML) 1.0',
        'description' => 'La specifica ufficiale dell’XML, con sezioni CDATA ed entità (in inglese)'
    ]
];

require_once __DIR__ . '/../../partials/tool-base.php';
