<?php

declare(strict_types=1);

// Start output buffering for HTML minification
ob_start();

// Alias page: runs codeFormatterTool with a preset (see config/tools.php)
$toolId = 'cssMinifier';
$lang = 'pt';
$featuresSectionTitle = 'Recursos';
$resourcesSectionTitle = 'Recursos úteis';

$features = [
    'Minificar CSS: remove comentários e espaços sobrando',
    'Strings ficam intactas, último ponto e vírgula removido',
    'Formate de novo o CSS minificado com um clique',
    'Indentação ao formatar: 2 espaços, 4 espaços ou tab',
    'Formatação automática ao digitar, copiar ou baixar como .css',
    'Roda inteiramente no seu navegador, nada é enviado'
];

$additionalSections = [
    [
        'title' => 'O que você ganha ao minificar CSS',
        'icon' => 'file-earmark-zip',
        'content' => <<<HTML
<p>Folhas de estilo são escritas para pessoas: indentação, quebras de linha, linhas em branco entre as regras e comentários que explicam por que uma gambiarra existe. O navegador não precisa de nada disso. Ao <strong>minificar</strong>, esses caracteres saem: o arquivo fica menor e baixa mais rápido, e a página continua idêntica.</p>
<p>Quanto você economiza depende de como o CSS foi escrito. Um código bem comentado e com indentação generosa costuma encolher um quarto ou mais, como no exemplo abaixo; um código já compacto ganha pouco. A minificação <strong>soma-se à compressão gzip ou Brotli</strong> do servidor, não a substitui: a compressão reduz padrões repetidos, e a minificação tira bytes antes mesmo de comprimir. Use as duas.</p>
HTML
    ],
    [
        'title' => 'Como este minificador funciona',
        'icon' => 'gear',
        'content' => <<<HTML
<p>O minificador lê sua folha de estilo em ordem e separa comentários, strings entre aspas e o CSS entre eles. Assim ele consegue remover bastante coisa sem mudar o significado do CSS:</p>
<ul>
  <li>remove os comentários <code>/* … */</code></li>
  <li>junta quebras de linha, tabs e espaços repetidos; somem os espaços em volta de <code>{</code> <code>}</code> <code>;</code> <code>,</code> <code>&gt;</code> <code>~</code>, depois de <code>:</code> e <code>(</code> e antes de <code>)</code></li>
  <li>tira o último ponto e vírgula de cada bloco: <code>body { color: red; }</code> vira <code>body{color:red}</code></li>
  <li>copia as strings entre aspas sem alteração, então <code>content: "x , y ; { z }"</code> mantém cada caractere</li>
  <li>mantém os espaços de que o <code>calc()</code> precisa em volta de <code>+</code> e <code>-</code>, e <code>calc(100% - 2rem)</code> continua válido</li>
</ul>
<p>Nada é renomeado, mesclado ou encurtado: cores como <code>#ffffff</code>, unidades como <code>0px</code> e regras duplicadas ficam como você escreveu. Por isso a ferramenta é ideal para economias rápidas, trechos dentro de <code>&lt;style&gt;</code> e CSS que você cola em um CMS. Para compressão máxima em builds de produção, um minificador na etapa de build, como <strong>Lightning CSS</strong>, <strong>cssnano</strong> ou <strong>esbuild</strong>, vai além.</p>
HTML
    ],
    [
        'title' => 'Exemplo: minificar e formatar de novo',
        'icon' => 'code-slash',
        'content' => <<<HTML
<p>Esta folha de estilo tem um comentário, uma lista de seletores e indentação (121 caracteres):</p>
<pre class="bg-body-secondary p-3 rounded"><code>/* Botões */
.btn,
.btn-primary {
  padding: 8px 16px;
  color: #fff;
}

.nav &gt; a:hover {
  width: calc(100% - 2rem);
}</code></pre>
<p>Minificada, ela vira uma única linha com 83 caracteres:</p>
<pre class="bg-body-secondary p-3 rounded"><code>.btn,.btn-primary{padding:8px 16px;color:#fff}.nav&gt;a:hover{width:calc(100% - 2rem)}</code></pre>
<p>Para ler CSS minificado, mude o modo para <strong>Embelezar Código</strong>. Cada regra e cada declaração ganha sua própria linha, com a indentação que você escolher (aqui, 2 espaços). Não voltam nem o comentário, nem os espaços depois dos dois-pontos, nem o último ponto e vírgula: o resultado é legível, mas não idêntico ao original:</p>
<pre class="bg-body-secondary p-3 rounded"><code>.btn, .btn-primary {
  padding:8px 16px;
  color:#fff
}
.nav&gt;a:hover {
  width:calc(100% - 2rem)
}</code></pre>
HTML
    ],
    [
        'title' => 'Dicas antes de publicar',
        'icon' => 'lightbulb',
        'content' => <<<HTML
<ul>
  <li><strong>Guarde o original.</strong> Edite o arquivo legível e minifique uma cópia. Esta ferramenta não gera source maps; ferramentas de build podem gravar um arquivo <code>.map</code> para que o DevTools mostre suas linhas originais em vez de uma linha só.</li>
  <li><strong>Comentários de licença também somem.</strong> Comentários que começam com <code>/*!</code> são removidos como os outros. Se uma licença exige o aviso, adicione-o de volta manualmente.</li>
  <li><strong>Espaço antes dos dois-pontos.</strong> Se você escreve <code>color : #fff</code>, o espaço antes dos dois-pontos fica (<code>a{color :#fff}</code>), porque removê-lo quebraria seletores como <code>div :first-child</code>. Escreva as declarações sem esse espaço e economize o byte.</li>
</ul>
HTML
    ]
];

$usefulResources = [
    [
        'url' => 'https://developer.mozilla.org/pt-BR/docs/Web/HTTP/Guides/Compression',
        'title' => 'MDN: Compressão em HTTP',
        'description' => 'Como gzip e Brotli funcionam junto com a minificação'
    ],
    [
        'url' => 'https://developer.mozilla.org/pt-BR/docs/Web/HTTP/Reference/Headers/Content-Encoding',
        'title' => 'MDN: Content-Encoding',
        'description' => 'O cabeçalho HTTP que indica se um arquivo chega comprimido'
    ],
    [
        'url' => 'https://pt.wikipedia.org/wiki/Cascading_Style_Sheets',
        'title' => 'Wikipédia: Cascading Style Sheets',
        'description' => 'Visão geral do CSS, da sua sintaxe e da sua história'
    ],
    [
        'url' => 'https://developer.mozilla.org/en-US/docs/Glossary/Minification',
        'title' => 'MDN: Minification',
        'description' => 'Definição curta do que a minificação remove do código (em inglês)'
    ],
    [
        'url' => 'https://lightningcss.dev/',
        'title' => 'Lightning CSS',
        'description' => 'Minificador de CSS rápido para a etapa de build em produção (em inglês)'
    ]
];

require_once __DIR__ . '/../../partials/tool-base.php';
