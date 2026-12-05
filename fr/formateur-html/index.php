<?php

declare(strict_types=1);

// Start output buffering for HTML minification
ob_start();

// Alias page: runs codeFormatterTool with a preset (see config/tools.php)
$toolId = 'htmlFormatter';
$lang = 'fr';
$featuresSectionTitle = 'Fonctionnalités';
$resourcesSectionTitle = 'Ressources utiles';

$features = [
    'Formate le HTML avec une balise par ligne et une indentation propre',
    'Indentation de 2 espaces, 4 espaces ou tabulation',
    'Les éléments vides et les balises SVG auto-fermantes ne décalent pas l’indentation',
    'Le mode Minifier retire à nouveau commentaires et sauts de ligne',
    'Copiez le résultat ou téléchargez-le en fichier .html',
    'Fonctionne dans votre navigateur, résultat en texte brut, aucun envoi'
];

$additionalSections = [
    [
        'title' => 'Quand faut-il formater du HTML ?',
        'icon' => 'info-circle',
        'content' => <<<HTML
<p>Le HTML produit par un outil de build, un éditeur de CMS, un générateur d’e-mails ou le code source d’une page arrive souvent sur une seule ligne interminable. Un <strong>formateur HTML</strong> place chaque balise sur sa propre ligne et indente chaque niveau d’imbrication. Vous voyez ainsi d’un coup d’œil quel élément se trouve dans lequel, vous repérez une balise fermante manquante et vous copiez un bloc proprement.</p>
<p>Le retour en arrière ne demande qu’un clic : <strong>Minifier</strong> supprime à nouveau commentaires et sauts de ligne, par exemple avant de coller un extrait dans un gabarit. Tout se passe dans votre navigateur ; le code n’est jamais envoyé.</p>
HTML
    ],
    [
        'title' => 'Comment l’outil traite votre balisage',
        'icon' => 'list-nested',
        'content' => <<<HTML
<ul>
  <li><strong>Sauts de ligne :</strong> une nouvelle ligne commence là où une balise se termine et où la suivante débute. Le texte écrit d’un seul tenant avec des balises en ligne reste sur une ligne : <code>&lt;p&gt;Hello &lt;strong&gt;world&lt;/strong&gt;!&lt;/p&gt;</code> ne bouge pas.</li>
  <li><strong>Les éléments qui ne contiennent que du texte</strong>, comme <code>&lt;li&gt;One&lt;/li&gt;</code> ou un élément personnalisé comme <code>&lt;my-badge&gt;New&lt;/my-badge&gt;</code>, restent sur une ligne et n’ouvrent pas de nouveau niveau.</li>
  <li><strong>Les éléments vides</strong> (<code>br</code>, <code>img</code>, <code>input</code>, <code>meta</code>, <code>link</code>, <code>hr</code> et les autres éléments void) ainsi que les balises fermées par <code>/&gt;</code>, comme <code>&lt;path/&gt;</code>, <code>&lt;circle/&gt;</code> en SVG, n’augmentent jamais l’indentation.</li>
  <li><strong>Les commentaires et le DOCTYPE</strong> gardent leur propre ligne.</li>
  <li><strong>Indentation :</strong> 4 espaces par défaut, ou bien 2 espaces ou une tabulation.</li>
  <li><strong>Rien d’autre ne change :</strong> les noms de balises gardent leur casse, les attributs leur ordre et leurs guillemets, et le contenu de <code>&lt;script&gt;</code> et <code>&lt;style&gt;</code> n’est pas reformaté. Pour cela, passez au format CSS ou JavaScript.</li>
</ul>
HTML
    ],
    [
        'title' => 'Exemple : formater puis minifier un formulaire',
        'icon' => 'code-slash',
        'content' => <<<HTML
<p>Saisie sur une seule ligne :</p>
<pre class="bg-body-secondary p-3 rounded"><code>&lt;form&gt;&lt;!-- recherche --&gt;&lt;label for="q"&gt;Rechercher&lt;/label&gt;&lt;input id="q" name="q"&gt;&lt;button&gt;OK&lt;/button&gt;&lt;/form&gt;</code></pre>
<p>Résultat avec une indentation de 2 espaces :</p>
<pre class="bg-body-secondary p-3 rounded"><code>&lt;form&gt;
  &lt;!-- recherche --&gt;
  &lt;label for="q"&gt;Rechercher&lt;/label&gt;
  &lt;input id="q" name="q"&gt;
  &lt;button&gt;OK&lt;/button&gt;
&lt;/form&gt;</code></pre>
<p>Minifié à nouveau, sans le commentaire ni les sauts de ligne :</p>
<pre class="bg-body-secondary p-3 rounded"><code>&lt;form&gt;&lt;label for="q"&gt;Rechercher&lt;/label&gt;&lt;input id="q" name="q"&gt;&lt;button&gt;OK&lt;/button&gt;&lt;/form&gt;</code></pre>
HTML
    ],
    [
        'title' => 'Pièges et conseils',
        'icon' => 'exclamation-triangle',
        'content' => <<<HTML
<ul>
  <li><strong>Aucune zone protégée :</strong> <code>&lt;pre&gt;</code>, <code>&lt;textarea&gt;</code>, <code>&lt;script&gt;</code> et <code>&lt;style&gt;</code> sont traités comme n’importe quel autre élément. En mode Embellir, un <code>&lt;code&gt;</code> placé dans <code>&lt;pre&gt;</code> passe sur sa propre ligne indentée, ce qui modifie l’affichage dans le navigateur. En mode Minifier, chaque suite d’espaces blancs devient un seul espace, y compris dans <code>&lt;pre&gt;</code> et <code>&lt;textarea&gt;</code>, et un commentaire <code>//</code> dans un script en ligne avale alors le code qui suit. Placez plutôt vos scripts dans des fichiers séparés ou minifiez-les en mode JavaScript.</li>
  <li><strong>Espaces entre éléments en ligne :</strong> la minification supprime l’espace entre deux balises, <code>&lt;strong&gt;Hi&lt;/strong&gt; &lt;em&gt;there&lt;/em&gt;</code> devient donc <code>&lt;strong&gt;Hi&lt;/strong&gt;&lt;em&gt;there&lt;/em&gt;</code> et les mots se collent. L’embellissement fait l’inverse : <code>&lt;span&gt;a&lt;/span&gt;&lt;span&gt;b&lt;/span&gt;</code> se retrouve sur deux lignes, et le navigateur affiche alors un espace.</li>
  <li><strong>Les commentaires disparaissent à la minification</strong>, y compris les commentaires conditionnels comme <code>&lt;!--[if IE]&gt;</code>.</li>
  <li><strong>Pas un validateur :</strong> une balise non fermée décale l’indentation de tout ce qui suit. Si l’indentation semble bancale, vérifiez le balisage avec un validateur.</li>
  <li><strong>Sans risque avec du HTML inconnu :</strong> le résultat s’affiche en texte brut dans un champ en lecture seule. Le balisage n’est jamais rendu et ses scripts ne s’exécutent jamais.</li>
</ul>
HTML
    ]
];

$usefulResources = [
    [
        'url' => 'https://fr.wikipedia.org/wiki/%C3%89l%C3%A9ment_HTML',
        'title' => 'Wikipédia : Élément HTML',
        'description' => 'Comment s’articulent éléments, balises, attributs et imbrication en HTML'
    ],
    [
        'url' => 'https://developer.mozilla.org/fr/docs/Glossary/Void_element',
        'title' => 'MDN : Élément vide',
        'description' => 'Quels éléments HTML n’ont jamais de contenu ni de balise fermante'
    ],
    [
        'url' => 'https://developer.mozilla.org/fr/docs/Web/CSS/Guides/Text/Whitespace',
        'title' => 'MDN : Gestion des espaces dans le DOM',
        'description' => 'Pourquoi les espaces entre éléments en ligne peuvent devenir visibles'
    ],
    [
        'url' => 'https://html.spec.whatwg.org/multipage/syntax.html',
        'title' => 'HTML Living Standard : syntaxe',
        'description' => 'Les règles officielles pour les balises, commentaires et éléments vides (en anglais)'
    ],
    [
        'url' => 'https://validator.w3.org/',
        'title' => 'W3C Markup Validation Service',
        'description' => 'Repère les balises non fermées et les autres erreurs de votre HTML (en anglais)'
    ]
];

require_once __DIR__ . '/../../partials/tool-base.php';
