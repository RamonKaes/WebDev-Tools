<?php

declare(strict_types=1);

// Start output buffering for HTML minification
ob_start();

// Alias page: runs codeFormatterTool with a preset (see config/tools.php)
$toolId = 'cssMinifier';
$lang = 'es';
$featuresSectionTitle = 'Funciones';
$resourcesSectionTitle = 'Recursos útiles';

$features = [
    'Minificar CSS: elimina comentarios y espacios sobrantes',
    'Cadenas intactas, se elimina el último punto y coma',
    'Vuelve a formatear CSS minificado con un clic',
    'Sangría al formatear: 2 espacios, 4 espacios o tabulador',
    'Formateo automático al escribir, copiar o descargar como .css',
    'Funciona por completo en tu navegador, no se sube nada'
];

$additionalSections = [
    [
        'title' => 'Qué ahorras al minificar CSS',
        'icon' => 'file-earmark-zip',
        'content' => <<<HTML
<p>Las hojas de estilo se escriben para personas: sangrías, saltos de línea, líneas en blanco entre reglas y comentarios que explican por qué hace falta un apaño. El navegador no necesita nada de eso. Al <strong>minificar</strong> se eliminan esos caracteres: el archivo pesa menos y se descarga antes, y la página se ve exactamente igual.</p>
<p>Cuánto ahorras depende de cómo esté escrito el CSS. Un código bien comentado y con sangrías generosas suele perder una cuarta parte de su tamaño o más, como en el ejemplo de abajo; un código ya compacto gana poco. La minificación <strong>se suma a la compresión gzip o Brotli</strong> del servidor, no la sustituye: la compresión reduce patrones repetidos y la minificación quita bytes antes de comprimir. Usa las dos.</p>
HTML
    ],
    [
        'title' => 'Cómo trabaja este minificador',
        'icon' => 'gear',
        'content' => <<<HTML
<p>El minificador lee tu hoja de estilo en orden y distingue comentarios, cadenas entre comillas y el CSS que hay entre ellos. Así puede quitar mucho sin cambiar lo que significa el CSS:</p>
<ul>
  <li>elimina los comentarios <code>/* … */</code></li>
  <li>reduce saltos de línea, tabuladores y espacios repetidos; desaparecen los espacios alrededor de <code>{</code> <code>}</code> <code>;</code> <code>,</code> <code>&gt;</code> <code>~</code>, después de <code>:</code> y <code>(</code> y antes de <code>)</code></li>
  <li>quita el último punto y coma de cada bloque: <code>body { color: red; }</code> pasa a <code>body{color:red}</code></li>
  <li>copia sin cambios las cadenas entre comillas, así que <code>content: "x , y ; { z }"</code> conserva cada carácter</li>
  <li>mantiene los espacios que <code>calc()</code> necesita alrededor de <code>+</code> y <code>-</code>, de modo que <code>calc(100% - 2rem)</code> sigue siendo válido</li>
</ul>
<p>No se renombra, fusiona ni acorta nada: colores como <code>#ffffff</code>, unidades como <code>0px</code> y reglas duplicadas quedan tal como los escribiste. Por eso la herramienta encaja bien para ahorros rápidos, fragmentos dentro de <code>&lt;style&gt;</code> y CSS que pegas en un CMS. Para la máxima compresión en builds de producción, un minificador en el proceso de build como <strong>Lightning CSS</strong>, <strong>cssnano</strong> o <strong>esbuild</strong> llega más lejos.</p>
HTML
    ],
    [
        'title' => 'Ejemplo: minificar y volver a formatear',
        'icon' => 'code-slash',
        'content' => <<<HTML
<p>Esta hoja de estilo tiene un comentario, una lista de selectores y sangrías (121 caracteres):</p>
<pre class="bg-body-secondary p-3 rounded"><code>/* Botones */
.btn,
.btn-primary {
  padding: 8px 16px;
  color: #fff;
}

.nav &gt; a:hover {
  width: calc(100% - 2rem);
}</code></pre>
<p>Minificada, queda en una sola línea de 83 caracteres:</p>
<pre class="bg-body-secondary p-3 rounded"><code>.btn,.btn-primary{padding:8px 16px;color:#fff}.nav&gt;a:hover{width:calc(100% - 2rem)}</code></pre>
<p>Para leer CSS minificado, cambia el modo a <strong>Embellecer</strong>. Cada regla y cada declaración ocupa su propia línea, con la sangría que elijas (aquí 2 espacios). No vuelven ni el comentario ni los espacios tras los dos puntos ni el último punto y coma: el resultado es legible, pero no idéntico a tu original:</p>
<pre class="bg-body-secondary p-3 rounded"><code>.btn, .btn-primary {
  padding:8px 16px;
  color:#fff
}
.nav&gt;a:hover {
  width:calc(100% - 2rem)
}</code></pre>
HTML
    ],
    [
        'title' => 'Consejos antes de publicar',
        'icon' => 'lightbulb',
        'content' => <<<HTML
<ul>
  <li><strong>Guarda el original.</strong> Edita el archivo legible y minifica una copia. Esta herramienta no genera source maps; las herramientas de build pueden escribir un archivo <code>.map</code> para que las DevTools muestren tus líneas originales en lugar de una sola línea larga.</li>
  <li><strong>Los comentarios de licencia también desaparecen.</strong> Los comentarios que empiezan por <code>/*!</code> se eliminan como los demás. Si una licencia exige el aviso, vuelve a añadirlo a mano.</li>
  <li><strong>Espacio antes de los dos puntos.</strong> En las declaraciones desaparece: <code>color : #fff</code> pasa a <code>color:#fff</code>. En los selectores se queda, porque <code>div :first-child</code> (cualquier primer hijo dentro de un div) no significa lo mismo que <code>div:first-child</code>.</li>
</ul>
HTML
    ]
];

$usefulResources = [
    [
        'url' => 'https://es.wikipedia.org/wiki/Compresi%C3%B3n_HTTP',
        'title' => 'Wikipedia: Compresión HTTP',
        'description' => 'Cómo comprimen los servidores los archivos con gzip y Brotli'
    ],
    [
        'url' => 'https://developer.mozilla.org/es/docs/Web/HTTP/Reference/Headers/Content-Encoding',
        'title' => 'MDN: Content-Encoding',
        'description' => 'La cabecera HTTP que indica si un archivo llega comprimido con gzip o Brotli'
    ],
    [
        'url' => 'https://developer.mozilla.org/es/docs/Web/CSS/Guides/Syntax/Comments',
        'title' => 'MDN: Comentarios en CSS',
        'description' => 'Cómo se escriben los comentarios en CSS y dónde pueden ir'
    ],
    [
        'url' => 'https://es.wikipedia.org/wiki/Hoja_de_estilos_en_cascada',
        'title' => 'Wikipedia: Hojas de estilo en cascada',
        'description' => 'Panorama de CSS, su sintaxis y su historia'
    ],
    [
        'url' => 'https://lightningcss.dev/',
        'title' => 'Lightning CSS',
        'description' => 'Minificador de CSS rápido para el proceso de build en producción (en inglés)'
    ]
];

require_once __DIR__ . '/../../partials/tool-base.php';
