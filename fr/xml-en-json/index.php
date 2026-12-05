<?php

declare(strict_types=1);

// Start output buffering for HTML minification
ob_start();

// Alias page: runs dataConverterTool with a preset (see config/tools.php)
$toolId = 'xmlToJsonConverter';
$lang = 'fr';
$featuresSectionTitle = 'Fonctionnalités';
$resourcesSectionTitle = 'Ressources utiles';

$features = [
    'Convertit le XML en JSON en un clic ou pendant la saisie',
    'Attributs conservés dans un objet @attributes',
    'Les éléments répétés deviennent des tableaux JSON',
    'Gère CDATA, entités et préfixes d’espace de noms',
    'Indentation de 2 ou 4 espaces, tabulations ou sortie compacte',
    'Fonctionne entièrement dans votre navigateur, rien n’est envoyé'
];

$additionalSections = [
    [
        'title' => 'Pourquoi convertir du XML en JSON ?',
        'icon' => 'info-circle',
        'content' => <<<HTML
<p>Le XML reste incontournable là où les échanges sont anciens ou très normés : services web <strong>SOAP</strong>, flux <strong>RSS et Atom</strong>, <strong>sitemaps</strong> XML, fichiers de configuration Maven ou Android, exports de logiciels de gestion, de comptabilité ou de banque. Le code moderne attend pourtant du JSON : JavaScript le lit nativement, les API REST l’utilisent et les bases orientées documents le stockent.</p>
<p>Convertir une réponse XML en JSON vous permet d’en saisir la structure d’un coup d’œil, de préparer des données de test ou de vérifier quels champs une API historique renvoie réellement avant d’écrire un parseur. Collez le XML, lancez la conversion, puis copiez le résultat ou téléchargez-le sous le nom <code>converted.json</code>.</p>
HTML
    ],
    [
        'title' => 'Comment éléments, attributs et texte sont traduits',
        'icon' => 'diagram-3',
        'content' => <<<HTML
<p>Le XML connaît des notions absentes du JSON ; tout convertisseur a donc besoin de conventions. Voici celles de cet outil :</p>
<ul>
  <li><strong>Élément racine :</strong> son nom disparaît, son contenu devient l’objet JSON principal.</li>
  <li><strong>Attributs :</strong> ils sont placés dans un objet <code>@attributes</code>, sous leur nom exact.</li>
  <li><strong>Texte :</strong> un élément qui ne contient que du texte devient une chaîne. S’il porte aussi des attributs, le texte passe dans <code>#text</code>.</li>
  <li><strong>Éléments répétés :</strong> s’ils portent le même nom, ils forment un tableau ; un élément unique reste un objet.</li>
  <li><strong>Espaces d’indentation :</strong> ils sont ignorés, et le texte est rogné aux deux extrémités.</li>
  <li><strong>CDATA</strong> est traité comme du texte ordinaire, les entités comme <code>&amp;amp;</code> sont décodées, commentaires et instructions de traitement sont supprimés.</li>
  <li><strong>Espaces de noms :</strong> le préfixe fait partie de la clé (<code>soap:Body</code>) et les déclarations <code>xmlns</code> apparaissent dans <code>@attributes</code>.</li>
</ul>
<p>Le JSON peut être indenté avec 2 ou 4 espaces ou des tabulations, ou rester compact sur une seule ligne. Les champs d’élément racine et d’élément enfant ne servent que dans le sens inverse, JSON → XML.</p>
HTML
    ],
    [
        'title' => 'Exemple : un petit catalogue de livres',
        'icon' => 'code-slash',
        'content' => <<<HTML
<p>Deux éléments <code>book</code> avec attributs et une section CDATA :</p>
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
<p>Résultat avec une indentation de 2 espaces :</p>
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
<p>Le <code>book</code> répété est devenu un tableau, <code>id</code> se trouve dans <code>@attributes</code> et le prix doté d’un attribut de devise garde sa valeur dans <code>#text</code>. Le contenu CDATA est désormais du texte simple.</p>
HTML
    ],
    [
        'title' => 'Pièges fréquents',
        'icon' => 'exclamation-triangle',
        'content' => <<<HTML
<ul>
  <li><strong>Un ou plusieurs :</strong> un flux avec un seul <code>item</code> donne un objet, avec deux un tableau. Le code qui lit le JSON doit prévoir les deux cas.</li>
  <li><strong>Tout est chaîne :</strong> <code>&lt;age&gt;30&lt;/age&gt;</code> devient <code>"30"</code>, pas le nombre 30, et <code>true</code> reste lui aussi une chaîne. Sans schéma, le XML n’a pas de types de données.</li>
  <li><strong>Éléments vides :</strong> un élément comme <code>&lt;note/&gt;</code> devient un objet vide <code>{}</code>.</li>
  <li><strong>Contenu mixte :</strong> dans <code>&lt;p&gt;Bonjour &lt;b&gt;monde&lt;/b&gt;&lt;/p&gt;</code>, le texte est regroupé dans un seul <code>#text</code> à côté de <code>b</code> et sa position est perdue. Pour des documents proches du HTML, le JSON n’est pas la bonne cible.</li>
  <li><strong>XML invalide :</strong> l’analyseur est strict. Balises non fermées, <code>&amp;</code> isolé, entités HTML comme <code>&amp;nbsp;</code> ou deux éléments racine déclenchent le message « Format XML invalide », sans numéro de ligne. Si l’erreur ne saute pas aux yeux, passez d’abord le XML dans un validateur.</li>
</ul>
HTML
    ]
];

$usefulResources = [
    [
        'url' => 'https://fr.wikipedia.org/wiki/Extensible_Markup_Language',
        'title' => 'Wikipédia : Extensible Markup Language',
        'description' => 'Présentation du XML, de sa syntaxe et de ses usages'
    ],
    [
        'url' => 'https://fr.wikipedia.org/wiki/JavaScript_Object_Notation',
        'title' => 'Wikipédia : JavaScript Object Notation',
        'description' => 'Le format JSON et ses types de données'
    ],
    [
        'url' => 'https://developer.mozilla.org/fr/docs/Web/API/DOMParser',
        'title' => 'MDN : DOMParser',
        'description' => 'L’API du navigateur qui analyse du texte XML pour en faire un document'
    ],
    [
        'url' => 'https://fr.wikipedia.org/wiki/Espace_de_noms_XML',
        'title' => 'Wikipédia : Espace de noms XML',
        'description' => 'Le rôle des préfixes et des déclarations xmlns'
    ],
    [
        'url' => 'https://www.w3.org/TR/xml/',
        'title' => 'W3C : Extensible Markup Language (XML) 1.0',
        'description' => 'La spécification officielle du XML, sections CDATA et entités comprises (en anglais)'
    ]
];

require_once __DIR__ . '/../../partials/tool-base.php';
