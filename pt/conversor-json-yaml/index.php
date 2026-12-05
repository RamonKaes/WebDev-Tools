<?php

declare(strict_types=1);

// Start output buffering for HTML minification
ob_start();

// Alias page: runs dataConverterTool with a preset (see config/tools.php)
$toolId = 'jsonYamlConverter';
$lang = 'pt';
$featuresSectionTitle = 'Recursos';
$resourcesSectionTitle = 'Recursos úteis';

$features = [
    'JSON para YAML e YAML para JSON na mesma ferramenta',
    'YAML em estilo de bloco com indentação de dois espaços',
    'Coloca aspas onde o YAML leria outra coisa, como em "yes", "8080" ou "nginx:1.27"',
    'Entende comentários, strings entre aspas, listas aninhadas e listas de objetos',
    'Saída JSON com 2 ou 4 espaços, tabulação ou compacta',
    'Roda inteiramente no seu navegador, nada é enviado'
];

$additionalSections = [
    [
        'title' => 'JSON ou YAML: quando você precisa converter',
        'icon' => 'info-circle',
        'content' => <<<HTML
<p><strong>YAML</strong> guarda os mesmos dados que <strong>JSON</strong> (objetos, listas, strings, números, booleanos e null), mas organiza tudo por indentação em vez de chaves e aceita comentários. Por isso as configurações costumam estar em YAML: <strong>manifestos do Kubernetes</strong>, o <strong>docker-compose.yml</strong>, workflows do <strong>GitHub Actions</strong> e muitas especificações <strong>OpenAPI</strong>.</p>
<p>APIs e scripts, por outro lado, falam JSON. Converta JSON para YAML quando uma resposta de API precisa virar um manifesto, e YAML para JSON quando sua configuração vai passar por código ou por um sistema que só aceita JSON. A página abre no modo JSON → YAML; YAML → JSON fica no mesmo menu.</p>
HTML
    ],
    [
        'title' => 'Como o conversor escreve YAML',
        'icon' => 'gear',
        'content' => <<<HTML
<ul>
  <li><strong>Indentação:</strong> sempre dois espaços por nível, com os itens de lista recuados sob a chave. A opção "Indentação" só vale para a saída JSON (YAML → JSON).</li>
  <li><strong>Aspas:</strong> uma string só ganha aspas quando um parser YAML a leria de outro jeito: valores com cara de número (<code>"8080"</code>, <code>"3.8"</code>), palavras como <code>"yes"</code>, <code>"no"</code>, <code>"on"</code>, <code>"off"</code>, <code>"true"</code> ou <code>"null"</code>, strings vazias e tudo o que contém <code>:</code>, <code>#</code> ou aspas. As chaves seguem a mesma regra.</li>
  <li><strong>Quebras de linha</strong> ficam escapadas como <code>\n</code> entre aspas duplas; o conversor não gera blocos <code>|</code> nem <code>&gt;</code>.</li>
  <li><strong>Objetos e listas vazios</strong> viram <code>{}</code> e <code>[]</code>.</li>
</ul>
HTML
    ],
    [
        'title' => 'Exemplo: um serviço do docker-compose',
        'icon' => 'code-slash',
        'content' => <<<HTML
<p>Este JSON</p>
<pre class="bg-body-secondary p-3 rounded"><code>{"services":{"web":{"image":"nginx:1.27","ports":["8080:80"],"environment":{"DEBUG":"false"},"restart":"always"}}}</code></pre>
<p>vira este YAML:</p>
<pre class="bg-body-secondary p-3 rounded"><code>services:
  web:
    image: "nginx:1.27"
    ports:
      - "8080:80"
    environment:
      DEBUG: "false"
    restart: always</code></pre>
<p>A tag da imagem e o mapeamento de portas ficam entre aspas por causa dos dois-pontos, e <code>"false"</code> continua sendo string em vez de virar booleano. Mude para YAML → JSON, cole o resultado e você recebe os mesmos dados em JSON de novo.</p>
HTML
    ],
    [
        'title' => 'YAML para JSON: o que o parser entende',
        'icon' => 'exclamation-triangle',
        'content' => <<<HTML
<p>O leitor de YAML cobre o que arquivos de configuração comuns usam: mapeamentos aninhados, listas (também na mesma indentação da chave), listas de objetos como <code>- name: web</code>, comentários, strings com aspas simples e duplas, valores sem aspas com dois-pontos como <code>nginx:1.27</code>, <code>true</code>/<code>false</code>, <code>null</code>/<code>~</code>, inteiros, decimais e listas inline simples como <code>[main, dev]</code>. É um subconjunto, não um parser YAML completo:</p>
<ul>
  <li><strong>Âncoras, aliases e chaves de mesclagem</strong> (<code>&amp;base</code>, <code>*base</code>, <code>&lt;&lt;:</code>) não são resolvidos: ficam como texto ou geram erro.</li>
  <li><strong>Escalares de bloco</strong> (<code>|</code> e <code>&gt;</code>), comuns em passos <code>run:</code>, param com um erro de indentação.</li>
  <li><strong>Objetos inline</strong> como <code>{a: 1}</code> ficam como string, e uma vírgula dentro de um item de lista entre aspas divide o item.</li>
  <li><strong>Vários documentos:</strong> os separadores <code>---</code> são ignorados, então os documentos são mesclados em um único objeto.</li>
  <li><strong>Tipos:</strong> só <code>true</code> e <code>false</code> em minúsculas viram booleanos; <code>yes</code>, <code>on</code>, <code>True</code>, <code>1e5</code>, <code>0x1F</code> e datas continuam strings.</li>
</ul>
<p>Para arquivos que dependem desses recursos, use uma biblioteca YAML completa.</p>
HTML
    ]
];

$usefulResources = [
    [
        'url' => 'https://pt.wikipedia.org/wiki/YAML',
        'title' => 'Wikipédia: YAML',
        'description' => 'Introdução à sintaxe do YAML, sua história e a relação com JSON'
    ],
    [
        'url' => 'https://yaml.org/spec/1.2.2/',
        'title' => 'YAML 1.2.2 Specification',
        'description' => 'A especificação oficial do YAML, com âncoras, escalares de bloco e regras de tipos (em inglês)'
    ],
    [
        'url' => 'https://developer.mozilla.org/pt-BR/docs/Web/JavaScript/Reference/Global_Objects/JSON',
        'title' => 'MDN: JSON',
        'description' => 'Como o JavaScript lê e escreve JSON com JSON.parse() e JSON.stringify()'
    ],
    [
        'url' => 'https://kubernetes.io/pt-br/docs/concepts/overview/working-with-objects/kubernetes-objects/',
        'title' => 'Kubernetes: Objetos do Kubernetes',
        'description' => 'Como os manifestos do Kubernetes são estruturados, normalmente em YAML'
    ],
    [
        'url' => 'https://docs.github.com/pt/actions/writing-workflows/workflow-syntax-for-github-actions',
        'title' => 'GitHub Docs: Sintaxe de fluxo de trabalho para o GitHub Actions',
        'description' => 'Referência das chaves YAML usadas nos arquivos de workflow do GitHub Actions'
    ]
];

require_once __DIR__ . '/../../partials/tool-base.php';
