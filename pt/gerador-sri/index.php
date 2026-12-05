<?php
declare(strict_types=1);
ob_start();

$toolId = 'sriGeneratorTool';
$lang   = 'pt';

$featuresSectionTitle = 'Recursos';
$features = [
    'Gera hashes SRI a partir de URL, upload de arquivo ou texto colado',
    'Suporta SHA-256, SHA-384 (recomendado) e SHA-512 simultaneamente',
    'Gera tags HTML <script> e <link> prontas para uso',
    'Copia o atributo integrity e a tag HTML completa com um clique',
    'Privacidade: todo o hashing é executado no navegador (client-side)',
    'Detecta automaticamente o tipo de recurso (JS ou CSS)',
];

$resourcesSectionTitle = 'Recursos Úteis';
$usefulResources = [
    [
        'url'         => 'https://developer.mozilla.org/en-US/docs/Web/Security/Defenses/Subresource_Integrity',
        'title'       => 'MDN: Subresource Integrity',
        'description' => 'Documentação oficial do MDN sobre SRI, suporte de navegadores e como funciona a verificação de integridade.',
    ],
    [
        'url'         => 'https://www.w3.org/TR/SRI/',
        'title'       => 'Especificação W3C SRI',
        'description' => 'A especificação oficial do W3C que define o padrão Subresource Integrity.',
    ],
    [
        'url'         => 'https://caniuse.com/subresource-integrity',
        'title'       => 'Can I Use — Subresource Integrity',
        'description' => 'Tabela de compatibilidade de navegadores para o atributo integrity.',
    ],
    [
        'url'         => 'https://developer.mozilla.org/en-US/docs/Web/API/SubtleCrypto/digest',
        'title'       => 'MDN: SubtleCrypto.digest()',
        'description' => 'Documentação da API Web Crypto usada por esta ferramenta para hashing seguro.',
    ],
];

$additionalSections = [
    [
        'title'   => 'O que é Subresource Integrity?',
        'icon'    => 'info-circle',
        'content' => <<<HTML
<p>
  <strong>Subresource Integrity (SRI)</strong> é um recurso de segurança que permite ao navegador
  verificar se um arquivo carregado de uma CDN ou de um servidor de terceiros não foi adulterado.
  Ao incluir um script ou uma folha de estilos externa, o navegador calcula o hash do arquivo e o compara com o
  valor informado no atributo <code>integrity</code>: se não coincidirem, o recurso é bloqueado.
</p>
<p>
  O SRI é especialmente importante para recursos servidos por uma CDN, cujo servidor você não controla.
  Mesmo que a CDN seja comprometida e passe a entregar um arquivo malicioso, o SRI impede que ele seja executado.
</p>
<pre class="bg-body-secondary p-3 rounded"><code>&lt;script src="https://cdn.example.com/lib.min.js"
        integrity="sha384-abc123..."
        crossorigin="anonymous"&gt;&lt;/script&gt;</code></pre>
HTML,
    ],
    [
        'title'   => 'Qual algoritmo devo usar?',
        'icon'    => 'shield-check',
        'content' => <<<HTML
<ul>
  <li><strong>SHA-384</strong>: recomendado. Segurança sólida, amplo suporte e a escolha padrão para recursos de CDN.</li>
  <li><strong>SHA-512</strong>: segurança máxima, para quando você precisa do mais alto nível de garantia de integridade.</li>
  <li><strong>SHA-256</strong>: suportado, mas para projetos novos prefira SHA-384 ou superior.</li>
</ul>
<p>
  Você pode informar vários hashes no mesmo atributo <code>integrity</code>, separados por espaços.
  O navegador usa o algoritmo mais forte que suportar.
</p>
HTML,
    ],
];

include __DIR__ . '/../../partials/tool-base.php';
