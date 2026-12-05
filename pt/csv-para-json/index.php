<?php

declare(strict_types=1);

// Start output buffering for HTML minification
ob_start();

// Alias page: runs dataConverterTool with a preset (see config/tools.php)
$toolId = 'csvToJsonConverter';
$lang = 'pt';
$featuresSectionTitle = 'Recursos';
$resourcesSectionTitle = 'Recursos úteis';

$features = [
    'Converte linhas CSV em um array JSON de objetos',
    'Vírgula, ponto e vírgula ou tabulação como delimitador',
    'A linha de cabeçalho vira as chaves, ou column1, column2 …',
    'Campos entre aspas com delimitadores, quebras de linha e aspas duplicadas',
    'Indentação com 2 ou 4 espaços, tabulação ou saída compacta',
    'Roda inteiramente no seu navegador, nada é enviado'
];

$additionalSections = [
    [
        'title' => 'Quando converter CSV para JSON',
        'icon' => 'table',
        'content' => <<<HTML
<p>Planilhas do Excel e do Google Sheets, ERPs e bancos de dados exportam tabelas em CSV, enquanto APIs REST, código JavaScript e bancos como o MongoDB esperam JSON. Para subir um catálogo de produtos para um site, montar dados de teste para uma API ou popular um banco, você precisa fazer essa conversão.</p>
<p>O conversor transforma cada linha em um objeto JSON e junta todos em um array. Os nomes das colunas da primeira linha viram as chaves.</p>
HTML
    ],
    [
        'title' => 'Como o conversor lê o seu CSV',
        'icon' => 'sliders',
        'content' => <<<HTML
<p>No Brasil a vírgula é o separador decimal, por isso o Excel em português costuma salvar o CSV com <strong>ponto e vírgula</strong>. Nesse caso, escolha <em>Ponto e vírgula (;)</em> acima.</p>
<ul>
<li><strong>Delimitador:</strong> vírgula, ponto e vírgula ou tabulação. Outros caracteres, como a barra vertical <code>|</code>, não estão disponíveis.</li>
<li><strong>Cabeçalho:</strong> ativado por padrão. Sem cabeçalho, as chaves se chamam <code>column1</code>, <code>column2</code> etc.</li>
<li><strong>Aspas conforme a RFC 4180:</strong> um campo entre <code>"…"</code> pode conter o delimitador, quebras de linha e aspas escritas duas vezes (<code>""</code>).</li>
<li><strong>Linhas em branco</strong> são ignoradas; finais de linha do Windows e do Unix funcionam.</li>
<li><strong>Todos os valores continuam como texto.</strong> <code>0,15</code> vira <code>"0,15"</code> e <code>01310-100</code> continua <code>"01310-100"</code>. Nada é interpretado como número, então a vírgula decimal e os zeros à esquerda do CEP são preservados.</li>
</ul>
HTML
    ],
    [
        'title' => 'Exemplo com ponto e vírgula',
        'icon' => 'code-square',
        'content' => <<<HTML
<p>Uma exportação típica do Excel em português, lida com ponto e vírgula e cabeçalho ativado:</p>
<pre class="bg-body-secondary p-3 rounded"><code>Produto;Preço;Estoque
"Parafuso; zincado";0,15;1200
Porca M8;0,08;</code></pre>
<p>Resultado com a indentação padrão de 2 espaços:</p>
<pre class="bg-body-secondary p-3 rounded"><code>[
  {
    "Produto": "Parafuso; zincado",
    "Preço": "0,15",
    "Estoque": "1200"
  },
  {
    "Produto": "Porca M8",
    "Preço": "0,08",
    "Estoque": ""
  }
]</code></pre>
<p>O ponto e vírgula no primeiro produto é mantido porque o campo está entre aspas, e o último campo vazio vira uma string vazia.</p>
HTML
    ],
    [
        'title' => 'Armadilhas comuns',
        'icon' => 'exclamation-triangle',
        'content' => <<<HTML
<ul>
<li><strong>Delimitador errado:</strong> se cada objeto tem uma única chave com a linha inteira, seu arquivo usa outro separador. Troque e clique em Converter de novo.</li>
<li><strong>Espaços depois do delimitador</strong> são mantidos: <code>Nome; Cidade</code> gera a chave <code>" Cidade"</code>.</li>
<li><strong>Linhas desiguais:</strong> campos que faltam no fim da linha ficam fora do objeto; campos a mais vão para a chave <code>"undefined"</code>.</li>
<li><strong>Colunas com o mesmo nome:</strong> vale a última.</li>
<li><strong>Aspas não fechadas:</strong> todo o restante é lido como um único campo, sem mensagem de erro.</li>
</ul>
HTML
    ]
];

$usefulResources = [
    [
        'url' => 'https://pt.wikipedia.org/wiki/Comma-separated_values',
        'title' => 'Wikipédia: Comma-separated values',
        'description' => 'O que é o formato CSV e por que existem tantas variações'
    ],
    [
        'url' => 'https://pt.wikipedia.org/wiki/JSON',
        'title' => 'Wikipédia: JSON',
        'description' => 'Introdução ao JSON, sua sintaxe e seus tipos de dados'
    ],
    [
        'url' => 'https://datatracker.ietf.org/doc/html/rfc4180',
        'title' => 'RFC 4180: formato CSV',
        'description' => 'A especificação de aspas, delimitadores e quebras de linha (em inglês)'
    ],
    [
        'url' => 'https://developer.mozilla.org/pt-BR/docs/Web/JavaScript/Reference/Global_Objects/JSON',
        'title' => 'MDN: JSON',
        'description' => 'Como ler e gerar JSON em JavaScript'
    ],
    [
        'url' => 'https://support.microsoft.com/pt-br/office/importar-ou-exportar-arquivos-de-texto-txt-ou-csv-5250ac4c-663c-47ce-937b-339e391393ba',
        'title' => 'Microsoft: Importar ou exportar arquivos de texto (.txt ou .csv)',
        'description' => 'Como salvar uma planilha do Excel como CSV e escolher o delimitador'
    ]
];

require_once __DIR__ . '/../../partials/tool-base.php';
