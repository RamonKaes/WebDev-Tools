<?php

declare(strict_types=1);

// Start output buffering for HTML minification
ob_start();

// Alias page: runs dataConverterTool with a preset (see config/tools.php)
$toolId = 'xmlToJsonConverter';
$lang = 'es';
$featuresSectionTitle = 'Funciones';
$resourcesSectionTitle = 'Recursos útiles';

$features = [
    'Convierte XML a JSON con un clic o mientras escribes',
    'Los atributos se conservan en un objeto @attributes',
    'Los elementos repetidos se convierten en arrays JSON',
    'Admite CDATA, entidades y prefijos de namespace',
    'Sangría de 2 o 4 espacios, tabuladores o salida compacta',
    'Funciona por completo en tu navegador, no se sube nada'
];

$additionalSections = [
    [
        'title' => '¿Para qué convertir XML a JSON?',
        'icon' => 'info-circle',
        'content' => <<<HTML
<p>El XML sigue presente allí donde las integraciones son antiguas o muy formales: servicios web <strong>SOAP</strong>, feeds <strong>RSS y Atom</strong>, <strong>sitemaps</strong> XML, archivos de configuración de Maven o Android y exportaciones de ERP, de <strong>facturación electrónica</strong> o de banca. El código moderno, en cambio, espera JSON: JavaScript lo maneja de forma nativa, las API REST lo usan y las bases de datos documentales lo almacenan.</p>
<p>Convertir una respuesta XML a JSON te permite ver su estructura de un vistazo, preparar datos de prueba o comprobar qué campos devuelve realmente una API heredada antes de escribir un parser. Pega el XML, conviértelo y copia el resultado o descárgalo como <code>converted.json</code>.</p>
HTML
    ],
    [
        'title' => 'Cómo se traducen elementos, atributos y texto',
        'icon' => 'diagram-3',
        'content' => <<<HTML
<p>XML tiene conceptos que JSON no conoce, así que todo conversor necesita convenciones. Este sigue las siguientes:</p>
<ul>
  <li><strong>Elemento raíz:</strong> su nombre se descarta y su contenido pasa a ser el objeto JSON principal.</li>
  <li><strong>Atributos:</strong> van a un objeto <code>@attributes</code> con su nombre exacto.</li>
  <li><strong>Texto:</strong> un elemento que solo contiene texto se convierte en string. Si además tiene atributos, el texto pasa a <code>#text</code>.</li>
  <li><strong>Elementos repetidos</strong> con el mismo nombre forman un array; un elemento único sigue siendo un objeto.</li>
  <li><strong>Espacios en blanco</strong> de la indentación se ignoran y el texto se recorta por ambos extremos.</li>
  <li><strong>CDATA</strong> se trata como texto normal, las entidades como <code>&amp;amp;</code> se decodifican y los comentarios e instrucciones de procesamiento se descartan.</li>
  <li><strong>Namespaces:</strong> el prefijo forma parte de la clave (<code>soap:Body</code>) y las declaraciones <code>xmlns</code> aparecen en <code>@attributes</code>.</li>
</ul>
<p>Puedes sangrar el JSON con 2 o 4 espacios o con tabuladores, o dejarlo compacto en una sola línea. Los campos de elemento raíz y de elemento hijo solo afectan a la dirección contraria, JSON → XML.</p>
HTML
    ],
    [
        'title' => 'Ejemplo: un pequeño catálogo de libros',
        'icon' => 'code-slash',
        'content' => <<<HTML
<p>Dos elementos <code>book</code> con atributos y una sección CDATA:</p>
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
<p>Resultado con sangría de 2 espacios:</p>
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
<p>El <code>book</code> repetido se ha convertido en un array, <code>id</code> está en <code>@attributes</code> y el precio con atributo de moneda guarda su valor en <code>#text</code>. El contenido CDATA ahora es texto normal.</p>
HTML
    ],
    [
        'title' => 'Errores frecuentes',
        'icon' => 'exclamation-triangle',
        'content' => <<<HTML
<ul>
  <li><strong>Uno o varios:</strong> un feed con un solo <code>item</code> da un objeto; con dos, un array. El código que lea el JSON debe contemplar ambos casos.</li>
  <li><strong>Todo es string:</strong> <code>&lt;age&gt;30&lt;/age&gt;</code> se convierte en <code>"30"</code>, no en el número 30, y <code>true</code> también queda como string. Sin un esquema, XML no tiene tipos de datos.</li>
  <li><strong>Elementos vacíos</strong> como <code>&lt;note/&gt;</code> se convierten en un objeto vacío <code>{}</code>.</li>
  <li><strong>Contenido mixto:</strong> en <code>&lt;p&gt;Hola &lt;b&gt;mundo&lt;/b&gt;&lt;/p&gt;</code> el texto se reúne en un único <code>#text</code> junto a <code>b</code> y se pierde su posición. Para documentos tipo HTML, JSON no es el formato adecuado.</li>
  <li><strong>XML no válido:</strong> el parser es estricto. Etiquetas sin cerrar, un <code>&amp;</code> suelto, entidades HTML como <code>&amp;nbsp;</code> o dos elementos raíz provocan el aviso «Formato XML no válido», sin número de línea. Si no ves el fallo, revisa antes el XML con un validador.</li>
</ul>
HTML
    ]
];

$usefulResources = [
    [
        'url' => 'https://es.wikipedia.org/wiki/Extensible_Markup_Language',
        'title' => 'Wikipedia: Extensible Markup Language',
        'description' => 'Introducción al XML, su sintaxis y sus usos habituales'
    ],
    [
        'url' => 'https://es.wikipedia.org/wiki/JSON',
        'title' => 'Wikipedia: JSON',
        'description' => 'El formato JSON y sus tipos de datos'
    ],
    [
        'url' => 'https://developer.mozilla.org/es/docs/Web/API/DOMParser',
        'title' => 'MDN: DOMParser',
        'description' => 'La API del navegador que analiza texto XML y lo convierte en un documento'
    ],
    [
        'url' => 'https://es.wikipedia.org/wiki/Espacio_de_nombres_XML',
        'title' => 'Wikipedia: Espacio de nombres XML',
        'description' => 'Cómo funcionan los prefijos y las declaraciones xmlns'
    ],
    [
        'url' => 'https://www.w3.org/TR/xml/',
        'title' => 'W3C: Extensible Markup Language (XML) 1.0',
        'description' => 'La especificación oficial de XML, con secciones CDATA y entidades (en inglés)'
    ]
];

require_once __DIR__ . '/../../partials/tool-base.php';
