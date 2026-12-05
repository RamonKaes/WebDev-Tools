<?php
declare(strict_types=1);
ob_start();

$toolId = 'sriGeneratorTool';
$lang   = 'fr';

$featuresSectionTitle = 'Fonctionnalités';
$features = [
    'Générez des hashes SRI depuis une URL, un fichier ou un texte collé',
    'Prend en charge SHA-256, SHA-384 (recommandé) et SHA-512 simultanément',
    'Génère des balises HTML <script> et <link> prêtes à l\'emploi',
    'Copiez l\'attribut integrity et la balise HTML complète en un clic',
    'Confidentialité : tout le hachage s\'exécute côté client dans le navigateur',
    'Détecte automatiquement le type de ressource (JS ou CSS)',
];

$resourcesSectionTitle = 'Ressources utiles';
$usefulResources = [
    [
        'url'         => 'https://developer.mozilla.org/fr/docs/Web/Security/Subresource_Integrity',
        'title'       => 'MDN : Subresource Integrity',
        'description' => 'Documentation MDN officielle sur le SRI, la compatibilité des navigateurs et le fonctionnement de la vérification d\'intégrité.',
    ],
    [
        'url'         => 'https://www.w3.org/TR/SRI/',
        'title'       => 'Spécification W3C SRI',
        'description' => 'La spécification officielle du W3C définissant le standard Subresource Integrity.',
    ],
    [
        'url'         => 'https://caniuse.com/subresource-integrity',
        'title'       => 'Can I Use — Subresource Integrity',
        'description' => 'Tableau de compatibilité des navigateurs pour l\'attribut integrity.',
    ],
    [
        'url'         => 'https://developer.mozilla.org/fr/docs/Web/API/SubtleCrypto/digest',
        'title'       => 'MDN : SubtleCrypto.digest()',
        'description' => 'Documentation de l\'API Web Crypto utilisée par cet outil pour le hachage sécurisé.',
    ],
];

$additionalSections = [
    [
        'title'   => 'Qu’est-ce que Subresource Integrity ?',
        'icon'    => 'info-circle',
        'content' => <<<HTML
<p>
  <strong>Subresource Integrity (SRI)</strong> est un mécanisme de sécurité qui permet au navigateur de
  vérifier qu’une ressource chargée depuis un CDN ou un serveur tiers n’a pas été modifiée.
  Lorsque vous intégrez un script ou une feuille de style externe, le navigateur calcule son empreinte et la
  compare à la valeur indiquée dans l’attribut <code>integrity</code> : si elles diffèrent, la ressource est bloquée.
</p>
<p>
  SRI est particulièrement utile pour les ressources servies par un CDN, dont vous ne maîtrisez pas le serveur.
  Même si le CDN était compromis et diffusait un fichier malveillant, SRI empêcherait son exécution.
</p>
<pre class="bg-body-secondary p-3 rounded"><code>&lt;script src="https://cdn.example.com/lib.min.js"
        integrity="sha384-abc123..."
        crossorigin="anonymous"&gt;&lt;/script&gt;</code></pre>
HTML,
    ],
    [
        'title'   => 'Quel algorithme choisir ?',
        'icon'    => 'shield-check',
        'content' => <<<HTML
<ul>
  <li><strong>SHA-384</strong> : recommandé. Sécurité solide, large prise en charge, le choix standard pour les ressources de CDN.</li>
  <li><strong>SHA-512</strong> : sécurité maximale, lorsque vous avez besoin du plus haut niveau de garantie d’intégrité.</li>
  <li><strong>SHA-256</strong> : pris en charge, mais SHA-384 ou plus est préférable pour les nouveaux projets.</li>
</ul>
<p>
  Vous pouvez indiquer plusieurs empreintes dans un même attribut <code>integrity</code>, séparées par des espaces.
  Le navigateur retient l’algorithme le plus fort qu’il prend en charge.
</p>
HTML,
    ],
];

include __DIR__ . '/../../partials/tool-base.php';
