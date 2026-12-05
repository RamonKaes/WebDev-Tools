<?php

declare(strict_types=1);

// Start output buffering for HTML minification
ob_start();

// Alias page: runs dataConverterTool with a preset (see config/tools.php)
$toolId = 'csvToJsonConverter';
$lang = 'fr';
$featuresSectionTitle = 'Fonctionnalités';
$resourcesSectionTitle = 'Ressources utiles';

$features = [
    'Convertit les lignes CSV en tableau JSON d’objets',
    'Virgule, point-virgule ou tabulation comme séparateur',
    'La ligne d’en-tête devient les clés, sinon column1, column2 …',
    'Champs entre guillemets avec séparateurs, sauts de ligne et guillemets doublés',
    'Indentation de 2 ou 4 espaces, tabulation ou sortie compacte',
    'Fonctionne entièrement dans votre navigateur, rien n’est envoyé'
];

$additionalSections = [
    [
        'title' => 'Pourquoi convertir un CSV en JSON ?',
        'icon' => 'table',
        'content' => <<<HTML
<p>Excel, LibreOffice Calc, votre ERP ou votre base de données exportent des tableaux en CSV, alors que les API REST, le code JavaScript et des bases comme MongoDB attendent du JSON. Pour importer un catalogue produits dans un site, préparer des données de test pour une API ou alimenter une base, il faut passer de l’un à l’autre.</p>
<p>Ce convertisseur transforme chaque ligne en objet JSON et les regroupe dans un tableau. Les noms de colonnes de la première ligne deviennent les clés.</p>
HTML
    ],
    [
        'title' => 'Comment le convertisseur lit votre CSV',
        'icon' => 'sliders',
        'content' => <<<HTML
<p>En France, en Belgique et en Suisse romande, la virgule sert de séparateur décimal : Excel enregistre donc généralement le CSV avec un <strong>point-virgule</strong>. Choisissez alors <em>Point-virgule (;)</em> ci-dessus.</p>
<ul>
<li><strong>Séparateur :</strong> virgule, point-virgule ou tabulation. D’autres caractères comme la barre verticale <code>|</code> ne sont pas proposés.</li>
<li><strong>En-tête :</strong> activé par défaut. Sans en-tête, les clés s’appellent <code>column1</code>, <code>column2</code>, etc.</li>
<li><strong>Guillemets selon la RFC 4180 :</strong> un champ entre <code>"…"</code> peut contenir le séparateur, des sauts de ligne et des guillemets doublés (<code>""</code>).</li>
<li><strong>Les lignes vides</strong> sont ignorées ; les fins de ligne Windows et Unix sont acceptées.</li>
<li><strong>Toutes les valeurs restent du texte.</strong> <code>0,15</code> devient <code>"0,15"</code> et <code>01000</code> reste <code>"01000"</code> : rien n’est interprété comme nombre, la virgule décimale et le zéro initial des codes postaux sont donc préservés.</li>
</ul>
HTML
    ],
    [
        'title' => 'Exemple avec point-virgule',
        'icon' => 'code-square',
        'content' => <<<HTML
<p>Un export typique d’Excel en français, lu avec le point-virgule et l’en-tête activé :</p>
<pre class="bg-body-secondary p-3 rounded"><code>Article;Prix;Stock
"Vis; zinguée";0,15;1200
Écrou M8;0,08;</code></pre>
<p>Résultat avec l’indentation par défaut de 2 espaces :</p>
<pre class="bg-body-secondary p-3 rounded"><code>[
  {
    "Article": "Vis; zinguée",
    "Prix": "0,15",
    "Stock": "1200"
  },
  {
    "Article": "Écrou M8",
    "Prix": "0,08",
    "Stock": ""
  }
]</code></pre>
<p>Le point-virgule du premier article est conservé parce que le champ est entre guillemets, et le dernier champ vide devient une chaîne vide.</p>
HTML
    ],
    [
        'title' => 'Pièges courants',
        'icon' => 'exclamation-triangle',
        'content' => <<<HTML
<ul>
<li><strong>Mauvais séparateur :</strong> si chaque objet n’a qu’une clé contenant toute la ligne, votre fichier utilise un autre séparateur. Changez-le et cliquez à nouveau sur Convertir.</li>
<li><strong>Espaces après le séparateur :</strong> ils sont conservés, <code>Nom; Ville</code> donne la clé <code>" Ville"</code>.</li>
<li><strong>Lignes inégales :</strong> les champs manquants en fin de ligne sont absents de l’objet ; les champs en trop se retrouvent sous la clé <code>"undefined"</code>.</li>
<li><strong>Colonnes en double :</strong> la dernière colonne portant ce nom l’emporte.</li>
<li><strong>Guillemet non fermé :</strong> tout le reste est lu comme un seul champ, sans message d’erreur.</li>
</ul>
HTML
    ]
];

$usefulResources = [
    [
        'url' => 'https://fr.wikipedia.org/wiki/Comma-separated_values',
        'title' => 'Wikipédia : Comma-separated values',
        'description' => 'Le format CSV, son histoire et l’usage du point-virgule en France'
    ],
    [
        'url' => 'https://fr.wikipedia.org/wiki/JavaScript_Object_Notation',
        'title' => 'Wikipédia : JavaScript Object Notation',
        'description' => 'Présentation de JSON, de sa syntaxe et de ses types de données'
    ],
    [
        'url' => 'https://datatracker.ietf.org/doc/html/rfc4180',
        'title' => 'RFC 4180 : format CSV',
        'description' => 'La spécification des guillemets, séparateurs et sauts de ligne (en anglais)'
    ],
    [
        'url' => 'https://developer.mozilla.org/fr/docs/Web/JavaScript/Reference/Global_Objects/JSON',
        'title' => 'MDN : JSON',
        'description' => 'Lire et produire du JSON en JavaScript'
    ],
    [
        'url' => 'https://support.microsoft.com/fr-fr/office/importer-ou-exporter-des-fichiers-texte-txt-ou-csv-5250ac4c-663c-47ce-937b-339e391393ba',
        'title' => 'Microsoft : Importer ou exporter des fichiers texte (.txt ou .csv)',
        'description' => 'Enregistrer une feuille Excel en CSV et choisir le séparateur'
    ]
];

require_once __DIR__ . '/../../partials/tool-base.php';
