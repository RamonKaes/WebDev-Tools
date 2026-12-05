<?php

declare(strict_types=1);

// Start output buffering for HTML minification
ob_start();

// Alias page: runs dataConverterTool with a preset (see config/tools.php)
$toolId = 'jsonYamlConverter';
$lang = 'fr';
$featuresSectionTitle = 'Fonctionnalités';
$resourcesSectionTitle = 'Ressources utiles';

$features = [
    'JSON en YAML et YAML en JSON dans un seul outil',
    'YAML en style bloc avec une indentation de deux espaces',
    'Met entre guillemets ce que YAML lirait autrement, comme "yes", "8080" ou "nginx:1.27"',
    'Comprend les commentaires, les chaînes entre guillemets, les listes imbriquées et les listes d’objets',
    'Sortie JSON avec 2 ou 4 espaces, tabulation ou compacte',
    'Fonctionne entièrement dans votre navigateur, rien n’est envoyé'
];

$additionalSections = [
    [
        'title' => 'JSON ou YAML : quand faut-il convertir ?',
        'icon' => 'info-circle',
        'content' => <<<HTML
<p><strong>YAML</strong> décrit les mêmes données que <strong>JSON</strong> (objets, listes, chaînes, nombres, booléens et null), mais structure tout par l’indentation plutôt que par des accolades, et accepte les commentaires. C’est pourquoi la configuration s’écrit le plus souvent en YAML : <strong>manifestes Kubernetes</strong>, <strong>docker-compose.yml</strong>, workflows <strong>GitHub Actions</strong> et bon nombre de spécifications <strong>OpenAPI</strong>.</p>
<p>Les API et les scripts, eux, parlent JSON. Convertissez du JSON en YAML quand une réponse d’API doit finir dans un manifeste, et du YAML en JSON quand votre configuration doit passer par du code ou par un système qui n’accepte que JSON. La page s’ouvre en mode JSON → YAML ; YAML → JSON se trouve dans la même liste déroulante.</p>
HTML
    ],
    [
        'title' => 'Comment le convertisseur écrit le YAML',
        'icon' => 'gear',
        'content' => <<<HTML
<ul>
  <li><strong>Indentation :</strong> toujours deux espaces par niveau, les éléments de liste étant décalés sous leur clé. Le réglage « Indentation » ne concerne que la sortie JSON (YAML → JSON).</li>
  <li><strong>Guillemets :</strong> une chaîne n’en reçoit que si un parser YAML la lirait autrement : valeurs qui ressemblent à des nombres (<code>"8080"</code>, <code>"3.8"</code>), mots comme <code>"yes"</code>, <code>"no"</code>, <code>"on"</code>, <code>"off"</code>, <code>"true"</code> ou <code>"null"</code>, chaînes vides et tout ce qui contient <code>:</code>, <code>#</code> ou des guillemets. Les clés suivent la même règle.</li>
  <li><strong>Retours à la ligne :</strong> ils restent échappés en <code>\n</code> entre guillemets doubles ; le convertisseur ne produit pas de blocs <code>|</code> ou <code>&gt;</code>.</li>
  <li><strong>Objets et listes vides</strong> deviennent <code>{}</code> et <code>[]</code>.</li>
</ul>
HTML
    ],
    [
        'title' => 'Exemple : un service docker-compose',
        'icon' => 'code-slash',
        'content' => <<<HTML
<p>Ce JSON</p>
<pre class="bg-body-secondary p-3 rounded"><code>{"services":{"web":{"image":"nginx:1.27","ports":["8080:80"],"environment":{"DEBUG":"false"},"restart":"always"}}}</code></pre>
<p>devient ce YAML :</p>
<pre class="bg-body-secondary p-3 rounded"><code>services:
  web:
    image: "nginx:1.27"
    ports:
      - "8080:80"
    environment:
      DEBUG: "false"
    restart: always</code></pre>
<p>Le tag de l’image et le mappage de ports sont entre guillemets à cause du deux-points, et <code>"false"</code> reste une chaîne au lieu de devenir un booléen. Passez en YAML → JSON, collez le résultat, et vous retrouvez les mêmes données en JSON.</p>
HTML
    ],
    [
        'title' => 'YAML en JSON : ce que comprend le parser',
        'icon' => 'exclamation-triangle',
        'content' => <<<HTML
<p>Le lecteur YAML couvre ce qu’utilisent les fichiers de configuration courants : mappings imbriqués, listes (y compris au même niveau d’indentation que leur clé), listes d’objets comme <code>- name: web</code>, commentaires, chaînes entre guillemets simples ou doubles, valeurs sans guillemets contenant un deux-points comme <code>nginx:1.27</code>, <code>true</code>/<code>false</code>, <code>null</code>/<code>~</code>, entiers, décimaux et listes en ligne simples comme <code>[main, dev]</code>. C’est un sous-ensemble, pas un parser YAML complet :</p>
<ul>
  <li><strong>Ancres, alias et clés de fusion</strong> (<code>&amp;base</code>, <code>*base</code>, <code>&lt;&lt;:</code>) ne sont pas résolus : ils restent du texte ou provoquent une erreur.</li>
  <li><strong>Scalaires de bloc</strong> (<code>|</code> et <code>&gt;</code>), fréquents dans les étapes <code>run:</code>, s’arrêtent sur une erreur d’indentation.</li>
  <li><strong>Objets en ligne</strong> comme <code>{a: 1}</code> restent une chaîne, et une virgule dans un élément de liste entre guillemets le coupe en deux.</li>
  <li><strong>Plusieurs documents :</strong> les séparateurs <code>---</code> sont ignorés, les documents sont donc fusionnés en un seul objet.</li>
  <li><strong>Types :</strong> seuls <code>true</code> et <code>false</code> en minuscules deviennent des booléens ; <code>yes</code>, <code>on</code>, <code>True</code>, <code>1e5</code>, <code>0x1F</code> et les dates restent des chaînes.</li>
</ul>
<p>Pour les fichiers qui reposent sur ces fonctionnalités, utilisez une bibliothèque YAML complète.</p>
HTML
    ]
];

$usefulResources = [
    [
        'url' => 'https://fr.wikipedia.org/wiki/YAML',
        'title' => 'Wikipédia : YAML',
        'description' => 'Présentation de la syntaxe YAML, de son histoire et de son lien avec JSON'
    ],
    [
        'url' => 'https://yaml.org/spec/1.2.2/',
        'title' => 'YAML 1.2.2 Specification',
        'description' => 'La spécification officielle de YAML, avec les ancres, les scalaires de bloc et les règles de types (en anglais)'
    ],
    [
        'url' => 'https://developer.mozilla.org/fr/docs/Web/JavaScript/Reference/Global_Objects/JSON',
        'title' => 'MDN : JSON',
        'description' => 'Comment JavaScript lit et écrit du JSON avec JSON.parse() et JSON.stringify()'
    ],
    [
        'url' => 'https://docs.github.com/fr/actions/writing-workflows/workflow-syntax-for-github-actions',
        'title' => 'GitHub Docs : Syntaxe de workflow pour GitHub Actions',
        'description' => 'Référence des clés YAML utilisées dans les fichiers de workflow GitHub Actions'
    ],
    [
        'url' => 'https://docs.docker.com/reference/compose-file/',
        'title' => 'Docker: Compose file reference',
        'description' => 'Structure et clés du fichier docker-compose.yml (en anglais)'
    ]
];

require_once __DIR__ . '/../../partials/tool-base.php';
