<?php

declare(strict_types=1);

// Start output buffering for HTML minification
ob_start();

// Alias page: runs the Data Converter in timestamp mode (see config/tools.php)
$toolId = 'unixTimestampConverter';
$lang = 'it';
$featuresSectionTitle = 'Funzionalità';
$resourcesSectionTitle = 'Risorse utili';

$features = [
    'Converte i timestamp Unix in date leggibili (UTC)',
    'Converte le date in timestamp Unix',
    'Secondi e millisecondi',
    'Timestamp Unix attuale, aggiornato ogni secondo',
    'Conversione automatica mentre scrivi',
    'Funziona interamente nel browser, nulla viene caricato'
];

$additionalSections = [
    [
        'title' => 'Che cos’è un timestamp Unix?',
        'icon' => 'info-circle',
        'content' => <<<HTML
<p>
  Un <strong>timestamp Unix</strong> (detto anche <em>tempo Unix</em>, <em>tempo epoch</em> o <em>tempo POSIX</em>)
  conta i secondi trascorsi dal <strong>1° gennaio 1970 alle 00:00:00 UTC</strong>, la cosiddetta epoca Unix.
  Il timestamp <code>1700000000</code>, per esempio, corrisponde a <code>2023-11-14 22:13:20 UTC</code>.
</p>
<p>
  Essendo un unico numero senza fuso orario, un timestamp indica lo stesso istante in qualsiasi parte del mondo.
  Per questo è il modo abituale di salvare e scambiare date in database, file di log, API e token JWT
  (<code>iat</code>, <code>exp</code>). Solo al momento della visualizzazione viene convertito nell’ora locale.
</p>
HTML
    ],
    [
        'title' => 'Secondi o millisecondi?',
        'icon' => 'stopwatch',
        'content' => <<<HTML
<p>Non tutti i sistemi contano in secondi. Di solito il numero di cifre indica l’unità:</p>
<ul>
  <li><strong>10 cifre</strong>, ad es. <code>1700000000</code>: secondi. Li usano Unix, PHP <code>time()</code>, Python <code>time.time()</code>, MySQL e JWT.</li>
  <li><strong>13 cifre</strong>, ad es. <code>1700000000000</code>: millisecondi. Li usano JavaScript <code>Date.now()</code>, Java <code>System.currentTimeMillis()</code> e molte API JSON.</li>
</ul>
<p>
  Scegli l’unità corretta sopra il campo di input. Con quella sbagliata il risultato è sfasato di un fattore 1000:
  <code>1700000000</code> letto come millisecondi diventa il 20 gennaio 1970.
</p>
HTML
    ],
    [
        'title' => 'Ottenere il timestamp attuale nel codice',
        'icon' => 'code-slash',
        'content' => <<<HTML
<p>Il timestamp Unix attuale in secondi, nei linguaggi più usati:</p>
<pre class="bg-body-secondary p-3 rounded"><code>// JavaScript (Node.js, browser)
Math.floor(Date.now() / 1000)

# Python
import time
int(time.time())

// PHP
time();

# Bash / Linux / macOS
date +%s

-- MySQL
SELECT UNIX_TIMESTAMP();

-- PostgreSQL
SELECT EXTRACT(EPOCH FROM now())::bigint;</code></pre>
HTML
    ],
    [
        'title' => 'Errori comuni',
        'icon' => 'exclamation-triangle',
        'content' => <<<HTML
<ul>
  <li><strong>Fusi orari:</strong> un timestamp è sempre in UTC. Questo strumento mostra i risultati in UTC e interpreta le date senza fuso orario come UTC. Per l’ora locale aggiungi lo scostamento, ad es. <code>2023-11-14T23:13:20+01:00</code> per l’ora italiana in inverno.</li>
  <li><strong>Secondi o millisecondi:</strong> una data nel 1970 o decine di migliaia di anni nel futuro indica quasi sempre l’unità sbagliata.</li>
  <li><strong>Il problema dell’anno 2038:</strong> i sistemi che salvano i timestamp come interi a 32 bit con segno vanno in overflow dopo <code>2147483647</code>, cioè il 19 gennaio 2038 alle 03:14:07 UTC. Nel codice nuovo usa interi a 64 bit.</li>
  <li><strong>Secondi intercalari:</strong> il tempo Unix li ignora; ogni giorno ha esattamente 86.400 secondi. Nell’uso quotidiano non fa differenza.</li>
</ul>
HTML
    ]
];

$usefulResources = [
    [
        'url' => 'https://it.wikipedia.org/wiki/Tempo_(Unix)',
        'title' => 'Wikipedia: Tempo (Unix)',
        'description' => 'Introduzione al tempo Unix, alla sua storia e alla gestione dei secondi intercalari'
    ],
    [
        'url' => 'https://pubs.opengroup.org/onlinepubs/9799919799/basedefs/V1_chap04.html',
        'title' => 'POSIX: Seconds Since the Epoch',
        'description' => 'La definizione ufficiale del tempo Unix nello standard POSIX (sezione 4, in inglese)'
    ],
    [
        'url' => 'https://developer.mozilla.org/en-US/docs/Web/JavaScript/Reference/Global_Objects/Date/now',
        'title' => 'MDN: Date.now()',
        'description' => 'Come JavaScript restituisce l’ora attuale in millisecondi (in inglese)'
    ],
    [
        'url' => 'https://it.wikipedia.org/wiki/Problema_dell%27anno_2038',
        'title' => 'Wikipedia: Problema dell’anno 2038',
        'description' => 'Perché i timestamp a 32 bit vanno in overflow a gennaio 2038'
    ],
    [
        'url' => 'https://datatracker.ietf.org/doc/html/rfc3339',
        'title' => 'RFC 3339: Date and Time on the Internet',
        'description' => 'Il formato di data basato su ISO 8601 usato dalla maggior parte delle API (in inglese)'
    ]
];

require_once __DIR__ . '/../../partials/tool-base.php';
