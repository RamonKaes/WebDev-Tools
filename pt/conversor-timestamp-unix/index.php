<?php

declare(strict_types=1);

// Start output buffering for HTML minification
ob_start();

// Alias page: runs the Data Converter in timestamp mode (see config/tools.php)
$toolId = 'unixTimestampConverter';
$lang = 'pt';
$featuresSectionTitle = 'Recursos';
$resourcesSectionTitle = 'Recursos úteis';

$features = [
    'Converta timestamps Unix em datas legíveis (UTC)',
    'Converta datas de volta em timestamps Unix',
    'Segundos e milissegundos',
    'Timestamp Unix atual, atualizado a cada segundo',
    'Conversão automática enquanto você digita',
    'Roda inteiramente no seu navegador, nada é enviado'
];

$additionalSections = [
    [
        'title' => 'O que é um timestamp Unix?',
        'icon' => 'info-circle',
        'content' => <<<HTML
<p>
  Um <strong>timestamp Unix</strong> (também chamado de <em>tempo Unix</em>, <em>tempo epoch</em> ou <em>tempo POSIX</em>)
  conta os segundos passados desde <strong>1º de janeiro de 1970, 00:00:00 UTC</strong>, a chamada era Unix.
  O timestamp <code>1700000000</code>, por exemplo, corresponde a <code>2023-11-14 22:13:20 UTC</code>.
</p>
<p>
  Como é um único número sem fuso horário, um timestamp representa o mesmo instante em qualquer lugar do mundo.
  Por isso é a forma usual de guardar e trocar datas em bancos de dados, arquivos de log, APIs e tokens JWT
  (<code>iat</code>, <code>exp</code>). Só na exibição ele é convertido para o horário local.
</p>
HTML
    ],
    [
        'title' => 'Segundos ou milissegundos?',
        'icon' => 'stopwatch',
        'content' => <<<HTML
<p>Nem todo sistema conta em segundos. A quantidade de dígitos costuma indicar a unidade:</p>
<ul>
  <li><strong>10 dígitos</strong>, por exemplo <code>1700000000</code>: segundos. Usado por Unix, PHP <code>time()</code>, Python <code>time.time()</code>, MySQL e JWT.</li>
  <li><strong>13 dígitos</strong>, por exemplo <code>1700000000000</code>: milissegundos. Usado por JavaScript <code>Date.now()</code>, Java <code>System.currentTimeMillis()</code> e muitas APIs JSON.</li>
</ul>
<p>
  Escolha a unidade certa acima do campo de entrada. Com a errada, o resultado fica deslocado por um fator de 1000:
  <code>1700000000</code> lido como milissegundos vira 20 de janeiro de 1970.
</p>
HTML
    ],
    [
        'title' => 'Obter o timestamp atual no código',
        'icon' => 'code-slash',
        'content' => <<<HTML
<p>O timestamp Unix atual em segundos, nas linguagens mais usadas:</p>
<pre class="bg-body-secondary p-3 rounded"><code>// JavaScript (Node.js, browser)
Math.floor(Date.now() / 1000)

# Python
import time
int(time.time())

// PHP
time();

# Bash / Linux / macOS
date +%s

-- MySQL
SELECT UNIX_TIMESTAMP();

-- PostgreSQL
SELECT EXTRACT(EPOCH FROM now())::bigint;</code></pre>
HTML
    ],
    [
        'title' => 'Erros comuns',
        'icon' => 'exclamation-triangle',
        'content' => <<<HTML
<ul>
  <li><strong>Fusos horários:</strong> um timestamp está sempre em UTC. Esta ferramenta mostra os resultados em UTC e lê datas sem fuso horário como UTC. Para o horário local, acrescente o deslocamento, por exemplo <code>2023-11-14T19:13:20-03:00</code> para o horário de Brasília.</li>
  <li><strong>Segundos ou milissegundos:</strong> uma data em 1970 ou dezenas de milhares de anos no futuro quase sempre indica a unidade errada.</li>
  <li><strong>O problema do ano 2038:</strong> sistemas que guardam timestamps como inteiros de 32 bits com sinal estouram depois de <code>2147483647</code>, ou seja, em 19 de janeiro de 2038 às 03:14:07 UTC. Em código novo, use inteiros de 64 bits.</li>
  <li><strong>Segundos bissextos:</strong> o tempo Unix os ignora; todo dia tem exatamente 86.400 segundos. No uso diário isso não faz diferença.</li>
</ul>
HTML
    ]
];

$usefulResources = [
    [
        'url' => 'https://pt.wikipedia.org/wiki/Era_Unix',
        'title' => 'Wikipédia: Era Unix',
        'description' => 'Introdução ao tempo Unix, sua história e o tratamento dos segundos bissextos'
    ],
    [
        'url' => 'https://pubs.opengroup.org/onlinepubs/9799919799/basedefs/V1_chap04.html',
        'title' => 'POSIX: Seconds Since the Epoch',
        'description' => 'A definição oficial do tempo Unix no padrão POSIX (seção 4, em inglês)'
    ],
    [
        'url' => 'https://developer.mozilla.org/pt-BR/docs/Web/JavaScript/Reference/Global_Objects/Date/now',
        'title' => 'MDN: Date.now()',
        'description' => 'Como o JavaScript retorna o horário atual em milissegundos'
    ],
    [
        'url' => 'https://pt.wikipedia.org/wiki/Problema_do_ano_2038',
        'title' => 'Wikipédia: Problema do ano 2038',
        'description' => 'Por que timestamps de 32 bits estouram em janeiro de 2038'
    ],
    [
        'url' => 'https://datatracker.ietf.org/doc/html/rfc3339',
        'title' => 'RFC 3339: Date and Time on the Internet',
        'description' => 'O formato de data baseado na ISO 8601 usado pela maioria das APIs (em inglês)'
    ]
];

require_once __DIR__ . '/../../partials/tool-base.php';
