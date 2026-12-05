<?php

declare(strict_types=1);

// Start output buffering for HTML minification
ob_start();

// Alias page: runs codeFormatterTool with a preset (see config/tools.php)
$toolId = 'sqlFormatter';
$lang = 'es';
$featuresSectionTitle = 'Funciones';
$resourcesSectionTitle = 'Recursos útiles';

$features = [
    'Formatea SQL con una cláusula por línea',
    'Palabras clave en mayúsculas, tus nombres de tablas y columnas no cambian',
    'Sangría para subconsultas, JOIN y condiciones AND/OR',
    'Sangría de 2 espacios, 4 espacios o tabulador',
    'Modo minificar para dejar la consulta en una sola línea',
    'Funciona por completo en tu navegador, no se sube nada'
];

$additionalSections = [
    [
        'title' => '¿Cuándo conviene formatear SQL?',
        'icon' => 'lightbulb',
        'content' => <<<HTML
<p>El SQL casi nunca llega en un formato legible. Las consultas que copias de un log de la aplicación, de la salida de depuración de un ORM o del registro de consultas lentas suelen ocupar una sola línea interminable, y las escritas a mano cambian de estilo según quién las haya hecho. Con <strong>una cláusula por línea</strong> ves de un vistazo qué tablas se unen, qué condiciones filtran las filas y dónde empieza y termina cada subconsulta.</p><p>Esta página abre el formateador de código con SQL y el modo embellecer ya seleccionados. Pega tu consulta, elige 2 espacios, 4 espacios o tabulador, y copia el resultado o descárgalo como archivo <code>.sql</code>. Todo se procesa en tu navegador, así que los nombres de tablas y los valores reales de tus consultas no salen de tu equipo.</p>
HTML
    ],
    [
        'title' => 'Cómo se organiza tu consulta',
        'icon' => 'list-nested',
        'content' => <<<HTML
<ul><li><strong>Cláusulas</strong> como <code>SELECT</code>, <code>FROM</code>, <code>WHERE</code>, <code>GROUP BY</code>, <code>HAVING</code>, <code>ORDER BY</code>, <code>LIMIT</code>, <code>INSERT INTO</code>, <code>VALUES</code>, <code>UPDATE</code>, <code>SET</code>, <code>WITH</code> y <code>UNION</code> empiezan una línea nueva, y su contenido va un nivel más adentro.</li><li><strong>Los JOIN</strong> (<code>JOIN</code>, <code>LEFT JOIN</code>, <code>INNER JOIN</code> y demás variantes) tienen su propia línea dentro del bloque FROM; la condición <code>ON</code> se queda en esa misma línea.</li><li><strong>AND y OR</strong> en el nivel superior de una condición abren una línea nueva. Dentro de paréntesis, llamadas a funciones y listas <code>IN</code> todo queda en una línea.</li><li><strong>Las comas</strong> del nivel superior ponen cada columna o valor en su propia línea.</li><li><strong>Subconsultas:</strong> un <code>SELECT</code> o <code>WITH</code> entre paréntesis se sangra un bloque más y se cierra en su propia línea.</li><li><strong>Las palabras clave</strong> se escriben en mayúsculas; los nombres de tablas, columnas y alias conservan tu forma de escribirlos.</li><li><strong>Cadenas y comentarios</strong> no se tocan. Un comentario <code>--</code> cierra la línea y uno <code>/* … */</code> se queda donde estaba.</li><li><strong>Varias sentencias</strong> separadas por <code>;</code> se formatean una tras otra, con una línea en blanco entre ellas.</li></ul>
HTML
    ],
    [
        'title' => 'Ejemplo',
        'icon' => 'code-slash',
        'content' => <<<HTML
<p>Una consulta típica de una sola línea sacada de un log:</p><pre class="bg-body-secondary p-3 rounded"><code>select u.id, u.name, count(o.id) as orders from users u left join orders o on o.user_id = u.id where u.active = 1 and u.name like '%a%' group by u.id, u.name order by orders desc limit 10</code></pre><p>Con sangría de 4 espacios, el formateador devuelve:</p><pre class="bg-body-secondary p-3 rounded"><code>SELECT
    u.id,
    u.name,
    COUNT(o.id) AS orders
FROM
    users u
    LEFT JOIN orders o ON o.user_id = u.id
WHERE
    u.active = 1
    AND u.name LIKE '%a%'
GROUP BY
    u.id,
    u.name
ORDER BY
    orders DESC
LIMIT
    10</code></pre>
HTML
    ],
    [
        'title' => 'Límites y consejos',
        'icon' => 'exclamation-triangle',
        'content' => <<<HTML
<ul><li><strong>No es un validador:</strong> el formateador solo cambia los espacios y las mayúsculas de las palabras clave. No revisa la sintaxis, así que un error como <code>selec</code> pasa sin cambios y sin aviso. Prueba la consulta en tu base de datos.</li><li><strong>No distingue dialectos:</strong> trabaja con una lista fija de palabras clave, no con un analizador para MySQL, PostgreSQL o SQL Server. Las columnas que se llaman igual que una palabra clave, como <code>date</code> o <code>key</code>, también pasan a mayúsculas, y en <code>BETWEEN 1 AND 5</code> el <code>AND</code> salta a una línea nueva.</li><li><strong>Espacios alrededor de operadores:</strong> cada operador recibe un espacio a cada lado, así que <code>a=1</code> queda como <code>a = 1</code>. Revisa las formas poco habituales: <code>t.*</code> sale como <code>t. *</code>.</li><li><strong>Minificar:</strong> elimina los comentarios <code>--</code> y <code>/* */</code> y reduce los espacios a uno solo. El texto entre comillas queda tal cual, con marcas de comentario y espacios repetidos incluidos. Las palabras clave conservan las mayúsculas o minúsculas que escribiste.</li></ul>
HTML
    ]
];

$usefulResources = [
    [
        'url' => 'https://es.wikipedia.org/wiki/SQL',
        'title' => 'Wikipedia: SQL',
        'description' => 'Introducción al lenguaje SQL, su historia y el estándar ISO'
    ],
    [
        'url' => 'https://es.wikipedia.org/wiki/Sentencia_JOIN_en_SQL',
        'title' => 'Wikipedia: Sentencia JOIN en SQL',
        'description' => 'Tipos de JOIN explicados con tablas de ejemplo'
    ],
    [
        'url' => 'https://www.sqlstyle.guide/es/',
        'title' => 'Guía de estilo SQL de Simon Holywell',
        'description' => 'Convenciones muy extendidas para nombres, mayúsculas y disposición del SQL'
    ],
    [
        'url' => 'https://learn.microsoft.com/es-es/sql/t-sql/queries/select-transact-sql',
        'title' => 'Microsoft Learn: SELECT (Transact-SQL)',
        'description' => 'Estructura y cláusulas de la instrucción SELECT en SQL Server'
    ],
    [
        'url' => 'https://www.postgresql.org/docs/current/sql-select.html',
        'title' => 'PostgreSQL: SELECT',
        'description' => 'Sintaxis completa de SELECT con WITH, JOIN, GROUP BY y LIMIT (en inglés)'
    ]
];

require_once __DIR__ . '/../../partials/tool-base.php';
