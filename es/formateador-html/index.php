<?php

declare(strict_types=1);

// Start output buffering for HTML minification
ob_start();

// Alias page: runs codeFormatterTool with a preset (see config/tools.php)
$toolId = 'htmlFormatter';
$lang = 'es';
$featuresSectionTitle = 'Funciones';
$resourcesSectionTitle = 'Recursos útiles';

$features = [
    'Formatea HTML con una etiqueta por línea y sangría limpia',
    'Sangría de 2 espacios, 4 espacios o tabulación',
    'Los elementos vacíos y las etiquetas SVG autocerradas no desplazan la sangría',
    'El modo Minificar vuelve a quitar comentarios y saltos de línea',
    'Copia el resultado o descárgalo como archivo .html',
    'Funciona en tu navegador, resultado como texto plano, sin subir nada'
];

$additionalSections = [
    [
        'title' => 'Cuándo necesitas formatear HTML',
        'icon' => 'info-circle',
        'content' => <<<HTML
<p>El HTML que sale de herramientas de build, editores de CMS, plantillas de email o del código fuente de una página suele llegar en una sola línea interminable. Un <strong>formateador de HTML</strong> coloca cada etiqueta en su propia línea y aplica sangría a cada nivel de anidamiento. Así ves enseguida qué elemento está dentro de cuál, detectas una etiqueta de cierre que falta y copias un bloque concreto sin errores.</p>
<p>El camino de vuelta está a un clic: <strong>Minificar</strong> elimina de nuevo comentarios y saltos de línea, por ejemplo antes de pegar un fragmento en una plantilla. Todo ocurre en tu navegador; el código nunca se sube a ningún servidor.</p>
HTML
    ],
    [
        'title' => 'Cómo trata la herramienta tu marcado',
        'icon' => 'list-nested',
        'content' => <<<HTML
<ul>
  <li><strong>Saltos de línea:</strong> empieza una línea nueva allí donde termina una etiqueta y comienza la siguiente. El texto escrito junto con etiquetas en línea se queda en una sola línea, así que <code>&lt;p&gt;Hello &lt;strong&gt;world&lt;/strong&gt;!&lt;/p&gt;</code> no cambia.</li>
  <li><strong>Los elementos que solo contienen texto</strong>, como <code>&lt;li&gt;One&lt;/li&gt;</code> o un elemento personalizado como <code>&lt;my-badge&gt;New&lt;/my-badge&gt;</code>, quedan en una línea y no abren un nivel nuevo.</li>
  <li><strong>Los elementos vacíos</strong> (<code>br</code>, <code>img</code>, <code>input</code>, <code>meta</code>, <code>link</code>, <code>hr</code> y el resto de elementos void) y las etiquetas que terminan en <code>/&gt;</code>, como <code>&lt;path/&gt;</code>, <code>&lt;circle/&gt;</code> de SVG, nunca aumentan la sangría.</li>
  <li><strong>Los comentarios y el DOCTYPE</strong> conservan su propia línea.</li>
  <li><strong>Sangría:</strong> 4 espacios por defecto, o 2 espacios o una tabulación.</li>
  <li><strong>Nada más cambia:</strong> los nombres de etiqueta mantienen sus mayúsculas y minúsculas, los atributos su orden y sus comillas, y el contenido de <code>&lt;script&gt;</code> y <code>&lt;style&gt;</code> no se reformatea. Para eso, cambia el formato a CSS o JavaScript.</li>
</ul>
HTML
    ],
    [
        'title' => 'Ejemplo: formatear y minificar un formulario',
        'icon' => 'code-slash',
        'content' => <<<HTML
<p>Entrada en una sola línea:</p>
<pre class="bg-body-secondary p-3 rounded"><code>&lt;form&gt;&lt;!-- búsqueda --&gt;&lt;label for="q"&gt;Buscar&lt;/label&gt;&lt;input id="q" name="q"&gt;&lt;button&gt;Ir&lt;/button&gt;&lt;/form&gt;</code></pre>
<p>Resultado con 2 espacios de sangría:</p>
<pre class="bg-body-secondary p-3 rounded"><code>&lt;form&gt;
  &lt;!-- búsqueda --&gt;
  &lt;label for="q"&gt;Buscar&lt;/label&gt;
  &lt;input id="q" name="q"&gt;
  &lt;button&gt;Ir&lt;/button&gt;
&lt;/form&gt;</code></pre>
<p>Minificado de nuevo, sin el comentario ni los saltos de línea:</p>
<pre class="bg-body-secondary p-3 rounded"><code>&lt;form&gt;&lt;label for="q"&gt;Buscar&lt;/label&gt;&lt;input id="q" name="q"&gt;&lt;button&gt;Ir&lt;/button&gt;&lt;/form&gt;</code></pre>
HTML
    ],
    [
        'title' => 'Errores frecuentes y consejos',
        'icon' => 'exclamation-triangle',
        'content' => <<<HTML
<ul>
  <li><strong>No hay zonas protegidas:</strong> <code>&lt;pre&gt;</code>, <code>&lt;textarea&gt;</code>, <code>&lt;script&gt;</code> y <code>&lt;style&gt;</code> se tratan como cualquier otro elemento. Al embellecer, un <code>&lt;code&gt;</code> dentro de <code>&lt;pre&gt;</code> pasa a su propia línea con sangría, y el navegador muestra el bloque de otra forma. Al minificar, cada secuencia de espacios en blanco se reduce a un espacio, también dentro de <code>&lt;pre&gt;</code> y <code>&lt;textarea&gt;</code>, y un comentario <code>//</code> en un script en línea se traga el código que le sigue. Mejor guarda los scripts en archivos aparte o minifícalos en el modo JavaScript.</li>
  <li><strong>Espacios entre elementos en línea:</strong> minificar borra el espacio entre dos etiquetas, así que <code>&lt;strong&gt;Hi&lt;/strong&gt; &lt;em&gt;there&lt;/em&gt;</code> se convierte en <code>&lt;strong&gt;Hi&lt;/strong&gt;&lt;em&gt;there&lt;/em&gt;</code> y las palabras quedan pegadas. Embellecer hace lo contrario: <code>&lt;span&gt;a&lt;/span&gt;&lt;span&gt;b&lt;/span&gt;</code> acaba en dos líneas y el navegador muestra un espacio entre ambos.</li>
  <li><strong>Al minificar se eliminan los comentarios</strong>, incluidos los comentarios condicionales como <code>&lt;!--[if IE]&gt;</code>.</li>
  <li><strong>No es un validador:</strong> una etiqueta sin cerrar desplaza la sangría de todo lo que viene después. Si la sangría se ve rara, revisa el marcado con un validador.</li>
  <li><strong>Seguro con HTML ajeno:</strong> el resultado aparece como texto plano en un campo de solo lectura. El marcado nunca se renderiza y sus scripts no se ejecutan.</li>
</ul>
HTML
    ]
];

$usefulResources = [
    [
        'url' => 'https://es.wikipedia.org/wiki/Elemento_HTML',
        'title' => 'Wikipedia: Elemento HTML',
        'description' => 'Cómo encajan elementos, etiquetas, atributos y anidamiento en HTML'
    ],
    [
        'url' => 'https://developer.mozilla.org/es/docs/Glossary/Void_element',
        'title' => 'MDN: Elemento vacío',
        'description' => 'Qué elementos HTML nunca tienen contenido ni etiqueta de cierre'
    ],
    [
        'url' => 'https://developer.mozilla.org/es/docs/Web/CSS/Guides/Text/Whitespace',
        'title' => 'MDN: Cómo se maneja el espacio en blanco',
        'description' => 'Por qué los espacios entre elementos en línea pueden hacerse visibles'
    ],
    [
        'url' => 'https://html.spec.whatwg.org/multipage/syntax.html',
        'title' => 'HTML Living Standard: sintaxis',
        'description' => 'Las reglas oficiales para etiquetas, comentarios y elementos vacíos (en inglés)'
    ],
    [
        'url' => 'https://validator.w3.org/',
        'title' => 'W3C Markup Validation Service',
        'description' => 'Encuentra etiquetas sin cerrar y otros errores en tu HTML (en inglés)'
    ]
];

require_once __DIR__ . '/../../partials/tool-base.php';
