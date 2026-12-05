<?php

declare(strict_types=1);

// Start output buffering for HTML minification
ob_start();

// Alias page: runs dataConverterTool with a preset (see config/tools.php)
$toolId = 'jsonYamlConverter';
$lang = 'it';
$featuresSectionTitle = 'Funzionalità';
$resourcesSectionTitle = 'Risorse utili';

$features = [
    'Da JSON a YAML e da YAML a JSON in un unico strumento',
    'YAML in stile a blocchi con indentazione di due spazi',
    'Mette tra virgolette ciò che YAML leggerebbe diversamente, come "yes", "8080" o "nginx:1.27"',
    'Capisce commenti, stringhe tra virgolette, liste annidate e liste di oggetti',
    'Output JSON con 2 o 4 spazi, tab o compatto',
    'Funziona interamente nel browser, nulla viene caricato'
];

$additionalSections = [
    [
        'title' => 'JSON o YAML: quando serve convertire',
        'icon' => 'info-circle',
        'content' => <<<HTML
<p><strong>YAML</strong> contiene gli stessi dati di <strong>JSON</strong> (oggetti, liste, stringhe, numeri, booleani e null), ma li struttura con l’indentazione invece delle parentesi graffe e ammette i commenti. Per questo le configurazioni sono quasi sempre in YAML: <strong>manifest Kubernetes</strong>, il <strong>docker-compose.yml</strong>, i workflow di <strong>GitHub Actions</strong> e molte specifiche <strong>OpenAPI</strong>.</p>
<p>API e script, invece, parlano JSON. Converti JSON in YAML quando la risposta di un’API deve finire in un manifest, e YAML in JSON quando la tua configurazione deve passare per del codice o per un sistema che accetta solo JSON. La pagina si apre in modalità JSON → YAML; YAML → JSON è nello stesso menu a tendina.</p>
HTML
    ],
    [
        'title' => 'Come il convertitore scrive lo YAML',
        'icon' => 'gear',
        'content' => <<<HTML
<ul>
  <li><strong>Indentazione:</strong> sempre due spazi per livello, con gli elementi di lista rientrati sotto la loro chiave. L’opzione «Indentazione» vale solo per l’output JSON (YAML → JSON).</li>
  <li><strong>Virgolette:</strong> una stringa le riceve solo se un parser YAML la leggerebbe in altro modo: valori che sembrano numeri (<code>"8080"</code>, <code>"3.8"</code>), parole come <code>"yes"</code>, <code>"no"</code>, <code>"on"</code>, <code>"off"</code>, <code>"true"</code> o <code>"null"</code>, stringhe vuote e tutto ciò che contiene <code>:</code>, <code>#</code> o virgolette. Le chiavi seguono la stessa regola.</li>
  <li><strong>A capo</strong> nelle stringhe restano come <code>\n</code> tra virgolette doppie; il convertitore non genera blocchi <code>|</code> o <code>&gt;</code>.</li>
  <li><strong>Oggetti e liste vuoti</strong> diventano <code>{}</code> e <code>[]</code>.</li>
</ul>
HTML
    ],
    [
        'title' => 'Esempio: un servizio docker-compose',
        'icon' => 'code-slash',
        'content' => <<<HTML
<p>Questo JSON</p>
<pre class="bg-body-secondary p-3 rounded"><code>{"services":{"web":{"image":"nginx:1.27","ports":["8080:80"],"environment":{"DEBUG":"false"},"restart":"always"}}}</code></pre>
<p>diventa questo YAML:</p>
<pre class="bg-body-secondary p-3 rounded"><code>services:
  web:
    image: "nginx:1.27"
    ports:
      - "8080:80"
    environment:
      DEBUG: "false"
    restart: always</code></pre>
<p>Il tag dell’immagine e la mappatura delle porte sono tra virgolette per via dei due punti, e <code>"false"</code> resta una stringa invece di diventare un booleano. Passa a YAML → JSON, incolla il risultato e ottieni di nuovo gli stessi dati in JSON.</p>
HTML
    ],
    [
        'title' => 'Da YAML a JSON: cosa capisce il parser',
        'icon' => 'exclamation-triangle',
        'content' => <<<HTML
<p>Il lettore YAML copre ciò che usano i file di configurazione tipici: mappe annidate, liste (anche alla stessa indentazione della chiave), liste di oggetti come <code>- name: web</code>, commenti, stringhe tra virgolette singole e doppie, valori senza virgolette con i due punti come <code>nginx:1.27</code>, <code>true</code>/<code>false</code>, <code>null</code>/<code>~</code>, interi, decimali e semplici liste in linea come <code>[main, dev]</code>. È un sottoinsieme, non un parser YAML completo:</p>
<ul>
  <li><strong>Ancore, alias e chiavi di merge</strong> (<code>&amp;base</code>, <code>*base</code>, <code>&lt;&lt;:</code>) non vengono risolti: restano testo o causano un errore.</li>
  <li><strong>Scalari a blocco</strong> (<code>|</code> e <code>&gt;</code>), frequenti negli step <code>run:</code>, si fermano con un errore di indentazione.</li>
  <li><strong>Oggetti in linea</strong> come <code>{a: 1}</code> restano una stringa, e una virgola dentro un elemento di lista tra virgolette lo spezza.</li>
  <li><strong>Più documenti:</strong> i separatori <code>---</code> vengono ignorati, quindi i documenti si fondono in un unico oggetto.</li>
  <li><strong>Tipi:</strong> solo <code>true</code> e <code>false</code> minuscoli diventano booleani; <code>yes</code>, <code>on</code>, <code>True</code>, <code>1e5</code>, <code>0x1F</code> e le date restano stringhe.</li>
</ul>
<p>Per i file che si basano su queste funzioni, usa una libreria YAML completa.</p>
HTML
    ]
];

$usefulResources = [
    [
        'url' => 'https://it.wikipedia.org/wiki/YAML',
        'title' => 'Wikipedia: YAML',
        'description' => 'Introduzione alla sintassi YAML e ai suoi ambiti d’uso'
    ],
    [
        'url' => 'https://it.wikipedia.org/wiki/JavaScript_Object_Notation',
        'title' => 'Wikipedia: JavaScript Object Notation',
        'description' => 'Struttura, tipi di dati e diffusione del formato JSON'
    ],
    [
        'url' => 'https://yaml.org/spec/1.2.2/',
        'title' => 'YAML 1.2.2 Specification',
        'description' => 'La specifica ufficiale di YAML, con ancore, scalari a blocco e regole sui tipi (in inglese)'
    ],
    [
        'url' => 'https://www.rfc-editor.org/rfc/rfc8259',
        'title' => 'RFC 8259: The JSON Data Interchange Format',
        'description' => 'Lo standard che definisce sintassi e tipi di dati di JSON (in inglese)'
    ],
    [
        'url' => 'https://kubernetes.io/docs/concepts/overview/working-with-objects/kubernetes-objects/',
        'title' => 'Kubernetes: Objects in Kubernetes',
        'description' => 'Come sono strutturati i manifest Kubernetes, di solito scritti in YAML (in inglese)'
    ]
];

require_once __DIR__ . '/../../partials/tool-base.php';
