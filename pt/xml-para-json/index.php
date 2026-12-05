<?php

declare(strict_types=1);

// Start output buffering for HTML minification
ob_start();

// Alias page: runs dataConverterTool with a preset (see config/tools.php)
$toolId = 'xmlToJsonConverter';
$lang = 'pt';
$featuresSectionTitle = 'Recursos';
$resourcesSectionTitle = 'Recursos úteis';

$features = [
    'Converte XML para JSON com um clique ou enquanto você digita',
    'Atributos preservados em um objeto @attributes',
    'Elementos repetidos viram arrays JSON',
    'Suporta CDATA, entidades e prefixos de namespace',
    'Indentação de 2 ou 4 espaços, tabs ou saída compacta',
    'Roda inteiramente no seu navegador, nada é enviado'
];

$additionalSections = [
    [
        'title' => 'Para que converter XML para JSON?',
        'icon' => 'info-circle',
        'content' => <<<HTML
<p>O XML continua presente onde as integrações são antigas ou formais: web services <strong>SOAP</strong>, feeds <strong>RSS e Atom</strong>, <strong>sitemaps</strong> XML, arquivos de configuração do Maven ou do Android e, no Brasil, a <strong>nota fiscal eletrônica</strong> (NF-e). Já o código moderno espera JSON: o JavaScript trabalha com ele nativamente, APIs REST o utilizam e bancos de dados de documentos o armazenam.</p>
<p>Converter uma resposta XML para JSON permite enxergar a estrutura rapidamente, montar dados de teste ou conferir quais campos uma API legada realmente retorna antes de escrever um parser. Cole o XML, converta e copie o resultado ou baixe como <code>converted.json</code>.</p>
HTML
    ],
    [
        'title' => 'Como elementos, atributos e texto são mapeados',
        'icon' => 'diagram-3',
        'content' => <<<HTML
<p>O XML tem conceitos que não existem em JSON, então todo conversor precisa de convenções. Este segue as seguintes:</p>
<ul>
  <li><strong>Elemento raiz:</strong> o nome é descartado e o conteúdo vira o objeto JSON principal.</li>
  <li><strong>Atributos</strong> vão para um objeto <code>@attributes</code>, com o nome exato.</li>
  <li><strong>Texto:</strong> um elemento que só tem texto vira string. Se também tiver atributos, o texto fica em <code>#text</code>.</li>
  <li><strong>Elementos repetidos</strong> com o mesmo nome viram um array; um elemento único continua sendo objeto.</li>
  <li><strong>Espaços em branco</strong> da indentação são ignorados, e o texto é aparado nas duas pontas.</li>
  <li><strong>CDATA</strong> é tratado como texto comum, entidades como <code>&amp;amp;</code> são decodificadas, e comentários e instruções de processamento são descartados.</li>
  <li><strong>Namespaces:</strong> o prefixo faz parte da chave (<code>soap:Body</code>) e as declarações <code>xmlns</code> aparecem em <code>@attributes</code>.</li>
</ul>
<p>O JSON pode ser indentado com 2 ou 4 espaços ou com tabs, ou ficar compacto em uma linha. Os campos de elemento raiz e de item só valem para a direção inversa, JSON → XML.</p>
HTML
    ],
    [
        'title' => 'Exemplo: um pequeno catálogo de livros',
        'icon' => 'code-slash',
        'content' => <<<HTML
<p>Dois elementos <code>book</code> com atributos e uma seção CDATA:</p>
<pre class="bg-body-secondary p-3 rounded"><code>&lt;?xml version="1.0" encoding="UTF-8"?&gt;
&lt;catalog&gt;
  &lt;book id="b1"&gt;
    &lt;title&gt;XML Basics&lt;/title&gt;
    &lt;price currency="EUR"&gt;19.90&lt;/price&gt;
  &lt;/book&gt;
  &lt;book id="b2"&gt;
    &lt;title&gt;&lt;![CDATA[Tips &amp; Tricks]]&gt;&lt;/title&gt;
    &lt;price&gt;9.50&lt;/price&gt;
  &lt;/book&gt;
&lt;/catalog&gt;</code></pre>
<p>Resultado com indentação de 2 espaços:</p>
<pre class="bg-body-secondary p-3 rounded"><code>{
  "book": [
    {
      "@attributes": {
        "id": "b1"
      },
      "title": "XML Basics",
      "price": {
        "@attributes": {
          "currency": "EUR"
        },
        "#text": "19.90"
      }
    },
    {
      "@attributes": {
        "id": "b2"
      },
      "title": "Tips &amp; Tricks",
      "price": "9.50"
    }
  ]
}</code></pre>
<p>O <code>book</code> repetido virou um array, o <code>id</code> foi para <code>@attributes</code> e o preço com atributo de moeda guarda o valor em <code>#text</code>. O conteúdo CDATA agora é texto comum.</p>
HTML
    ],
    [
        'title' => 'Armadilhas comuns',
        'icon' => 'exclamation-triangle',
        'content' => <<<HTML
<ul>
  <li><strong>Um ou vários:</strong> um feed com um único <code>item</code> gera um objeto; com dois, um array. O código que lê o JSON deve tratar os dois casos.</li>
  <li><strong>Tudo é string:</strong> <code>&lt;age&gt;30&lt;/age&gt;</code> vira <code>"30"</code>, não o número 30, e <code>true</code> também continua string. Sem um schema, o XML não tem tipos de dados.</li>
  <li><strong>Elementos vazios</strong> como <code>&lt;note/&gt;</code> viram um objeto vazio <code>{}</code>.</li>
  <li><strong>Conteúdo misto:</strong> em <code>&lt;p&gt;Olá &lt;b&gt;mundo&lt;/b&gt;&lt;/p&gt;</code> o texto é reunido em um único <code>#text</code> ao lado de <code>b</code> e a posição se perde. Para documentos parecidos com HTML, JSON não é o destino certo.</li>
  <li><strong>XML inválido:</strong> o parser é rigoroso. Tags não fechadas, um <code>&amp;</code> solto, entidades HTML como <code>&amp;nbsp;</code> ou dois elementos raiz geram o aviso “Formato XML inválido”, sem número de linha. Se não encontrar o erro, passe o XML antes por um validador.</li>
</ul>
HTML
    ]
];

$usefulResources = [
    [
        'url' => 'https://pt.wikipedia.org/wiki/XML',
        'title' => 'Wikipédia: XML',
        'description' => 'Introdução ao XML, sua sintaxe e onde ele é usado'
    ],
    [
        'url' => 'https://pt.wikipedia.org/wiki/JSON',
        'title' => 'Wikipédia: JSON',
        'description' => 'O formato JSON e seus tipos de dados'
    ],
    [
        'url' => 'https://developer.mozilla.org/en-US/docs/Web/API/DOMParser',
        'title' => 'MDN: DOMParser',
        'description' => 'A API do navegador que transforma texto XML em um documento (em inglês)'
    ],
    [
        'url' => 'https://www.w3.org/TR/xml/',
        'title' => 'W3C: Extensible Markup Language (XML) 1.0',
        'description' => 'A especificação oficial do XML, com seções CDATA e entidades (em inglês)'
    ],
    [
        'url' => 'https://datatracker.ietf.org/doc/html/rfc8259',
        'title' => 'RFC 8259: The JSON Data Interchange Format',
        'description' => 'A norma que define a sintaxe do JSON (em inglês)'
    ]
];

require_once __DIR__ . '/../../partials/tool-base.php';
