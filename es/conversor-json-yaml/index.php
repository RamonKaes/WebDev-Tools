<?php

declare(strict_types=1);

// Start output buffering for HTML minification
ob_start();

// Alias page: runs dataConverterTool with a preset (see config/tools.php)
$toolId = 'jsonYamlConverter';
$lang = 'es';
$featuresSectionTitle = 'Funciones';
$resourcesSectionTitle = 'Recursos útiles';

$features = [
    'De JSON a YAML y de YAML a JSON en una sola herramienta',
    'YAML en estilo de bloque con sangría de dos espacios',
    'Pone comillas donde YAML leería otra cosa, como en "yes", "8080" o "nginx:1.27"',
    'Entiende comentarios, cadenas entre comillas, listas anidadas y listas de objetos',
    'Salida JSON con 2 o 4 espacios, tabulación o compacta',
    'Funciona por completo en tu navegador, no se sube nada'
];

$additionalSections = [
    [
        'title' => 'JSON o YAML: cuándo hace falta convertir',
        'icon' => 'info-circle',
        'content' => <<<HTML
<p><strong>YAML</strong> guarda los mismos datos que <strong>JSON</strong> (objetos, listas, cadenas, números, booleanos y null), pero estructura todo con sangría en lugar de llaves y admite comentarios. Por eso la configuración suele estar en YAML: <strong>manifiestos de Kubernetes</strong>, el <strong>docker-compose.yml</strong>, los workflows de <strong>GitHub Actions</strong> y muchas especificaciones <strong>OpenAPI</strong>.</p>
<p>Las API y los scripts, en cambio, hablan JSON. Convierte JSON a YAML cuando una respuesta de API tenga que acabar en un manifiesto, y YAML a JSON cuando tu configuración deba pasar por código o por un sistema que solo acepta JSON. La página abre en modo JSON → YAML; YAML → JSON está en el mismo desplegable.</p>
HTML
    ],
    [
        'title' => 'Cómo escribe YAML el conversor',
        'icon' => 'gear',
        'content' => <<<HTML
<ul>
  <li><strong>Sangría:</strong> siempre dos espacios por nivel, con los elementos de lista sangrados bajo su clave. La opción «Sangría» solo afecta a la salida JSON (YAML → JSON).</li>
  <li><strong>Comillas:</strong> una cadena solo las lleva cuando un parser YAML la interpretaría de otra forma: valores con pinta de número (<code>"8080"</code>, <code>"3.8"</code>), palabras como <code>"yes"</code>, <code>"no"</code>, <code>"on"</code>, <code>"off"</code>, <code>"true"</code> o <code>"null"</code>, cadenas vacías y todo lo que contenga <code>:</code>, <code>#</code> o comillas. Las claves siguen la misma regla.</li>
  <li><strong>Saltos de línea:</strong> quedan escapados como <code>\n</code> entre comillas dobles; el conversor no genera bloques <code>|</code> ni <code>&gt;</code>.</li>
  <li><strong>Objetos y listas vacíos</strong> se escriben como <code>{}</code> y <code>[]</code>.</li>
</ul>
HTML
    ],
    [
        'title' => 'Ejemplo: un servicio de docker-compose',
        'icon' => 'code-slash',
        'content' => <<<HTML
<p>Este JSON</p>
<pre class="bg-body-secondary p-3 rounded"><code>{"services":{"web":{"image":"nginx:1.27","ports":["8080:80"],"environment":{"DEBUG":"false"},"restart":"always"}}}</code></pre>
<p>se convierte en este YAML:</p>
<pre class="bg-body-secondary p-3 rounded"><code>services:
  web:
    image: "nginx:1.27"
    ports:
      - "8080:80"
    environment:
      DEBUG: "false"
    restart: always</code></pre>
<p>La etiqueta de la imagen y el mapeo de puertos van entre comillas por los dos puntos, y <code>"false"</code> sigue siendo una cadena en vez de convertirse en booleano. Cambia a YAML → JSON, pega el resultado y recuperas los mismos datos en JSON.</p>
HTML
    ],
    [
        'title' => 'De YAML a JSON: qué entiende el parser',
        'icon' => 'exclamation-triangle',
        'content' => <<<HTML
<p>El lector de YAML cubre lo que usan los archivos de configuración habituales: mapeos anidados, listas (también con la misma sangría que su clave), listas de objetos como <code>- name: web</code>, comentarios, cadenas con comillas simples y dobles, valores sin comillas con dos puntos como <code>nginx:1.27</code>, <code>true</code>/<code>false</code>, <code>null</code>/<code>~</code>, enteros, decimales y listas en línea sencillas como <code>[main, dev]</code>. Es un subconjunto, no un parser YAML completo:</p>
<ul>
  <li><strong>Anclas, alias y claves de fusión</strong> (<code>&amp;base</code>, <code>*base</code>, <code>&lt;&lt;:</code>) no se resuelven: quedan como texto o provocan un error.</li>
  <li><strong>Escalares de bloque</strong> (<code>|</code> y <code>&gt;</code>), habituales en los pasos <code>run:</code>, terminan en un error de sangría.</li>
  <li><strong>Objetos en línea</strong> como <code>{a: 1}</code> quedan como cadena, y una coma dentro de un elemento de lista entre comillas lo divide.</li>
  <li><strong>Varios documentos:</strong> los separadores <code>---</code> se ignoran, así que los documentos se fusionan en un solo objeto.</li>
  <li><strong>Tipos:</strong> solo <code>true</code> y <code>false</code> en minúsculas pasan a booleano; <code>yes</code>, <code>on</code>, <code>True</code>, <code>1e5</code>, <code>0x1F</code> y las fechas siguen siendo cadenas.</li>
</ul>
<p>Para archivos que dependen de estas funciones, usa una biblioteca YAML completa.</p>
HTML
    ]
];

$usefulResources = [
    [
        'url' => 'https://es.wikipedia.org/wiki/YAML',
        'title' => 'Wikipedia: YAML',
        'description' => 'Introducción a la sintaxis de YAML, su historia y su relación con JSON'
    ],
    [
        'url' => 'https://yaml.org/spec/1.2.2/',
        'title' => 'YAML 1.2.2 Specification',
        'description' => 'La especificación oficial de YAML, con anclas, escalares de bloque y reglas de tipos (en inglés)'
    ],
    [
        'url' => 'https://developer.mozilla.org/es/docs/Web/JavaScript/Reference/Global_Objects/JSON',
        'title' => 'MDN: JSON',
        'description' => 'Cómo lee y escribe JavaScript JSON con JSON.parse() y JSON.stringify()'
    ],
    [
        'url' => 'https://kubernetes.io/es/docs/concepts/overview/working-with-objects/kubernetes-objects/',
        'title' => 'Kubernetes: Entender los objetos de Kubernetes',
        'description' => 'Cómo se estructuran los manifiestos de Kubernetes, normalmente escritos en YAML'
    ],
    [
        'url' => 'https://docs.github.com/es/actions/writing-workflows/workflow-syntax-for-github-actions',
        'title' => 'GitHub Docs: Sintaxis del flujo de trabajo para GitHub Actions',
        'description' => 'Referencia de las claves YAML de los archivos de workflow de GitHub Actions'
    ]
];

require_once __DIR__ . '/../../partials/tool-base.php';
