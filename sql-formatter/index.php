<?php

declare(strict_types=1);

// Start output buffering for HTML minification
ob_start();

// Alias page: runs codeFormatterTool with a preset (see config/tools.php)
$toolId = 'sqlFormatter';
$lang = 'en';
$featuresSectionTitle = 'Features';
$resourcesSectionTitle = 'Useful Resources';

$features = [
    'Formats SQL with one clause per line',
    'Upper-cases SQL keywords, keeps your table and column names',
    'Indents subqueries, JOINs and AND/OR conditions',
    'Indentation with 2 spaces, 4 spaces or tabs',
    'Minify mode puts a query on a single line',
    'Runs entirely in your browser, nothing is uploaded'
];

$additionalSections = [
    [
        'title' => 'When a SQL Formatter Helps',
        'icon' => 'lightbulb',
        'content' => <<<HTML
<p>SQL rarely arrives in a readable shape. Queries copied from application logs, ORM debug output or a slow-query report usually sit on one long line, and hand-written queries drift apart in style from one developer to the next. With <strong>one clause per line</strong> you see at a glance which tables are joined, which conditions filter the rows and where a subquery begins and ends.</p><p>This page opens the Code Formatter with SQL and beautify mode already selected. Paste a query, choose 2 spaces, 4 spaces or a tab, then copy the result or download it as a <code>.sql</code> file. Everything happens in your browser, so queries containing table names or real values never leave your machine.</p>
HTML
    ],
    [
        'title' => 'How Your Query Is Laid Out',
        'icon' => 'list-nested',
        'content' => <<<HTML
<ul><li><strong>Clauses</strong> such as <code>SELECT</code>, <code>FROM</code>, <code>WHERE</code>, <code>GROUP BY</code>, <code>HAVING</code>, <code>ORDER BY</code>, <code>LIMIT</code>, <code>INSERT INTO</code>, <code>VALUES</code>, <code>UPDATE</code>, <code>SET</code>, <code>WITH</code> and <code>UNION</code> start a new line, with their content indented one level below.</li><li><strong>Joins</strong> (<code>JOIN</code>, <code>LEFT JOIN</code>, <code>INNER JOIN</code> and the other variants) get their own line inside the FROM block; the <code>ON</code> condition stays on that line.</li><li><strong>AND / OR</strong> at the top level of a condition start a new line. Inside parentheses, function calls and <code>IN</code> lists everything stays on one line.</li><li><strong>Commas</strong> at the top level put each column or value on its own line.</li><li><strong>Subqueries:</strong> a <code>SELECT</code> or <code>WITH</code> inside parentheses is indented one block deeper and closed on its own line.</li><li><strong>Keywords</strong> are written in upper case; table names, column names and aliases keep your spelling.</li><li><strong>Strings and comments</strong> stay untouched. A <code>--</code> comment ends the line, a <code>/* … */</code> comment stays where it was.</li><li><strong>Several statements</strong> separated by <code>;</code> are formatted one after the other, with a blank line between them.</li></ul>
HTML
    ],
    [
        'title' => 'Example',
        'icon' => 'code-slash',
        'content' => <<<HTML
<p>A typical one-line query from a log file:</p><pre class="bg-body-secondary p-3 rounded"><code>select u.id, u.name, count(o.id) as orders from users u left join orders o on o.user_id = u.id where u.active = 1 and u.name like '%a%' group by u.id, u.name order by orders desc limit 10</code></pre><p>With 4 spaces of indentation the formatter returns:</p><pre class="bg-body-secondary p-3 rounded"><code>SELECT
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
        'title' => 'Limits and Tips',
        'icon' => 'exclamation-triangle',
        'content' => <<<HTML
<ul><li><strong>Not a validator:</strong> the formatter only changes whitespace and the case of keywords. It does not check your syntax, so a typo such as <code>selec</code> passes through unchanged without an error. Test the query in your database.</li><li><strong>Not dialect-aware:</strong> it works from a fixed keyword list, not a parser for MySQL, PostgreSQL or SQL Server. Column names that are also keywords, such as <code>date</code> or <code>key</code>, are upper-cased as well, and in <code>BETWEEN 1 AND 5</code> the <code>AND</code> moves to a new line.</li><li><strong>Operator spacing:</strong> operators get a space on each side, so <code>a=1</code> becomes <code>a = 1</code>. Check unusual forms: <code>t.*</code> comes out as <code>t. *</code>.</li><li><strong>Minify:</strong> removes <code>--</code> and <code>/* */</code> comments and collapses whitespace to single spaces. Text inside quotes stays exactly as written, comment markers and repeated spaces included. Keywords keep the case you typed.</li></ul>
HTML
    ]
];

$usefulResources = [
    [
        'url' => 'https://en.wikipedia.org/wiki/SQL',
        'title' => 'Wikipedia: SQL',
        'description' => 'Overview of the SQL language, its history and the ISO standard'
    ],
    [
        'url' => 'https://en.wikipedia.org/wiki/Join_(SQL)',
        'title' => 'Wikipedia: Join (SQL)',
        'description' => 'Inner, outer and cross joins explained with example tables'
    ],
    [
        'url' => 'https://www.sqlstyle.guide/',
        'title' => 'SQL Style Guide by Simon Holywell',
        'description' => 'Widely used conventions for naming, keyword case and layout of SQL'
    ],
    [
        'url' => 'https://www.postgresql.org/docs/current/sql-select.html',
        'title' => 'PostgreSQL: SELECT',
        'description' => 'Complete syntax of SELECT, including WITH, JOIN, GROUP BY and LIMIT'
    ],
    [
        'url' => 'https://www.sqlite.org/lang_select.html',
        'title' => 'SQLite: SELECT',
        'description' => 'Syntax diagrams for the SELECT statement in SQLite'
    ]
];

require_once __DIR__ . '/../partials/tool-base.php';
