<?php
declare(strict_types=1);
ob_start();

$toolId = 'sriGeneratorTool';
$lang   = 'es';

$featuresSectionTitle = 'Funciones';
$features = [
    'Genera hashes SRI a partir de una URL, archivo subido o texto pegado',
    'Compatible con SHA-256, SHA-384 (recomendado) y SHA-512 simultáneamente',
    'Genera etiquetas HTML <script> y <link> listas para usar',
    'Copia el atributo integrity y la etiqueta HTML completa con un clic',
    'Privacidad primero: todo el hashing se ejecuta en el navegador',
    'Detecta automáticamente el tipo de recurso (JS vs. CSS)',
];

$resourcesSectionTitle = 'Recursos útiles';
$usefulResources = [
    [
        'url'         => 'https://developer.mozilla.org/en-US/docs/Web/Security/Defenses/Subresource_Integrity',
        'title'       => 'MDN: Subresource Integrity',
        'description' => 'Documentación oficial de MDN sobre SRI, soporte de navegadores y cómo funciona la verificación de integridad.',
    ],
    [
        'url'         => 'https://www.w3.org/TR/SRI/',
        'title'       => 'Especificación W3C SRI',
        'description' => 'La especificación oficial del W3C que define el estándar Subresource Integrity.',
    ],
    [
        'url'         => 'https://caniuse.com/subresource-integrity',
        'title'       => 'Can I Use — Subresource Integrity',
        'description' => 'Tabla de compatibilidad de navegadores para el atributo integrity.',
    ],
    [
        'url'         => 'https://developer.mozilla.org/es/docs/Web/API/SubtleCrypto/digest',
        'title'       => 'MDN: SubtleCrypto.digest()',
        'description' => 'Documentación de la API Web Crypto utilizada por esta herramienta para el hash seguro.',
    ],
];

$additionalSections = [
    [
        'title'   => '¿Qué es Subresource Integrity?',
        'icon'    => 'info-circle',
        'content' => <<<HTML
<p>
  <strong>Subresource Integrity (SRI)</strong> es una función de seguridad que permite al navegador
  comprobar que un recurso cargado desde una CDN o un servidor de terceros no ha sido manipulado.
  Al incluir un script o una hoja de estilos externa, el navegador calcula su hash y lo compara con el
  valor indicado en el atributo <code>integrity</code>: si no coinciden, el recurso se bloquea.
</p>
<p>
  SRI es especialmente importante para recursos servidos por una CDN, sobre cuyo servidor no tienes
  ningún control. Aunque la CDN se viera comprometida y sirviera un archivo malicioso, SRI impediría que se ejecutara.
</p>
<pre class="bg-body-secondary p-3 rounded"><code>&lt;script src="https://cdn.example.com/lib.min.js"
        integrity="sha384-abc123..."
        crossorigin="anonymous"&gt;&lt;/script&gt;</code></pre>
HTML,
    ],
    [
        'title'   => '¿Qué algoritmo debo usar?',
        'icon'    => 'shield-check',
        'content' => <<<HTML
<ul>
  <li><strong>SHA-384</strong>: recomendado. Seguridad sólida, amplio soporte y la opción habitual para recursos de CDN.</li>
  <li><strong>SHA-512</strong>: máxima seguridad, para cuando necesitas el mayor nivel de garantía de integridad.</li>
  <li><strong>SHA-256</strong>: compatible, aunque para proyectos nuevos se prefiere SHA-384 o superior.</li>
</ul>
<p>
  Puedes indicar varios hashes en un mismo atributo <code>integrity</code>, separados por espacios.
  El navegador usa el algoritmo más fuerte que admita.
</p>
HTML,
    ],
];

include __DIR__ . '/../../partials/tool-base.php';
