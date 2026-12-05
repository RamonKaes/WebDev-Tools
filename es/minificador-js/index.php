<?php

declare(strict_types=1);

// Start output buffering for HTML minification
ob_start();

// Alias page: runs codeFormatterTool with a preset (see config/tools.php)
$toolId = 'jsMinifier';
$lang = 'es';
$featuresSectionTitle = 'Funciones';
$resourcesSectionTitle = 'Recursos útiles';

$features = [
    'Minifica JavaScript con Terser 5.31',
    'Elimina espacios, saltos de línea y todos los comentarios',
    'Quita código inalcanzable y variables locales sin uso',
    'Los nombres de variables y funciones no cambian',
    'Copia el resultado o descárgalo como archivo .js',
    'Todo ocurre en tu navegador, no se sube nada'
];

$additionalSections = [
    [
        'title' => 'Qué significa minificar JavaScript',
        'icon' => 'info-circle',
        'content' => <<<HTML
<p>La sangría, las líneas en blanco y los comentarios ayudan a quien lee el código, pero el navegador no los necesita. Al <strong>minificar JavaScript</strong> se elimina todo eso: el archivo pesa menos, se descarga antes y se analiza más rápido. Un minificador suele hacer cuatro cosas:</p>
<ul>
  <li><strong>Espacios y comentarios:</strong> desaparecen por completo.</li>
  <li><strong>Compresión:</strong> reescribe el código en una forma equivalente más corta, por ejemplo uniendo declaraciones o quitando llaves innecesarias.</li>
  <li><strong>Código muerto:</strong> borra ramas que nunca se ejecutan y variables locales que nadie usa.</li>
  <li><strong>Renombrado (mangling):</strong> muchos minificadores acortan además los nombres locales, de <code>precioTotal</code> a <code>t</code>.</li>
</ul>
<p>Esta herramienta hace las tres primeras. El renombrado está desactivado a propósito.</p>
HTML
    ],
    [
        'title' => 'Cómo trabaja este minificador',
        'icon' => 'gear',
        'content' => <<<HTML
<p>La primera vez que minificas, la página carga <strong>Terser 5.31.0</strong> desde el CDN jsDelivr. La etiqueta script lleva un hash de Subresource Integrity, así que el navegador rechaza el archivo si alguien lo modificó. A partir de ahí todo se procesa en tu navegador y tu código no sale de tu equipo.</p>
<ul>
  <li>El paso <code>compress</code> de Terser está activo, incluida la eliminación de código muerto.</li>
  <li>Las llamadas a <code>console.*</code> y las sentencias <code>debugger</code> <strong>se conservan</strong>.</li>
  <li>Los nombres <strong>no se acortan</strong>: el resultado sigue siendo legible y los errores muestran tus propios identificadores, a cambio de un archivo algo mayor.</li>
  <li>Se eliminan <strong>todos</strong> los comentarios, también las licencias del tipo <code>/*! … */</code>.</li>
  <li>No se genera source map.</li>
</ul>
<p>Si el código tiene un error de sintaxis, no hay resultado: verás el mensaje del analizador de Terser. Si Terser no se puede cargar (sin conexión o CDN bloqueado), la herramienta muestra un error y no recurre a otro método; vuelve a intentarlo cuando tengas conexión.</p>
HTML
    ],
    [
        'title' => 'Ejemplo',
        'icon' => 'code-slash',
        'content' => <<<HTML
<pre class="bg-body-secondary p-3 rounded"><code>/*! my-lib v1.0 | MIT */
// Suma todos los precios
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
<p>Al minificarlo queda en una sola línea. Los dos comentarios desaparecen, incluida la licencia. Como <code>debug</code> siempre vale <code>false</code>, Terser elimina la variable y el bloque <code>if</code> entero. También caen las llaves del bucle, que solo tiene una instrucción. El último <code>console.log</code> se mantiene, y <code>total</code>, <code>items</code>, <code>sum</code> e <code>item</code> conservan su nombre.</p>
HTML
    ],
    [
        'title' => 'Consejos antes de publicar',
        'icon' => 'lightbulb',
        'content' => <<<HTML
<ul>
  <li><strong>Guarda el original:</strong> el código minificado es casi imposible de mantener. Edita siempre el archivo fuente y vuelve a minificar.</li>
  <li><strong>Source maps para depurar:</strong> en un proceso de build, deja que tu bundler o la CLI de Terser generen un source map para que las herramientas del navegador muestren las líneas originales. Esta herramienta está pensada para archivos sueltos.</li>
  <li><strong>Comentarios de licencia:</strong> si la licencia exige el aviso, vuelve a ponerlo al principio del resultado.</li>
  <li><strong>El código global se queda:</strong> las funciones y variables de nivel superior sin uso no se borran, porque otro script de la página podría necesitarlas.</li>
  <li><strong>Sintaxis:</strong> los módulos ES (<code>import</code>/<code>export</code>) y la sintaxis moderna funcionan en la medida en que Terser 5.31 los soporte. TypeScript y JSX deben compilarse antes a JavaScript.</li>
</ul>
HTML
    ]
];

$usefulResources = [
    [
        'url' => 'https://es.wikipedia.org/wiki/Eliminación_de_código_muerto',
        'title' => 'Wikipedia: Eliminación de código muerto',
        'description' => 'Qué es el código muerto y por qué compiladores y minificadores lo eliminan'
    ],
    [
        'url' => 'https://developer.mozilla.org/es/docs/Web/JavaScript/Guide/Modules',
        'title' => 'MDN: Módulos JavaScript',
        'description' => 'Guía de los módulos ES con import y export'
    ],
    [
        'url' => 'https://terser.org/docs/api-reference/',
        'title' => 'Terser: referencia de la API',
        'description' => 'Documentación oficial del minificador que usa esta herramienta (en inglés)'
    ],
    [
        'url' => 'https://developer.mozilla.org/en-US/docs/Glossary/Source_map',
        'title' => 'MDN: Source map',
        'description' => 'Cómo los source maps enlazan el código minificado con el original (en inglés)'
    ],
    [
        'url' => 'https://tc39.es/source-map/',
        'title' => 'ECMA-426: formato source map',
        'description' => 'Especificación oficial del formato de source maps (en inglés)'
    ]
];

require_once __DIR__ . '/../../partials/tool-base.php';
