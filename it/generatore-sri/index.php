<?php
declare(strict_types=1);
ob_start();

$toolId = 'sriGeneratorTool';
$lang   = 'it';

$featuresSectionTitle = 'Funzionalità';
$features = [
    'Genera hash SRI da URL, file caricato o testo incollato',
    'Supporta SHA-256, SHA-384 (consigliato) e SHA-512 contemporaneamente',
    'Genera tag HTML <script> e <link> pronti all\'uso',
    'Copia l\'attributo integrity e il tag HTML completo con un clic',
    'Privacy: il calcolo degli hash avviene interamente nel browser, lato client',
    'Rileva automaticamente il tipo di risorsa (JS o CSS)',
];

$resourcesSectionTitle = 'Risorse Utili';
$usefulResources = [
    [
        'url'         => 'https://developer.mozilla.org/it/docs/Web/Security/Subresource_Integrity',
        'title'       => 'MDN: Subresource Integrity',
        'description' => 'Documentazione MDN ufficiale su SRI, compatibilità dei browser e come funziona la verifica dell\'integrità.',
    ],
    [
        'url'         => 'https://www.w3.org/TR/SRI/',
        'title'       => 'Specifica W3C SRI',
        'description' => 'La specifica ufficiale del W3C che definisce lo standard Subresource Integrity.',
    ],
    [
        'url'         => 'https://caniuse.com/subresource-integrity',
        'title'       => 'Can I Use — Subresource Integrity',
        'description' => 'Tabella di compatibilità dei browser per l\'attributo integrity.',
    ],
    [
        'url'         => 'https://developer.mozilla.org/it/docs/Web/API/SubtleCrypto/digest',
        'title'       => 'MDN: SubtleCrypto.digest()',
        'description' => 'Documentazione della Web Crypto API utilizzata da questo strumento per il calcolo sicuro degli hash.',
    ],
];

$additionalSections = [
    [
        'title'   => 'Che cos’è Subresource Integrity?',
        'icon'    => 'info-circle',
        'content' => <<<HTML
<p>
  <strong>Subresource Integrity (SRI)</strong> è una funzione di sicurezza che consente al browser di
  verificare che una risorsa caricata da una CDN o da un server di terze parti non sia stata manomessa.
  Quando includi uno script o un foglio di stile esterno, il browser ne calcola l’hash e lo confronta con il
  valore indicato nell’attributo <code>integrity</code>: se non corrispondono, la risorsa viene bloccata.
</p>
<p>
  SRI è particolarmente importante per le risorse servite da una CDN, sul cui server non hai alcun controllo.
  Anche se la CDN venisse compromessa e distribuisse un file dannoso, SRI ne impedirebbe l’esecuzione.
</p>
<pre class="bg-body-secondary p-3 rounded"><code>&lt;script src="https://cdn.example.com/lib.min.js"
        integrity="sha384-abc123..."
        crossorigin="anonymous"&gt;&lt;/script&gt;</code></pre>
HTML,
    ],
    [
        'title'   => 'Quale algoritmo usare?',
        'icon'    => 'shield-check',
        'content' => <<<HTML
<ul>
  <li><strong>SHA-384</strong>: consigliato. Sicurezza solida, ampio supporto, la scelta standard per le risorse da CDN.</li>
  <li><strong>SHA-512</strong>: massima sicurezza, quando serve il più alto livello di garanzia di integrità.</li>
  <li><strong>SHA-256</strong>: supportato, ma per i nuovi progetti è preferibile SHA-384 o superiore.</li>
</ul>
<p>
  Puoi indicare più hash nello stesso attributo <code>integrity</code>, separati da spazi.
  Il browser usa l’algoritmo più forte tra quelli che supporta.
</p>
HTML,
    ],
];

include __DIR__ . '/../../partials/tool-base.php';
