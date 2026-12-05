<?php

declare(strict_types=1);

// Start output buffering for HTML minification
ob_start();

// Alias page: runs codeFormatterTool with a preset (see config/tools.php)
$toolId = 'jsMinifier';
$lang = 'pt';
$featuresSectionTitle = 'Recursos';
$resourcesSectionTitle = 'Recursos úteis';

$features = [
    'Minifica JavaScript com o Terser 5.31',
    'Remove espaços, quebras de linha e todos os comentários',
    'Elimina código inalcançável e variáveis locais não usadas',
    'Nomes de variáveis e funções continuam legíveis',
    'Copie o resultado ou baixe como arquivo .js',
    'Tudo roda no seu navegador, nada é enviado'
];

$additionalSections = [
    [
        'title' => 'O que acontece ao minificar JavaScript',
        'icon' => 'info-circle',
        'content' => <<<HTML
<p>Indentação, linhas em branco e comentários existem para quem lê o código; o navegador não precisa deles. Quando você <strong>minifica JavaScript</strong>, tudo isso sai: o arquivo fica menor, baixa mais rápido e é interpretado antes. Um minificador costuma fazer quatro coisas:</p>
<ul>
  <li><strong>Espaços e comentários:</strong> são apagados.</li>
  <li><strong>Compressão:</strong> o código é reescrito numa forma equivalente mais curta, por exemplo juntando declarações ou tirando chaves desnecessárias.</li>
  <li><strong>Código morto:</strong> trechos que nunca executam e variáveis locais que ninguém usa são removidos.</li>
  <li><strong>Renomeação (mangling):</strong> muitos minificadores também encurtam nomes locais, de <code>precoTotal</code> para <code>t</code>.</li>
</ul>
<p>Esta ferramenta faz as três primeiras. A renomeação está desligada de propósito.</p>
HTML
    ],
    [
        'title' => 'Como este minificador trata o seu código',
        'icon' => 'gear',
        'content' => <<<HTML
<p>Na primeira minificação, a página carrega o <strong>Terser 5.31.0</strong> pela CDN jsDelivr. A tag script tem um hash de Subresource Integrity, então o navegador recusa o arquivo se ele tiver sido alterado. Depois disso, tudo acontece no seu navegador e o seu código não sai do seu computador.</p>
<ul>
  <li>A etapa <code>compress</code> do Terser está ativa, incluindo a remoção de código morto.</li>
  <li>Chamadas a <code>console.*</code> e instruções <code>debugger</code> são <strong>mantidas</strong>.</li>
  <li>Os nomes <strong>não são encurtados</strong>: a saída continua legível e as mensagens de erro mostram os seus próprios identificadores, ao custo de um arquivo um pouco maior.</li>
  <li><strong>Todos</strong> os comentários são removidos, inclusive avisos de licença no formato <code>/*! … */</code>.</li>
  <li>Nenhum source map é gerado.</li>
</ul>
<p>Se o código tiver erro de sintaxe, não há saída: aparece a mensagem do parser do Terser. Se o Terser não carregar (sem internet ou CDN bloqueada), a ferramenta mostra um erro e não usa outro método no lugar; basta tentar de novo quando a conexão voltar.</p>
HTML
    ],
    [
        'title' => 'Exemplo',
        'icon' => 'code-slash',
        'content' => <<<HTML
<pre class="bg-body-secondary p-3 rounded"><code>/*! my-lib v1.0 | MIT */
// Soma todos os preços
function total(items) {
  const debug = false;
  let sum = 0;
  for (const item of items) {
    sum += item.price;
  }
  if (debug) {
    console.log("sum", sum);
  }
  return sum;
}
console.log(total([{ price: 2 }, { price: 3 }]));</code></pre>
<p>Depois de minificado, tudo vira uma linha só. Os dois comentários somem, inclusive o aviso de licença. Como <code>debug</code> é sempre <code>false</code>, o Terser remove a variável junto com todo o bloco <code>if</code>. As chaves em volta do corpo do laço, que tem uma única instrução, também caem. O último <code>console.log</code> continua lá, e <code>total</code>, <code>items</code>, <code>sum</code> e <code>item</code> mantêm os nomes.</p>
HTML
    ],
    [
        'title' => 'Dicas antes de publicar',
        'icon' => 'lightbulb',
        'content' => <<<HTML
<ul>
  <li><strong>Guarde o original:</strong> código minificado é quase impossível de manter. Edite sempre o arquivo-fonte e minifique de novo.</li>
  <li><strong>Source maps para depurar:</strong> num processo de build, deixe o bundler ou a CLI do Terser gerar um source map para que as ferramentas do navegador mostrem as linhas originais. Esta ferramenta é ideal para arquivos avulsos.</li>
  <li><strong>Comentários de licença:</strong> se a licença exigir o aviso, coloque-o de volta no início da saída.</li>
  <li><strong>Código global permanece:</strong> funções e variáveis de nível superior sem uso não são removidas, porque outro script da página pode usá-las.</li>
  <li><strong>Sintaxe:</strong> módulos ES (<code>import</code>/<code>export</code>) e sintaxe moderna funcionam até onde o Terser 5.31 oferece suporte. TypeScript e JSX precisam ser compilados para JavaScript antes.</li>
</ul>
HTML
    ]
];

$usefulResources = [
    [
        'url' => 'https://developer.mozilla.org/pt-BR/docs/Web/JavaScript/Guide/Modules',
        'title' => 'MDN: Módulos JavaScript',
        'description' => 'Guia dos módulos ES com import e export'
    ],
    [
        'url' => 'https://pt.wikipedia.org/wiki/JavaScript',
        'title' => 'Wikipédia: JavaScript',
        'description' => 'História e características da linguagem JavaScript'
    ],
    [
        'url' => 'https://terser.org/docs/api-reference/',
        'title' => 'Terser: referência da API',
        'description' => 'Documentação oficial do minificador usado nesta ferramenta (em inglês)'
    ],
    [
        'url' => 'https://developer.mozilla.org/en-US/docs/Glossary/Source_map',
        'title' => 'MDN: Source map',
        'description' => 'Como os source maps ligam o código minificado ao original (em inglês)'
    ],
    [
        'url' => 'https://developer.mozilla.org/en-US/docs/Web/Security/Subresource_Integrity',
        'title' => 'MDN: Subresource Integrity',
        'description' => 'Como hashes de integridade protegem scripts carregados de uma CDN (em inglês)'
    ]
];

require_once __DIR__ . '/../../partials/tool-base.php';
