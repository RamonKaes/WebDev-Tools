<?php

declare(strict_types=1);

// Start output buffering for HTML minification
ob_start();

// Alias page: runs codeFormatterTool with a preset (see config/tools.php)
$toolId = 'cssMinifier';
$lang = 'fr';
$featuresSectionTitle = 'Fonctionnalités';
$resourcesSectionTitle = 'Ressources utiles';

$features = [
    'Minifier du CSS : commentaires supprimés, espaces réduits',
    'Chaînes intactes, dernier point-virgule supprimé',
    'Reformater du CSS minifié en un clic',
    'Indentation du formatage : 2 espaces, 4 espaces ou tabulation',
    'Formatage automatique à la saisie, copie ou téléchargement en .css',
    'Tout se passe dans votre navigateur, rien n’est envoyé'
];

$additionalSections = [
    [
        'title' => 'Ce que la minification CSS fait gagner',
        'icon' => 'file-earmark-zip',
        'content' => <<<HTML
<p>Une feuille de style s’écrit pour des humains : indentation, retours à la ligne, lignes vides entre les règles et commentaires qui expliquent pourquoi un contournement existe. Le navigateur n’a besoin de rien de tout cela. <strong>Minifier</strong> supprime ces caractères : le fichier est plus léger et se télécharge plus vite, sans que l’affichage de la page change.</p>
<p>Le gain dépend de la façon dont le CSS est écrit. Un code bien commenté et largement indenté perd souvent un quart de sa taille ou davantage, comme dans l’exemple ci-dessous ; un code déjà compact gagne peu. La minification <strong>complète la compression gzip ou Brotli</strong> du serveur, elle ne la remplace pas : la compression réduit les motifs répétés, la minification retire des octets avant même la compression. Utilisez les deux.</p>
HTML
    ],
    [
        'title' => 'Comment fonctionne ce minificateur',
        'icon' => 'gear',
        'content' => <<<HTML
<p>Le minificateur lit votre feuille de style dans l’ordre et distingue les commentaires, les chaînes entre guillemets et le CSS qui les sépare. Il peut ainsi supprimer beaucoup sans changer le sens du CSS :</p>
<ul>
  <li>il supprime les commentaires <code>/* … */</code></li>
  <li>il réduit retours à la ligne, tabulations et espaces répétées ; les espaces autour de <code>{</code> <code>}</code> <code>;</code> <code>,</code> <code>&gt;</code> <code>~</code>, après <code>:</code> et <code>(</code> et avant <code>)</code> disparaissent</li>
  <li>il retire le dernier point-virgule de chaque bloc : <code>body { color: red; }</code> devient <code>body{color:red}</code></li>
  <li>il recopie les chaînes entre guillemets telles quelles, donc <code>content: "x , y ; { z }"</code> garde chaque caractère</li>
  <li>il conserve les espaces dont <code>calc()</code> a besoin autour de <code>+</code> et <code>-</code> : <code>calc(100% - 2rem)</code> reste valide</li>
</ul>
<p>Rien n’est renommé, fusionné ni raccourci : couleurs comme <code>#ffffff</code>, unités comme <code>0px</code> et règles en double restent tels que vous les avez écrits. L’outil convient donc aux gains rapides, aux extraits placés dans <code>&lt;style&gt;</code> et au CSS que vous collez dans un CMS. Pour une compression maximale en production, un minificateur intégré au build, comme <strong>Lightning CSS</strong>, <strong>cssnano</strong> ou <strong>esbuild</strong>, va plus loin.</p>
HTML
    ],
    [
        'title' => 'Exemple : minifier puis reformater',
        'icon' => 'code-slash',
        'content' => <<<HTML
<p>Cette feuille de style contient un commentaire, une liste de sélecteurs et de l’indentation (121 caractères) :</p>
<pre class="bg-body-secondary p-3 rounded"><code>/* Boutons */
.btn,
.btn-primary {
  padding: 8px 16px;
  color: #fff;
}

.nav &gt; a:hover {
  width: calc(100% - 2rem);
}</code></pre>
<p>Une fois minifiée, elle tient sur une seule ligne de 83 caractères :</p>
<pre class="bg-body-secondary p-3 rounded"><code>.btn,.btn-primary{padding:8px 16px;color:#fff}.nav&gt;a:hover{width:calc(100% - 2rem)}</code></pre>
<p>Pour relire du CSS minifié, passez en mode <strong>Embellir</strong>. Chaque règle et chaque déclaration retrouve sa propre ligne, avec l’indentation choisie (ici 2 espaces). Ni le commentaire, ni les espaces après les deux-points, ni le dernier point-virgule ne reviennent : le résultat est lisible, mais pas identique à votre original :</p>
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
        'title' => 'Conseils avant la mise en ligne',
        'icon' => 'lightbulb',
        'content' => <<<HTML
<ul>
  <li><strong>Gardez l’original.</strong> Modifiez le fichier lisible et minifiez une copie. Cet outil ne crée pas de source maps ; les outils de build peuvent écrire un fichier <code>.map</code> pour que les DevTools affichent vos lignes d’origine au lieu d’une seule longue ligne.</li>
  <li><strong>Les commentaires de licence disparaissent aussi.</strong> Les commentaires qui commencent par <code>/*!</code> sont supprimés comme les autres. Si une licence impose la mention, rajoutez-la à la main.</li>
  <li><strong>Espace avant les deux-points.</strong> Dans les déclarations, elle disparaît : <code>color : #fff</code> devient <code>color:#fff</code>. Dans les sélecteurs, elle reste, car <code>div :first-child</code> (tout premier enfant à l’intérieur d’un div) ne veut pas dire la même chose que <code>div:first-child</code>.</li>
</ul>
HTML
    ]
];

$usefulResources = [
    [
        'url' => 'https://fr.wikipedia.org/wiki/Minification',
        'title' => 'Wikipédia : Minification',
        'description' => 'Principe de la minification et exemples pour CSS et JavaScript'
    ],
    [
        'url' => 'https://developer.mozilla.org/fr/docs/Glossary/Minification',
        'title' => 'MDN : Minification',
        'description' => 'Définition courte de ce que la minification retire du code'
    ],
    [
        'url' => 'https://developer.mozilla.org/fr/docs/Web/HTTP/Guides/Compression',
        'title' => 'MDN : La compression en HTTP',
        'description' => 'Comment gzip et Brotli s’ajoutent à la minification'
    ],
    [
        'url' => 'https://developer.mozilla.org/fr/docs/Web/CSS/Guides/Syntax/Comments',
        'title' => 'MDN : Commentaires CSS',
        'description' => 'Comment s’écrivent les commentaires en CSS et où les placer'
    ],
    [
        'url' => 'https://lightningcss.dev/',
        'title' => 'Lightning CSS',
        'description' => 'Minificateur CSS rapide pour l’étape de build en production (en anglais)'
    ]
];

require_once __DIR__ . '/../../partials/tool-base.php';
