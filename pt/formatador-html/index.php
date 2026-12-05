<?php

declare(strict_types=1);

// Start output buffering for HTML minification
ob_start();

// Alias page: runs codeFormatterTool with a preset (see config/tools.php)
$toolId = 'htmlFormatter';
$lang = 'pt';
$featuresSectionTitle = 'Recursos';
$resourcesSectionTitle = 'Recursos úteis';

$features = [
    'Formata HTML com uma tag por linha e indentação limpa',
    'Indentação com 2 espaços, 4 espaços ou tabulação',
    'Elementos vazios e tags SVG autofechadas não deslocam a indentação',
    'O modo Minificar remove de novo comentários e quebras de linha',
    'Copie o resultado ou baixe como arquivo .html',
    'Roda no seu navegador, resultado como texto puro, sem upload'
];

$additionalSections = [
    [
        'title' => 'Quando você precisa formatar HTML',
        'icon' => 'info-circle',
        'content' => <<<HTML
<p>O HTML gerado por ferramentas de build, editores de CMS, construtores de e-mail ou o código-fonte de uma página costuma chegar em uma única linha sem fim. Um <strong>formatador de HTML</strong> coloca cada tag em sua própria linha e indenta cada nível de aninhamento. Assim você vê na hora qual elemento está dentro de qual, encontra uma tag de fechamento faltando e copia um bloco inteiro sem erro.</p>
<p>O caminho de volta está a um clique: <strong>Minificar</strong> remove de novo comentários e quebras de linha, por exemplo antes de colar um trecho em um template. Tudo acontece no seu navegador; o código nunca é enviado para um servidor.</p>
HTML
    ],
    [
        'title' => 'Como a ferramenta trata o seu código',
        'icon' => 'list-nested',
        'content' => <<<HTML
<ul>
  <li><strong>Quebras de linha:</strong> uma nova linha começa onde uma tag termina e a próxima começa. Texto escrito junto com tags inline fica em uma só linha, então <code>&lt;p&gt;Hello &lt;strong&gt;world&lt;/strong&gt;!&lt;/p&gt;</code> continua igual.</li>
  <li><strong>Elementos que contêm só texto</strong>, como <code>&lt;li&gt;One&lt;/li&gt;</code> ou um elemento personalizado como <code>&lt;my-badge&gt;New&lt;/my-badge&gt;</code>, ficam em uma linha e não abrem um novo nível.</li>
  <li><strong>Elementos vazios</strong> (<code>br</code>, <code>img</code>, <code>input</code>, <code>meta</code>, <code>link</code>, <code>hr</code> e os demais elementos void) e tags terminadas em <code>/&gt;</code>, como <code>&lt;path/&gt;</code>, <code>&lt;circle/&gt;</code> do SVG, nunca aumentam a indentação.</li>
  <li><strong>Comentários e o DOCTYPE</strong> ficam em uma linha própria.</li>
  <li><strong>Indentação:</strong> 4 espaços por padrão, ou 2 espaços ou uma tabulação.</li>
  <li><strong>Nada mais muda:</strong> os nomes das tags mantêm maiúsculas e minúsculas, os atributos mantêm a ordem e as aspas, e o conteúdo de <code>&lt;script&gt;</code> e <code>&lt;style&gt;</code> não é reformatado. Para isso, mude o formato para CSS ou JavaScript.</li>
</ul>
HTML
    ],
    [
        'title' => 'Exemplo: formatar e minificar um formulário',
        'icon' => 'code-slash',
        'content' => <<<HTML
<p>Entrada em uma única linha:</p>
<pre class="bg-body-secondary p-3 rounded"><code>&lt;form&gt;&lt;!-- busca --&gt;&lt;label for="q"&gt;Buscar&lt;/label&gt;&lt;input id="q" name="q"&gt;&lt;button&gt;Ir&lt;/button&gt;&lt;/form&gt;</code></pre>
<p>Resultado com indentação de 2 espaços:</p>
<pre class="bg-body-secondary p-3 rounded"><code>&lt;form&gt;
  &lt;!-- busca --&gt;
  &lt;label for="q"&gt;Buscar&lt;/label&gt;
  &lt;input id="q" name="q"&gt;
  &lt;button&gt;Ir&lt;/button&gt;
&lt;/form&gt;</code></pre>
<p>Minificado de novo, sem o comentário e sem quebras de linha:</p>
<pre class="bg-body-secondary p-3 rounded"><code>&lt;form&gt;&lt;label for="q"&gt;Buscar&lt;/label&gt;&lt;input id="q" name="q"&gt;&lt;button&gt;Ir&lt;/button&gt;&lt;/form&gt;</code></pre>
HTML
    ],
    [
        'title' => 'Armadilhas e dicas',
        'icon' => 'exclamation-triangle',
        'content' => <<<HTML
<ul>
  <li><strong>Não há áreas protegidas:</strong> <code>&lt;pre&gt;</code>, <code>&lt;textarea&gt;</code>, <code>&lt;script&gt;</code> e <code>&lt;style&gt;</code> são tratados como qualquer outro elemento. Ao embelezar, um <code>&lt;code&gt;</code> dentro de <code>&lt;pre&gt;</code> vai para uma linha própria e indentada, e o navegador passa a exibir o bloco de outro jeito. Ao minificar, toda sequência de espaços em branco vira um único espaço, inclusive dentro de <code>&lt;pre&gt;</code> e <code>&lt;textarea&gt;</code>, e um comentário <code>//</code> em um script inline acaba engolindo o código que vem depois. Prefira deixar scripts em arquivos separados ou minificá-los no modo JavaScript.</li>
  <li><strong>Espaços entre elementos inline:</strong> minificar apaga o espaço entre duas tags, então <code>&lt;strong&gt;Hi&lt;/strong&gt; &lt;em&gt;there&lt;/em&gt;</code> vira <code>&lt;strong&gt;Hi&lt;/strong&gt;&lt;em&gt;there&lt;/em&gt;</code> e as palavras ficam grudadas. Embelezar faz o contrário: <code>&lt;span&gt;a&lt;/span&gt;&lt;span&gt;b&lt;/span&gt;</code> vai parar em duas linhas, e o navegador mostra um espaço entre elas.</li>
  <li><strong>Comentários são removidos ao minificar</strong>, incluindo comentários condicionais como <code>&lt;!--[if IE]&gt;</code>.</li>
  <li><strong>Não é um validador:</strong> uma tag não fechada desloca a indentação de tudo o que vem depois. Se a indentação parecer estranha, confira o código com um validador.</li>
  <li><strong>Seguro com HTML de terceiros:</strong> o resultado aparece como texto puro em um campo somente leitura. O código nunca é renderizado, e os scripts dentro dele não são executados.</li>
</ul>
HTML
    ]
];

$usefulResources = [
    [
        'url' => 'https://pt.wikipedia.org/wiki/HTML',
        'title' => 'Wikipédia: HTML',
        'description' => 'Introdução à linguagem de marcação, suas tags e sua história'
    ],
    [
        'url' => 'https://developer.mozilla.org/pt-BR/docs/Web/CSS/Guides/Text/Whitespace',
        'title' => 'MDN: Whitespace no DOM',
        'description' => 'Por que espaços e quebras de linha entre elementos inline podem aparecer na página'
    ],
    [
        'url' => 'https://developer.mozilla.org/pt-BR/docs/Web/HTML/Reference/Elements/pre',
        'title' => 'MDN: o elemento <pre>',
        'description' => 'Como o texto pré-formatado preserva espaços e quebras de linha'
    ],
    [
        'url' => 'https://html.spec.whatwg.org/multipage/syntax.html',
        'title' => 'HTML Living Standard: sintaxe',
        'description' => 'As regras oficiais para tags, comentários e elementos vazios (em inglês)'
    ],
    [
        'url' => 'https://validator.w3.org/',
        'title' => 'W3C Markup Validation Service',
        'description' => 'Encontra tags não fechadas e outros erros no seu HTML (em inglês)'
    ]
];

require_once __DIR__ . '/../../partials/tool-base.php';
