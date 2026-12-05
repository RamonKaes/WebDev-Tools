<?php

declare(strict_types=1);

// Start output buffering for HTML minification
ob_start();

// Alias page: runs dataConverterTool with a preset (see config/tools.php)
$toolId = 'csvToJsonConverter';
$lang = 'es';
$featuresSectionTitle = 'Funciones';
$resourcesSectionTitle = 'Recursos útiles';

$features = [
    'Convierte filas CSV en un array JSON de objetos',
    'Coma, punto y coma o tabulador como separador',
    'La fila de encabezado se convierte en las claves, o column1, column2 …',
    'Campos entre comillas con separadores, saltos de línea y comillas dobles',
    'Sangría de 2 o 4 espacios, tabulador o salida compacta',
    'Funciona por completo en tu navegador, no se sube nada'
];

$additionalSections = [
    [
        'title' => '¿Cuándo necesitas convertir CSV a JSON?',
        'icon' => 'table',
        'content' => <<<HTML
<p>Excel, Google Sheets, tu tienda online o tu base de datos exportan tablas en CSV, pero las APIs REST, el código JavaScript y bases de datos como MongoDB trabajan con JSON. Si quieres cargar un catálogo en una web, preparar datos de prueba para una API o importar registros, te toca pasar de un formato a otro.</p>
<p>Este conversor transforma cada fila en un objeto JSON y los reúne todos en un array. Los nombres de columna de la primera fila pasan a ser las claves.</p>
HTML
    ],
    [
        'title' => 'Cómo lee el conversor tu CSV',
        'icon' => 'sliders',
        'content' => <<<HTML
<p>En España y gran parte de Latinoamérica la coma es el separador decimal, así que Excel suele guardar el CSV con <strong>punto y coma</strong>. En ese caso elige <em>Punto y coma (;)</em> arriba.</p>
<ul>
<li><strong>Separador:</strong> coma, punto y coma o tabulador. Otros caracteres, como la barra vertical <code>|</code>, no están disponibles.</li>
<li><strong>Encabezado:</strong> activado por defecto. Si lo desactivas, las claves se llaman <code>column1</code>, <code>column2</code>, etc.</li>
<li><strong>Comillas según RFC 4180:</strong> un campo entre <code>"…"</code> puede contener el separador, saltos de línea y comillas escritas dos veces (<code>""</code>).</li>
<li><strong>Las líneas vacías</strong> se ignoran; funcionan tanto los finales de línea de Windows como los de Unix.</li>
<li><strong>Todos los valores se quedan como texto.</strong> <code>0,15</code> pasa a <code>"0,15"</code> y <code>08001</code> a <code>"08001"</code>: no se interpreta nada como número, así que la coma decimal y los ceros iniciales de los códigos postales se conservan.</li>
</ul>
HTML
    ],
    [
        'title' => 'Ejemplo con punto y coma',
        'icon' => 'code-square',
        'content' => <<<HTML
<p>Una exportación típica de Excel en español, leída con punto y coma y el encabezado activado:</p>
<pre class="bg-body-secondary p-3 rounded"><code>Producto;Precio;Stock
"Tornillo; zincado";0,15;1200
Tuerca M8;0,08;</code></pre>
<p>Resultado con la sangría por defecto de 2 espacios:</p>
<pre class="bg-body-secondary p-3 rounded"><code>[
  {
    "Producto": "Tornillo; zincado",
    "Precio": "0,15",
    "Stock": "1200"
  },
  {
    "Producto": "Tuerca M8",
    "Precio": "0,08",
    "Stock": ""
  }
]</code></pre>
<p>El punto y coma del primer producto se mantiene porque el campo va entre comillas, y el último campo vacío se convierte en una cadena vacía.</p>
HTML
    ],
    [
        'title' => 'Errores frecuentes',
        'icon' => 'exclamation-triangle',
        'content' => <<<HTML
<ul>
<li><strong>Separador equivocado:</strong> si cada objeto tiene una sola clave con toda la línea, tu archivo usa otro separador. Cámbialo y pulsa Convertir de nuevo.</li>
<li><strong>Espacios tras el separador:</strong> se conservan, así que <code>Nombre; Ciudad</code> genera la clave <code>" Ciudad"</code>.</li>
<li><strong>Filas desiguales:</strong> los campos que faltan al final no aparecen en el objeto; los sobrantes acaban bajo la clave <code>"undefined"</code>.</li>
<li><strong>Columnas repetidas:</strong> gana la última columna con ese nombre.</li>
<li><strong>Comilla sin cerrar:</strong> todo lo que sigue se lee como un único campo, sin mensaje de error.</li>
</ul>
HTML
    ]
];

$usefulResources = [
    [
        'url' => 'https://es.wikipedia.org/wiki/Valores_separados_por_comas',
        'title' => 'Wikipedia: Valores separados por comas',
        'description' => 'Qué es el formato CSV y por qué existen tantas variantes'
    ],
    [
        'url' => 'https://es.wikipedia.org/wiki/JSON',
        'title' => 'Wikipedia: JSON',
        'description' => 'Introducción a JSON, su sintaxis y sus tipos de datos'
    ],
    [
        'url' => 'https://datatracker.ietf.org/doc/html/rfc4180',
        'title' => 'RFC 4180: formato CSV',
        'description' => 'La especificación de comillas, separadores y saltos de línea (en inglés)'
    ],
    [
        'url' => 'https://developer.mozilla.org/es/docs/Web/JavaScript/Reference/Global_Objects/JSON',
        'title' => 'MDN: JSON',
        'description' => 'Cómo leer y generar JSON en JavaScript'
    ],
    [
        'url' => 'https://support.microsoft.com/es-es/office/importar-o-exportar-archivos-de-texto-txt-o-csv-5250ac4c-663c-47ce-937b-339e391393ba',
        'title' => 'Microsoft: Importar o exportar archivos de texto (.txt o .csv)',
        'description' => 'Cómo guardar una hoja de Excel como CSV y elegir el separador'
    ]
];

require_once __DIR__ . '/../../partials/tool-base.php';
