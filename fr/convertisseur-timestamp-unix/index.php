<?php

declare(strict_types=1);

// Start output buffering for HTML minification
ob_start();

// Alias page: runs the Data Converter in timestamp mode (see config/tools.php)
$toolId = 'unixTimestampConverter';
$lang = 'fr';
$featuresSectionTitle = 'Fonctionnalités';
$resourcesSectionTitle = 'Ressources utiles';

$features = [
    'Convertit les timestamps Unix en dates lisibles (UTC)',
    'Convertit les dates en timestamps Unix',
    'Secondes et millisecondes',
    'Timestamp Unix actuel, mis à jour chaque seconde',
    'Conversion automatique pendant la saisie',
    'Fonctionne entièrement dans votre navigateur, rien n’est envoyé'
];

$additionalSections = [
    [
        'title' => 'Qu’est-ce qu’un timestamp Unix ?',
        'icon' => 'info-circle',
        'content' => <<<HTML
<p>
  Un <strong>timestamp Unix</strong> (aussi appelé <em>heure Unix</em>, <em>temps epoch</em> ou <em>temps POSIX</em>)
  compte les secondes écoulées depuis le <strong>1<sup>er</sup> janvier 1970 à 00:00:00 UTC</strong>, l’« époque Unix ».
  Le timestamp <code>1700000000</code> correspond par exemple à <code>2023-11-14 22:13:20 UTC</code>.
</p>
<p>
  Comme il s’agit d’un seul nombre sans fuseau horaire, un timestamp désigne le même instant partout dans le monde.
  C’est donc la manière habituelle de stocker et d’échanger des dates dans les bases de données, les fichiers de log,
  les API et les jetons JWT (<code>iat</code>, <code>exp</code>). Il n’est converti en heure locale qu’à l’affichage.
</p>
HTML
    ],
    [
        'title' => 'Secondes ou millisecondes ?',
        'icon' => 'stopwatch',
        'content' => <<<HTML
<p>Tous les systèmes ne comptent pas en secondes. Le nombre de chiffres indique généralement l’unité :</p>
<ul>
  <li><strong>10 chiffres</strong>, par ex. <code>1700000000</code> : secondes. Utilisé par Unix, PHP <code>time()</code>, Python <code>time.time()</code>, MySQL et JWT.</li>
  <li><strong>13 chiffres</strong>, par ex. <code>1700000000000</code> : millisecondes. Utilisé par JavaScript <code>Date.now()</code>, Java <code>System.currentTimeMillis()</code> et de nombreuses API JSON.</li>
</ul>
<p>
  Choisissez l’unité correspondante au-dessus du champ de saisie. Avec la mauvaise, le résultat est faux d’un facteur 1000 :
  <code>1700000000</code> lu en millisecondes donne le 20 janvier 1970.
</p>
HTML
    ],
    [
        'title' => 'Obtenir le timestamp actuel dans le code',
        'icon' => 'code-slash',
        'content' => <<<HTML
<p>Le timestamp Unix actuel en secondes, dans les langages les plus courants :</p>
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
        'title' => 'Erreurs fréquentes',
        'icon' => 'exclamation-triangle',
        'content' => <<<HTML
<ul>
  <li><strong>Fuseaux horaires :</strong> un timestamp est toujours en UTC. Cet outil affiche les résultats en UTC et lit les dates sans fuseau comme de l’UTC. Pour l’heure locale, ajoutez le décalage, par ex. <code>2023-11-14T23:13:20+01:00</code> pour l’heure de Paris en hiver.</li>
  <li><strong>Secondes ou millisecondes :</strong> une date en 1970 ou des dizaines de milliers d’années dans le futur signale presque toujours la mauvaise unité.</li>
  <li><strong>Le bug de l’an 2038 :</strong> les systèmes qui stockent les timestamps sur des entiers signés de 32 bits débordent après <code>2147483647</code>, soit le 19 janvier 2038 à 03:14:07 UTC. Utilisez des entiers 64 bits dans le nouveau code.</li>
  <li><strong>Secondes intercalaires :</strong> l’heure Unix les ignore ; chaque jour compte exactement 86 400 secondes. Au quotidien, cela ne change rien.</li>
</ul>
HTML
    ]
];

$usefulResources = [
    [
        'url' => 'https://fr.wikipedia.org/wiki/Heure_Unix',
        'title' => 'Wikipédia : Heure Unix',
        'description' => 'Introduction à l’heure Unix, son histoire et la gestion des secondes intercalaires'
    ],
    [
        'url' => 'https://pubs.opengroup.org/onlinepubs/9799919799/basedefs/V1_chap04.html',
        'title' => 'POSIX: Seconds Since the Epoch',
        'description' => 'La définition officielle de l’heure Unix dans la norme POSIX (section 4, en anglais)'
    ],
    [
        'url' => 'https://developer.mozilla.org/fr/docs/Web/JavaScript/Reference/Global_Objects/Date/now',
        'title' => 'MDN : Date.now()',
        'description' => 'Comment JavaScript renvoie l’heure actuelle en millisecondes'
    ],
    [
        'url' => 'https://fr.wikipedia.org/wiki/Bug_de_l%27an_2038',
        'title' => 'Wikipédia : Bug de l’an 2038',
        'description' => 'Pourquoi les timestamps 32 bits débordent en janvier 2038'
    ],
    [
        'url' => 'https://datatracker.ietf.org/doc/html/rfc3339',
        'title' => 'RFC 3339: Date and Time on the Internet',
        'description' => 'Le format de date basé sur ISO 8601 utilisé par la plupart des API (en anglais)'
    ]
];

require_once __DIR__ . '/../../partials/tool-base.php';
