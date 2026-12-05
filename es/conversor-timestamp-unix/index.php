<?php

declare(strict_types=1);

// Start output buffering for HTML minification
ob_start();

// Alias page: runs the Data Converter in timestamp mode (see config/tools.php)
$toolId = 'unixTimestampConverter';
$lang = 'es';
$featuresSectionTitle = 'Funciones';
$resourcesSectionTitle = 'Recursos útiles';

$features = [
    'Convierte timestamps Unix en fechas legibles (UTC)',
    'Convierte fechas en timestamps Unix',
    'Segundos y milisegundos',
    'Timestamp Unix actual, actualizado cada segundo',
    'Conversión automática mientras escribes',
    'Funciona por completo en tu navegador, no se sube nada'
];

$additionalSections = [
    [
        'title' => '¿Qué es un timestamp Unix?',
        'icon' => 'info-circle',
        'content' => <<<HTML
<p>
  Un <strong>timestamp Unix</strong> (también llamado <em>tiempo Unix</em>, <em>tiempo epoch</em> o <em>tiempo POSIX</em>)
  cuenta los segundos transcurridos desde el <strong>1 de enero de 1970 a las 00:00:00 UTC</strong>, la llamada época Unix.
  Por ejemplo, el timestamp <code>1700000000</code> corresponde a <code>2023-11-14 22:13:20 UTC</code>.
</p>
<p>
  Como es un único número sin zona horaria, un timestamp representa el mismo instante en cualquier lugar del mundo.
  Por eso es la forma habitual de guardar e intercambiar fechas en bases de datos, archivos de log, APIs y tokens JWT
  (<code>iat</code>, <code>exp</code>). Solo al mostrarlo se convierte a la hora local.
</p>
HTML
    ],
    [
        'title' => '¿Segundos o milisegundos?',
        'icon' => 'stopwatch',
        'content' => <<<HTML
<p>No todos los sistemas cuentan en segundos. El número de dígitos suele indicar la unidad:</p>
<ul>
  <li><strong>10 dígitos</strong>, p. ej. <code>1700000000</code>: segundos. Lo usan Unix, PHP <code>time()</code>, Python <code>time.time()</code>, MySQL y JWT.</li>
  <li><strong>13 dígitos</strong>, p. ej. <code>1700000000000</code>: milisegundos. Lo usan JavaScript <code>Date.now()</code>, Java <code>System.currentTimeMillis()</code> y muchas APIs JSON.</li>
</ul>
<p>
  Elige la unidad correcta encima del campo de entrada. Con la equivocada, el resultado se desvía por un factor de 1000:
  <code>1700000000</code> leído como milisegundos da el 20 de enero de 1970.
</p>
HTML
    ],
    [
        'title' => 'Obtener el timestamp actual en código',
        'icon' => 'code-slash',
        'content' => <<<HTML
<p>El timestamp Unix actual en segundos, en los lenguajes más habituales:</p>
<pre class="bg-body-secondary p-3 rounded"><code>// JavaScript (Node.js, browser)
Math.floor(Date.now() / 1000)

# Python
import time
int(time.time())

// PHP
time();

# Bash / Linux / macOS
date +%s

-- MySQL
SELECT UNIX_TIMESTAMP();

-- PostgreSQL
SELECT EXTRACT(EPOCH FROM now())::bigint;</code></pre>
HTML
    ],
    [
        'title' => 'Errores frecuentes',
        'icon' => 'exclamation-triangle',
        'content' => <<<HTML
<ul>
  <li><strong>Zonas horarias:</strong> un timestamp siempre está en UTC. Esta herramienta muestra los resultados en UTC e interpreta las fechas sin zona horaria como UTC. Para la hora local añade el desfase, p. ej. <code>2023-11-14T23:13:20+01:00</code> para la hora peninsular española en invierno.</li>
  <li><strong>Segundos o milisegundos:</strong> una fecha en 1970 o decenas de miles de años en el futuro casi siempre indica la unidad equivocada.</li>
  <li><strong>El problema del año 2038:</strong> los sistemas que guardan timestamps como enteros de 32 bits con signo se desbordan después de <code>2147483647</code>, es decir, el 19 de enero de 2038 a las 03:14:07 UTC. En código nuevo usa enteros de 64 bits.</li>
  <li><strong>Segundos intercalares:</strong> el tiempo Unix los ignora; cada día tiene exactamente 86.400 segundos. En el uso diario no supone ninguna diferencia.</li>
</ul>
HTML
    ]
];

$usefulResources = [
    [
        'url' => 'https://es.wikipedia.org/wiki/Tiempo_Unix',
        'title' => 'Wikipedia: Tiempo Unix',
        'description' => 'Introducción al tiempo Unix, su historia y el tratamiento de los segundos intercalares'
    ],
    [
        'url' => 'https://pubs.opengroup.org/onlinepubs/9799919799/basedefs/V1_chap04.html',
        'title' => 'POSIX: Seconds Since the Epoch',
        'description' => 'La definición oficial del tiempo Unix en el estándar POSIX (sección 4, en inglés)'
    ],
    [
        'url' => 'https://developer.mozilla.org/es/docs/Web/JavaScript/Reference/Global_Objects/Date/now',
        'title' => 'MDN: Date.now()',
        'description' => 'Cómo devuelve JavaScript la hora actual en milisegundos'
    ],
    [
        'url' => 'https://es.wikipedia.org/wiki/Problema_del_a%C3%B1o_2038',
        'title' => 'Wikipedia: Problema del año 2038',
        'description' => 'Por qué los timestamps de 32 bits se desbordan en enero de 2038'
    ],
    [
        'url' => 'https://datatracker.ietf.org/doc/html/rfc3339',
        'title' => 'RFC 3339: Date and Time on the Internet',
        'description' => 'El formato de fecha basado en ISO 8601 que usan la mayoría de las APIs (en inglés)'
    ]
];

require_once __DIR__ . '/../../partials/tool-base.php';
