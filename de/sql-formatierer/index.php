<?php

declare(strict_types=1);

// Start output buffering for HTML minification
ob_start();

// Alias page: runs codeFormatterTool with a preset (see config/tools.php)
$toolId = 'sqlFormatter';
$lang = 'de';
$featuresSectionTitle = 'Funktionen';
$resourcesSectionTitle = 'Nützliche Ressourcen';

$features = [
    'SQL formatieren mit einer Klausel pro Zeile',
    'Schlüsselwörter in Großbuchstaben, Tabellen- und Spaltennamen bleiben unverändert',
    'Einrückung für Unterabfragen, JOINs und AND/OR-Bedingungen',
    'Einrückung mit 2 Leerzeichen, 4 Leerzeichen oder Tab',
    'Minify-Modus bringt eine Abfrage auf eine Zeile',
    'Läuft komplett im Browser, nichts wird hochgeladen'
];

$additionalSections = [
    [
        'title' => 'Wozu SQL formatieren?',
        'icon' => 'lightbulb',
        'content' => <<<HTML
<p>SQL-Abfragen landen selten in lesbarer Form auf dem Tisch. Was aus einem Anwendungslog, der Debug-Ausgabe eines ORM oder dem Slow-Query-Log stammt, steht meist in einer einzigen langen Zeile, und von Hand geschriebene Abfragen sehen bei jedem im Team etwas anders aus. Steht <strong>jede Klausel in einer eigenen Zeile</strong>, erkennen Sie sofort, welche Tabellen verknüpft werden, welche Bedingungen filtern und wo eine Unterabfrage beginnt und endet.</p><p>Diese Seite öffnet den Code-Formatierer mit voreingestelltem SQL und Verschönern-Modus. Fügen Sie Ihre Abfrage ein, wählen Sie 2 Leerzeichen, 4 Leerzeichen oder einen Tab und kopieren Sie das Ergebnis oder laden Sie es als <code>.sql</code>-Datei herunter. Die Verarbeitung findet ausschließlich im Browser statt: Tabellennamen und echte Werte aus Ihren Abfragen verlassen Ihren Rechner nicht.</p>
HTML
    ],
    [
        'title' => 'So wird Ihre Abfrage aufgebaut',
        'icon' => 'list-nested',
        'content' => <<<HTML
<ul><li><strong>Klauseln</strong> wie <code>SELECT</code>, <code>FROM</code>, <code>WHERE</code>, <code>GROUP BY</code>, <code>HAVING</code>, <code>ORDER BY</code>, <code>LIMIT</code>, <code>INSERT INTO</code>, <code>VALUES</code>, <code>UPDATE</code>, <code>SET</code>, <code>WITH</code> und <code>UNION</code> beginnen eine neue Zeile, ihr Inhalt folgt eine Ebene tiefer eingerückt.</li><li><strong>Joins</strong> (<code>JOIN</code>, <code>LEFT JOIN</code>, <code>INNER JOIN</code> und weitere Varianten) stehen in einer eigenen Zeile im FROM-Block, die <code>ON</code>-Bedingung bleibt in derselben Zeile.</li><li><strong>AND und OR</strong> auf oberster Ebene einer Bedingung beginnen eine neue Zeile. In Klammern, Funktionsaufrufen und <code>IN</code>-Listen bleibt alles in einer Zeile.</li><li><strong>Kommas</strong> auf oberster Ebene setzen jede Spalte und jeden Wert in eine eigene Zeile.</li><li><strong>Unterabfragen:</strong> Ein <code>SELECT</code> oder <code>WITH</code> in Klammern wird einen Block tiefer eingerückt und in einer eigenen Zeile geschlossen.</li><li><strong>Schlüsselwörter</strong> werden großgeschrieben, Tabellen- und Spaltennamen sowie Aliasse behalten Ihre Schreibweise.</li><li><strong>Strings und Kommentare</strong> bleiben unangetastet. Ein <code>--</code>-Kommentar beendet die Zeile, ein <code>/* … */</code>-Kommentar bleibt an seiner Stelle.</li><li><strong>Mehrere Anweisungen</strong>, getrennt durch <code>;</code>, werden nacheinander formatiert, jeweils durch eine Leerzeile getrennt.</li></ul>
HTML
    ],
    [
        'title' => 'Beispiel',
        'icon' => 'code-slash',
        'content' => <<<HTML
<p>Eine typische einzeilige Abfrage aus einer Logdatei:</p><pre class="bg-body-secondary p-3 rounded"><code>select u.id, u.name, count(o.id) as orders from users u left join orders o on o.user_id = u.id where u.active = 1 and u.name like '%a%' group by u.id, u.name order by orders desc limit 10</code></pre><p>Mit 4 Leerzeichen Einrückung liefert der Formatierer:</p><pre class="bg-body-secondary p-3 rounded"><code>SELECT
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
        'title' => 'Grenzen und Tipps',
        'icon' => 'exclamation-triangle',
        'content' => <<<HTML
<ul><li><strong>Keine Syntaxprüfung:</strong> Der Formatierer ändert nur Leerraum und die Schreibweise der Schlüsselwörter. Er prüft Ihre Abfrage nicht, ein Tippfehler wie <code>selec</code> wird ohne Fehlermeldung unverändert übernommen. Testen Sie die Abfrage deshalb in Ihrer Datenbank.</li><li><strong>Kein Dialekt-Parser:</strong> Grundlage ist eine feste Liste von Schlüsselwörtern, kein Parser für MySQL, PostgreSQL oder SQL Server. Spaltennamen, die zugleich Schlüsselwörter sind, etwa <code>date</code> oder <code>key</code>, werden ebenfalls großgeschrieben, und bei <code>BETWEEN 1 AND 5</code> rutscht das <code>AND</code> in eine neue Zeile.</li><li><strong>Leerzeichen um Operatoren:</strong> Operatoren erhalten auf beiden Seiten ein Leerzeichen, aus <code>a=1</code> wird <code>a = 1</code>. Prüfen Sie ungewöhnliche Schreibweisen: <code>t.*</code> wird zu <code>t. *</code>.</li><li><strong>Minify:</strong> Entfernt <code>--</code>- und <code>/* */</code>-Kommentare und fasst Leerraum zu einzelnen Leerzeichen zusammen. Text in Anführungszeichen bleibt genau so, wie er ist, samt Kommentarzeichen und mehrfachen Leerzeichen. Schlüsselwörter behalten Ihre Schreibweise.</li></ul>
HTML
    ]
];

$usefulResources = [
    [
        'url' => 'https://de.wikipedia.org/wiki/SQL',
        'title' => 'Wikipedia: SQL',
        'description' => 'Überblick über die Datenbanksprache SQL, ihre Geschichte und die ISO-Norm'
    ],
    [
        'url' => 'https://de.wikipedia.org/wiki/Join_(SQL)',
        'title' => 'Wikipedia: Join (SQL)',
        'description' => 'Inner, Outer und Cross Join anschaulich erklärt'
    ],
    [
        'url' => 'https://www.sqlstyle.guide/de/',
        'title' => 'SQL-Styleguide von Simon Holywell',
        'description' => 'Verbreitete Konventionen für Namen, Großschreibung und Layout von SQL'
    ],
    [
        'url' => 'https://learn.microsoft.com/de-de/sql/t-sql/queries/select-transact-sql',
        'title' => 'Microsoft Learn: SELECT (Transact-SQL)',
        'description' => 'Aufbau und Klauseln der SELECT-Anweisung in SQL Server'
    ],
    [
        'url' => 'https://www.postgresql.org/docs/current/sql-select.html',
        'title' => 'PostgreSQL: SELECT',
        'description' => 'Vollständige Syntax von SELECT mit WITH, JOIN, GROUP BY und LIMIT (auf Englisch)'
    ]
];

require_once __DIR__ . '/../../partials/tool-base.php';
