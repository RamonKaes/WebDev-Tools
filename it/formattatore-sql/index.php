<?php

declare(strict_types=1);

// Start output buffering for HTML minification
ob_start();

// Alias page: runs codeFormatterTool with a preset (see config/tools.php)
$toolId = 'sqlFormatter';
$lang = 'it';
$featuresSectionTitle = 'Funzionalità';
$resourcesSectionTitle = 'Risorse utili';

$features = [
    'Formatta SQL con una clausola per riga',
    'Parole chiave in maiuscolo, nomi di tabelle e colonne invariati',
    'Indentazione per subquery, JOIN e condizioni AND/OR',
    'Indentazione con 2 spazi, 4 spazi o tab',
    'Modalità minify per portare la query su una sola riga',
    'Funziona interamente nel tuo browser, non viene caricato nulla'
];

$additionalSections = [
    [
        'title' => 'Quando serve formattare SQL',
        'icon' => 'lightbulb',
        'content' => <<<HTML
<p>L’SQL arriva raramente in una forma leggibile. Le query copiate dai log di un’applicazione, dall’output di debug di un ORM o dallo slow query log stanno di solito su un’unica riga lunghissima, e quelle scritte a mano cambiano stile da uno sviluppatore all’altro. Con <strong>una clausola per riga</strong> vedi subito quali tabelle vengono unite, quali condizioni filtrano le righe e dove inizia e finisce ogni subquery.</p><p>Questa pagina apre il formattatore di codice con SQL e la modalità abbellisci già selezionati. Incolla la query, scegli 2 spazi, 4 spazi o tab, poi copia il risultato o scaricalo come file <code>.sql</code>. Tutto avviene nel tuo browser: nomi di tabelle e valori reali delle tue query non lasciano il tuo computer.</p>
HTML
    ],
    [
        'title' => 'Come viene impaginata la query',
        'icon' => 'list-nested',
        'content' => <<<HTML
<ul><li><strong>Le clausole</strong> come <code>SELECT</code>, <code>FROM</code>, <code>WHERE</code>, <code>GROUP BY</code>, <code>HAVING</code>, <code>ORDER BY</code>, <code>LIMIT</code>, <code>INSERT INTO</code>, <code>VALUES</code>, <code>UPDATE</code>, <code>SET</code>, <code>WITH</code> e <code>UNION</code> iniziano una nuova riga, con il contenuto indentato di un livello.</li><li><strong>I JOIN</strong> (<code>JOIN</code>, <code>LEFT JOIN</code>, <code>INNER JOIN</code> e le altre varianti) hanno una riga propria nel blocco FROM; la condizione <code>ON</code> resta sulla stessa riga.</li><li><strong>AND e OR</strong> al primo livello di una condizione aprono una nuova riga. Tra parentesi, nelle chiamate di funzione e nelle liste <code>IN</code> tutto resta su una riga.</li><li><strong>Le virgole</strong> al primo livello mettono ogni colonna o valore su una riga propria.</li><li><strong>Subquery:</strong> un <code>SELECT</code> o <code>WITH</code> tra parentesi viene indentato di un blocco in più e chiuso su una riga propria.</li><li><strong>Le parole chiave</strong> diventano maiuscole; nomi di tabelle, colonne e alias mantengono la tua grafia.</li><li><strong>Stringhe e commenti</strong> restano intatti. Un commento <code>--</code> chiude la riga, un commento <code>/* … */</code> resta dov’era.</li><li><strong>Più istruzioni</strong> separate da <code>;</code> vengono formattate una dopo l’altra, con una riga vuota in mezzo.</li></ul>
HTML
    ],
    [
        'title' => 'Esempio',
        'icon' => 'code-slash',
        'content' => <<<HTML
<p>Una tipica query su una sola riga presa da un file di log:</p><pre class="bg-body-secondary p-3 rounded"><code>select u.id, u.name, count(o.id) as orders from users u left join orders o on o.user_id = u.id where u.active = 1 and u.name like '%a%' group by u.id, u.name order by orders desc limit 10</code></pre><p>Con un’indentazione di 4 spazi il formattatore restituisce:</p><pre class="bg-body-secondary p-3 rounded"><code>SELECT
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
        'title' => 'Limiti e consigli',
        'icon' => 'exclamation-triangle',
        'content' => <<<HTML
<ul><li><strong>Non è un validatore:</strong> il formattatore cambia solo gli spazi e le maiuscole delle parole chiave. Non controlla la sintassi, quindi un errore di battitura come <code>selec</code> passa invariato e senza avvisi. Prova la query nel tuo database.</li><li><strong>Non riconosce i dialetti:</strong> si basa su un elenco fisso di parole chiave, non su un parser per MySQL, PostgreSQL o SQL Server. Le colonne che si chiamano come una parola chiave, ad esempio <code>date</code> o <code>key</code>, finiscono anch’esse in maiuscolo, e in <code>BETWEEN 1 AND 5</code> l’<code>AND</code> va a capo.</li><li><strong>Spazi intorno agli operatori:</strong> ogni operatore riceve uno spazio per lato, quindi <code>a=1</code> diventa <code>a = 1</code>. Controlla le forme insolite: <code>t.*</code> esce come <code>t. *</code>.</li><li><strong>Minify:</strong> elimina i commenti <code>--</code> e <code>/* */</code> e riduce gli spazi bianchi a uno solo. Il testo tra virgolette resta esattamente com’è, compresi segni di commento e spazi ripetuti. Le parole chiave mantengono le maiuscole o minuscole che hai scritto.</li></ul>
HTML
    ]
];

$usefulResources = [
    [
        'url' => 'https://it.wikipedia.org/wiki/Structured_Query_Language',
        'title' => 'Wikipedia: Structured Query Language',
        'description' => 'Introduzione al linguaggio SQL, alla sua storia e allo standard ISO'
    ],
    [
        'url' => 'https://it.wikipedia.org/wiki/Join_(SQL)',
        'title' => 'Wikipedia: Join (SQL)',
        'description' => 'I tipi di join spiegati con tabelle di esempio'
    ],
    [
        'url' => 'https://www.sqlstyle.guide/it/',
        'title' => 'Guida allo stile SQL di Simon Holywell',
        'description' => 'Convenzioni diffuse per nomi, maiuscole e impaginazione dell’SQL'
    ],
    [
        'url' => 'https://learn.microsoft.com/it-it/sql/t-sql/queries/select-transact-sql',
        'title' => 'Microsoft Learn: SELECT (Transact-SQL)',
        'description' => 'Struttura e clausole dell’istruzione SELECT in SQL Server'
    ],
    [
        'url' => 'https://www.postgresql.org/docs/current/sql-select.html',
        'title' => 'PostgreSQL: SELECT',
        'description' => 'Sintassi completa di SELECT con WITH, JOIN, GROUP BY e LIMIT (in inglese)'
    ]
];

require_once __DIR__ . '/../../partials/tool-base.php';
