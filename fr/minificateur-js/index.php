<?php

declare(strict_types=1);

// Start output buffering for HTML minification
ob_start();

// Alias page: runs codeFormatterTool with a preset (see config/tools.php)
$toolId = 'jsMinifier';
$lang = 'fr';
$featuresSectionTitle = 'Fonctionnalités';
$resourcesSectionTitle = 'Ressources utiles';

$features = [
    'Minifier du JavaScript avec Terser 5.31',
    'Supprime espaces, retours à la ligne et tous les commentaires',
    'Retire le code inaccessible et les variables locales inutilisées',
    'Les noms de variables et de fonctions restent inchangés',
    'Copier le résultat ou le télécharger en fichier .js',
    'Traitement dans votre navigateur, rien n’est envoyé'
];

$additionalSections = [
    [
        'title' => 'Minifier du JavaScript, concrètement',
        'icon' => 'info-circle',
        'content' => <<<HTML
<p>L’indentation, les lignes vides et les commentaires servent aux développeurs, pas au navigateur. <strong>Minifier du JavaScript</strong>, c’est retirer tout ce superflu : le fichier est plus léger, se télécharge plus vite et s’analyse plus tôt. Un minifieur procède en général en quatre étapes :</p>
<ul>
  <li><strong>Espaces et commentaires</strong> : ils sont supprimés.</li>
  <li><strong>Compression</strong> : le code est réécrit sous une forme équivalente plus courte, par exemple en fusionnant des déclarations ou en ôtant des accolades inutiles.</li>
  <li><strong>Code mort</strong> : les branches jamais exécutées et les variables locales jamais utilisées disparaissent.</li>
  <li><strong>Renommage (mangling)</strong> : beaucoup de minifieurs raccourcissent aussi les noms locaux, <code>prixTotal</code> devenant <code>t</code>.</li>
</ul>
<p>Cet outil réalise les trois premières étapes. Le renommage est volontairement désactivé.</p>
HTML
    ],
    [
        'title' => 'Comment ce minifieur traite votre code',
        'icon' => 'gear',
        'content' => <<<HTML
<p>À la première minification, la page charge <strong>Terser 5.31.0</strong> depuis le CDN jsDelivr. La balise script porte une empreinte Subresource Integrity : si le fichier a été modifié, le navigateur le refuse. Ensuite, tout se passe dans votre navigateur et votre code ne quitte pas votre machine.</p>
<ul>
  <li>L’étape <code>compress</code> de Terser est active, suppression du code mort comprise.</li>
  <li>Les appels <code>console.*</code> et les instructions <code>debugger</code> sont <strong>conservés</strong>.</li>
  <li>Les noms ne sont <strong>pas raccourcis</strong> : le résultat reste lisible et les messages d’erreur affichent vos propres identifiants, au prix d’un fichier un peu plus gros.</li>
  <li><strong>Tous</strong> les commentaires sont supprimés, y compris les mentions de licence au format <code>/*! … */</code>.</li>
  <li>Aucune source map n’est générée.</li>
</ul>
<p>En cas d’erreur de syntaxe, aucun résultat n’est produit ; vous voyez le message de l’analyseur de Terser. Si Terser ne peut pas être chargé (hors ligne, CDN bloqué), l’outil affiche une erreur et ne bascule pas sur une autre méthode ; réessayez une fois la connexion rétablie.</p>
HTML
    ],
    [
        'title' => 'Exemple',
        'icon' => 'code-slash',
        'content' => <<<HTML
<pre class="bg-body-secondary p-3 rounded"><code>/*! my-lib v1.0 | MIT */
// Additionne tous les prix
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
<p>Une fois minifié, le code tient sur une seule ligne. Les deux commentaires disparaissent, mention de licence comprise. Comme <code>debug</code> vaut toujours <code>false</code>, Terser supprime la variable et tout le bloc <code>if</code>. Les accolades autour du corps de la boucle, réduit à une seule instruction, tombent aussi. Le dernier <code>console.log</code> reste en place, et <code>total</code>, <code>items</code>, <code>sum</code> et <code>item</code> gardent leur nom.</p>
HTML
    ],
    [
        'title' => 'Conseils avant la mise en production',
        'icon' => 'lightbulb',
        'content' => <<<HTML
<ul>
  <li><strong>Conservez l’original</strong> : le code minifié est quasiment impossible à maintenir. Modifiez toujours le fichier source, puis minifiez à nouveau.</li>
  <li><strong>Source maps pour le débogage</strong> : dans une chaîne de build, laissez votre bundler ou la CLI de Terser générer une source map afin que les outils du navigateur affichent les lignes d’origine. Cet outil convient aux fichiers ponctuels.</li>
  <li><strong>Commentaires de licence</strong> : si la licence impose la mention, replacez-la en tête du résultat.</li>
  <li><strong>Le code global est conservé</strong> : les fonctions et variables de premier niveau inutilisées restent, car un autre script de la page pourrait s’en servir.</li>
  <li><strong>Syntaxe</strong> : les modules ES (<code>import</code>/<code>export</code>) et la syntaxe moderne fonctionnent dans la mesure où Terser 5.31 les prend en charge. TypeScript et JSX doivent d’abord être compilés en JavaScript.</li>
</ul>
HTML
    ]
];

$usefulResources = [
    [
        'url' => 'https://fr.wikipedia.org/wiki/Minification',
        'title' => 'Wikipédia : Minification',
        'description' => 'Principe de la minification et différence avec la compression'
    ],
    [
        'url' => 'https://developer.mozilla.org/fr/docs/Glossary/Minification',
        'title' => 'MDN : Minification',
        'description' => 'Définition courte de la minification dans le glossaire MDN'
    ],
    [
        'url' => 'https://developer.mozilla.org/fr/docs/Glossary/Source_map',
        'title' => 'MDN : Source map',
        'description' => 'Comment une source map relie le code minifié aux fichiers d’origine'
    ],
    [
        'url' => 'https://fr.wikipedia.org/wiki/Suppression_du_code_mort',
        'title' => 'Wikipédia : Suppression du code mort',
        'description' => 'Pourquoi compilateurs et minifieurs éliminent le code jamais exécuté'
    ],
    [
        'url' => 'https://terser.org/docs/api-reference/',
        'title' => 'Terser : référence de l’API',
        'description' => 'Documentation officielle du minifieur utilisé par cet outil (en anglais)'
    ]
];

require_once __DIR__ . '/../../partials/tool-base.php';
