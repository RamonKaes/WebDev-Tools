<?php

declare(strict_types=1);

// Start output buffering for HTML minification
ob_start();

// Alias page: runs codeFormatterTool with a preset (see config/tools.php)
$toolId = 'sqlFormatter';
$lang = 'pt';
$featuresSectionTitle = 'Recursos';
$resourcesSectionTitle = 'Recursos úteis';

$features = [
    'Formata SQL com uma cláusula por linha',
    'Palavras-chave em maiúsculas, nomes de tabelas e colunas ficam como estão',
    'Indentação para subconsultas, JOINs e condições AND/OR',
    'Indentação com 2 espaços, 4 espaços ou tab',
    'Modo minificar deixa a consulta em uma única linha',
    'Roda inteiramente no seu navegador, nada é enviado'
];

$additionalSections = [
    [
        'title' => 'Quando vale a pena formatar SQL',
        'icon' => 'lightbulb',
        'content' => <<<HTML
<p>SQL quase nunca chega em formato legível. Consultas copiadas de um log da aplicação, da saída de depuração de um ORM ou do log de consultas lentas costumam vir numa linha só, enorme, e as escritas à mão mudam de estilo de um desenvolvedor para outro. Com <strong>uma cláusula por linha</strong> você enxerga na hora quais tabelas são unidas, quais condições filtram as linhas e onde cada subconsulta começa e termina.</p><p>Esta página abre o formatador de código já com SQL e o modo embelezar selecionados. Cole a consulta, escolha 2 espaços, 4 espaços ou tab, e copie o resultado ou baixe como arquivo <code>.sql</code>. Tudo é processado no seu navegador, então nomes de tabelas e valores reais das suas consultas não saem do seu computador.</p>
HTML
    ],
    [
        'title' => 'Como a consulta é organizada',
        'icon' => 'list-nested',
        'content' => <<<HTML
<ul><li><strong>Cláusulas</strong> como <code>SELECT</code>, <code>FROM</code>, <code>WHERE</code>, <code>GROUP BY</code>, <code>HAVING</code>, <code>ORDER BY</code>, <code>LIMIT</code>, <code>INSERT INTO</code>, <code>VALUES</code>, <code>UPDATE</code>, <code>SET</code>, <code>WITH</code> e <code>UNION</code> começam uma nova linha, com o conteúdo indentado um nível abaixo.</li><li><strong>JOINs</strong> (<code>JOIN</code>, <code>LEFT JOIN</code>, <code>INNER JOIN</code> e as demais variantes) ganham linha própria dentro do bloco FROM; a condição <code>ON</code> fica na mesma linha.</li><li><strong>AND e OR</strong> no nível superior de uma condição abrem uma nova linha. Dentro de parênteses, chamadas de função e listas <code>IN</code>, tudo fica numa linha só.</li><li><strong>Vírgulas</strong> no nível superior colocam cada coluna ou valor em sua própria linha.</li><li><strong>Subconsultas:</strong> um <code>SELECT</code> ou <code>WITH</code> entre parênteses é indentado um bloco mais fundo e fechado em linha própria.</li><li><strong>Palavras-chave</strong> vão para maiúsculas; nomes de tabelas, colunas e aliases mantêm a grafia que você usou.</li><li><strong>Strings e comentários</strong> não são alterados. Um comentário <code>--</code> encerra a linha, e um <code>/* … */</code> fica onde estava.</li><li><strong>Várias instruções</strong> separadas por <code>;</code> são formatadas uma após a outra, com uma linha em branco entre elas.</li></ul>
HTML
    ],
    [
        'title' => 'Exemplo',
        'icon' => 'code-slash',
        'content' => <<<HTML
<p>Uma consulta típica de uma linha só, tirada de um log:</p><pre class="bg-body-secondary p-3 rounded"><code>select u.id, u.name, count(o.id) as orders from users u left join orders o on o.user_id = u.id where u.active = 1 and u.name like '%a%' group by u.id, u.name order by orders desc limit 10</code></pre><p>Com indentação de 4 espaços, o formatador devolve:</p><pre class="bg-body-secondary p-3 rounded"><code>SELECT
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
        'title' => 'Limitações e dicas',
        'icon' => 'exclamation-triangle',
        'content' => <<<HTML
<ul><li><strong>Não é um validador:</strong> o formatador só mexe nos espaços e na caixa das palavras-chave. Ele não verifica a sintaxe, então um erro de digitação como <code>selec</code> passa sem mudança e sem aviso. Teste a consulta no seu banco de dados.</li><li><strong>Não reconhece dialetos:</strong> ele usa uma lista fixa de palavras-chave, não um parser para MySQL, PostgreSQL ou SQL Server. Colunas com nome de palavra-chave, como <code>date</code> ou <code>key</code>, também vão para maiúsculas, e em <code>BETWEEN 1 AND 5</code> o <code>AND</code> pula para uma nova linha.</li><li><strong>Espaços em volta de operadores:</strong> cada operador recebe um espaço de cada lado, então <code>a=1</code> vira <code>a = 1</code>. Confira formas incomuns: <code>t.*</code> sai como <code>t. *</code>.</li><li><strong>Minificar:</strong> remove comentários <code>--</code> e <code>/* */</code> e reduz os espaços em branco a um único espaço. O texto entre aspas fica exatamente como está, inclusive marcas de comentário e espaços repetidos. As palavras-chave mantêm a caixa que você digitou.</li></ul>
HTML
    ]
];

$usefulResources = [
    [
        'url' => 'https://pt.wikipedia.org/wiki/SQL',
        'title' => 'Wikipédia: SQL',
        'description' => 'Introdução à linguagem SQL, sua história e o padrão ISO'
    ],
    [
        'url' => 'https://pt.wikipedia.org/wiki/Join_(SQL)',
        'title' => 'Wikipédia: Join (SQL)',
        'description' => 'Tipos de join explicados com tabelas de exemplo'
    ],
    [
        'url' => 'https://www.sqlstyle.guide/pt-br/',
        'title' => 'Guia de Estilo SQL de Simon Holywell',
        'description' => 'Convenções muito usadas para nomes, maiúsculas e layout de SQL'
    ],
    [
        'url' => 'https://learn.microsoft.com/pt-br/sql/t-sql/queries/select-transact-sql',
        'title' => 'Microsoft Learn: SELECT (Transact-SQL)',
        'description' => 'Estrutura e cláusulas da instrução SELECT no SQL Server'
    ],
    [
        'url' => 'https://www.postgresql.org/docs/current/sql-select.html',
        'title' => 'PostgreSQL: SELECT',
        'description' => 'Sintaxe completa do SELECT com WITH, JOIN, GROUP BY e LIMIT (em inglês)'
    ]
];

require_once __DIR__ . '/../../partials/tool-base.php';
