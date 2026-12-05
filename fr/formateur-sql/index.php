<?php

declare(strict_types=1);

// Start output buffering for HTML minification
ob_start();

// Alias page: runs codeFormatterTool with a preset (see config/tools.php)
$toolId = 'sqlFormatter';
$lang = 'fr';
$featuresSectionTitle = 'Fonctionnalités';
$resourcesSectionTitle = 'Ressources utiles';

$features = [
    'Formate le SQL avec une clause par ligne',
    'Mots-clés en majuscules, noms de tables et de colonnes inchangés',
    'Indentation des sous-requêtes, des JOIN et des conditions AND/OR',
    'Indentation de 2 espaces, 4 espaces ou tabulation',
    'Mode minification pour ramener une requête sur une seule ligne',
    'Fonctionne entièrement dans votre navigateur, rien n’est envoyé'
];

$additionalSections = [
    [
        'title' => 'Pourquoi formater du SQL ?',
        'icon' => 'lightbulb',
        'content' => <<<HTML
<p>Le SQL arrive rarement sous une forme lisible. Une requête copiée depuis les logs d’une application, la sortie de débogage d’un ORM ou le journal des requêtes lentes tient le plus souvent sur une seule ligne interminable, et les requêtes écrites à la main changent de style d’un développeur à l’autre. Avec <strong>une clause par ligne</strong>, vous voyez immédiatement quelles tables sont jointes, quelles conditions filtrent les lignes et où commence et finit chaque sous-requête.</p><p>Cette page ouvre le formateur de code avec SQL et le mode embellissement déjà sélectionnés. Collez votre requête, choisissez 2 espaces, 4 espaces ou une tabulation, puis copiez le résultat ou téléchargez-le en fichier <code>.sql</code>. Tout est traité dans votre navigateur{N}: les noms de tables et les valeurs réelles de vos requêtes ne quittent pas votre ordinateur.</p>
HTML
    ],
    [
        'title' => 'Comment votre requête est mise en forme',
        'icon' => 'list-nested',
        'content' => <<<HTML
<ul><li><strong>Les clauses</strong> comme <code>SELECT</code>, <code>FROM</code>, <code>WHERE</code>, <code>GROUP BY</code>, <code>HAVING</code>, <code>ORDER BY</code>, <code>LIMIT</code>, <code>INSERT INTO</code>, <code>VALUES</code>, <code>UPDATE</code>, <code>SET</code>, <code>WITH</code> et <code>UNION</code> commencent une nouvelle ligne ; leur contenu est indenté d’un niveau.</li><li><strong>Les jointures</strong> (<code>JOIN</code>, <code>LEFT JOIN</code>, <code>INNER JOIN</code> et les autres variantes) ont leur propre ligne dans le bloc FROM ; la condition <code>ON</code> reste sur cette ligne.</li><li><strong>AND et OR</strong> au premier niveau d’une condition ouvrent une nouvelle ligne. Entre parenthèses, dans les appels de fonction et les listes <code>IN</code>, tout reste sur une ligne.</li><li><strong>Les virgules</strong> de premier niveau placent chaque colonne ou valeur sur sa propre ligne.</li><li><strong>Sous-requêtes :</strong> un <code>SELECT</code> ou <code>WITH</code> entre parenthèses est indenté d’un bloc supplémentaire et refermé sur sa propre ligne.</li><li><strong>Les mots-clés</strong> passent en majuscules ; les noms de tables, de colonnes et les alias gardent votre orthographe.</li><li><strong>Chaînes et commentaires</strong> ne sont pas modifiés. Un commentaire <code>--</code> termine la ligne, un commentaire <code>/* … */</code> reste à sa place.</li><li><strong>Plusieurs instructions</strong> séparées par <code>;</code> sont formatées l’une après l’autre, séparées par une ligne vide.</li></ul>
HTML
    ],
    [
        'title' => 'Exemple',
        'icon' => 'code-slash',
        'content' => <<<HTML
<p>Une requête typique sur une seule ligne, tirée d’un fichier de log :</p><pre class="bg-body-secondary p-3 rounded"><code>select u.id, u.name, count(o.id) as orders from users u left join orders o on o.user_id = u.id where u.active = 1 and u.name like '%a%' group by u.id, u.name order by orders desc limit 10</code></pre><p>Avec une indentation de 4 espaces, le formateur renvoie :</p><pre class="bg-body-secondary p-3 rounded"><code>SELECT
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
        'title' => 'Limites et conseils',
        'icon' => 'exclamation-triangle',
        'content' => <<<HTML
<ul><li><strong>Pas un validateur :</strong> le formateur ne modifie que les espaces et la casse des mots-clés. Il ne vérifie pas la syntaxe : une faute de frappe comme <code>selec</code> passe telle quelle, sans message d’erreur. Testez la requête dans votre base de données.</li><li><strong>Pas de gestion des dialectes :</strong> il s’appuie sur une liste fixe de mots-clés, pas sur un analyseur pour MySQL, PostgreSQL ou SQL Server. Les colonnes qui portent le nom d’un mot-clé, comme <code>date</code> ou <code>key</code>, passent elles aussi en majuscules, et dans <code>BETWEEN 1 AND 5</code> le <code>AND</code> part à la ligne.</li><li><strong>Espaces autour des opérateurs :</strong> chaque opérateur reçoit une espace de chaque côté, <code>a=1</code> devient donc <code>a = 1</code>. Vérifiez les formes inhabituelles : <code>t.*</code> ressort en <code>t. *</code>.</li><li><strong>Minification :</strong> supprime les commentaires <code>--</code> et <code>/* */</code> et réduit les blancs à une seule espace. Le texte entre guillemets reste tel quel, marques de commentaire et espaces répétées comprises. Les mots-clés gardent la casse saisie.</li></ul>
HTML
    ]
];

$usefulResources = [
    [
        'url' => 'https://fr.wikipedia.org/wiki/Structured_Query_Language',
        'title' => 'Wikipédia : Structured Query Language',
        'description' => 'Présentation du langage SQL, de son histoire et de la norme ISO'
    ],
    [
        'url' => 'https://fr.wikipedia.org/wiki/Jointure_(informatique)',
        'title' => 'Wikipédia : Jointure (informatique)',
        'description' => 'Les différents types de jointures expliqués avec des tables d’exemple'
    ],
    [
        'url' => 'https://www.sqlstyle.guide/fr/',
        'title' => 'Guide de style SQL de Simon Holywell',
        'description' => 'Conventions répandues pour le nommage, la casse et la mise en page du SQL'
    ],
    [
        'url' => 'https://learn.microsoft.com/fr-fr/sql/t-sql/queries/select-transact-sql',
        'title' => 'Microsoft Learn : SELECT (Transact-SQL)',
        'description' => 'Structure et clauses de l’instruction SELECT dans SQL Server'
    ],
    [
        'url' => 'https://www.postgresql.org/docs/current/sql-select.html',
        'title' => 'PostgreSQL : SELECT',
        'description' => 'Syntaxe complète de SELECT avec WITH, JOIN, GROUP BY et LIMIT (en anglais)'
    ]
];

require_once __DIR__ . '/../../partials/tool-base.php';
