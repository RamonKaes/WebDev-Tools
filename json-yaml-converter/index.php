<?php

declare(strict_types=1);

// Start output buffering for HTML minification
ob_start();

// Alias page: runs dataConverterTool with a preset (see config/tools.php)
$toolId = 'jsonYamlConverter';
$lang = 'en';
$featuresSectionTitle = 'Features';
$resourcesSectionTitle = 'Useful Resources';

$features = [
    'JSON to YAML and YAML to JSON in one tool',
    'Block-style YAML with two-space indentation',
    'Quotes strings YAML would misread, such as "yes", "8080" or "nginx:1.27"',
    'Reads comments, quoted strings, nested lists and lists of objects',
    'JSON output with 2 or 4 spaces, tabs or compact',
    'Runs entirely in your browser, nothing is uploaded'
];

$additionalSections = [
    [
        'title' => 'JSON or YAML: When You Need to Convert',
        'icon' => 'info-circle',
        'content' => <<<HTML
<p><strong>YAML</strong> holds the same data as <strong>JSON</strong> (objects, lists, strings, numbers, booleans and null) but uses indentation instead of braces and allows comments. That is why configuration lives in YAML: <strong>Kubernetes manifests</strong>, <strong>docker-compose.yml</strong>, <strong>GitHub Actions</strong> workflows and many <strong>OpenAPI</strong> specs.</p>
<p>APIs and scripts, on the other hand, speak JSON. Convert JSON to YAML when an API response should end up in a manifest, and YAML to JSON when code or a JSON-only system needs your config. The page opens in JSON → YAML mode; YAML → JSON is in the same dropdown.</p>
HTML
    ],
    [
        'title' => 'How the Converter Writes YAML',
        'icon' => 'gear',
        'content' => <<<HTML
<ul>
  <li><strong>Indentation:</strong> always two spaces per level, with list items indented under their key. The Indentation setting only affects JSON output (YAML → JSON).</li>
  <li><strong>Quoting:</strong> a string gets quotes only where a YAML parser would read it differently: number-like values (<code>"8080"</code>, <code>"3.8"</code>), words like <code>"yes"</code>, <code>"no"</code>, <code>"on"</code>, <code>"off"</code>, <code>"true"</code> or <code>"null"</code>, empty strings and anything containing <code>:</code>, <code>#</code> or quotes. Keys follow the same rule.</li>
  <li><strong>Line breaks</strong> stay escaped as <code>\n</code> inside double quotes; the converter does not write <code>|</code> or <code>&gt;</code> blocks.</li>
  <li><strong>Empty objects and lists</strong> become <code>{}</code> and <code>[]</code>.</li>
</ul>
HTML
    ],
    [
        'title' => 'Example: a docker-compose Service',
        'icon' => 'code-slash',
        'content' => <<<HTML
<p>This JSON</p>
<pre class="bg-body-secondary p-3 rounded"><code>{"services":{"web":{"image":"nginx:1.27","ports":["8080:80"],"environment":{"DEBUG":"false"},"restart":"always"}}}</code></pre>
<p>becomes this YAML:</p>
<pre class="bg-body-secondary p-3 rounded"><code>services:
  web:
    image: "nginx:1.27"
    ports:
      - "8080:80"
    environment:
      DEBUG: "false"
    restart: always</code></pre>
<p>The image tag and the port mapping are quoted because of the colon, and <code>"false"</code> stays a string instead of turning into a boolean. Switch to YAML → JSON, paste the result back, and you get the same data as JSON again.</p>
HTML
    ],
    [
        'title' => 'YAML to JSON: What the Parser Understands',
        'icon' => 'exclamation-triangle',
        'content' => <<<HTML
<p>The YAML reader covers what typical config files use: nested mappings, lists (also at the same indentation as their key), lists of objects like <code>- name: web</code>, comments, single- and double-quoted strings, unquoted values with colons such as <code>nginx:1.27</code>, <code>true</code>/<code>false</code>, <code>null</code>/<code>~</code>, integers, decimals and simple inline lists like <code>[main, dev]</code>. It is a subset, not a full YAML parser:</p>
<ul>
  <li><strong>Anchors, aliases and merge keys</strong> (<code>&amp;base</code>, <code>*base</code>, <code>&lt;&lt;:</code>) are not resolved: they stay as text or cause an error.</li>
  <li><strong>Block scalars</strong> (<code>|</code> and <code>&gt;</code>), common in <code>run:</code> steps, stop with an indentation error.</li>
  <li><strong>Inline objects</strong> like <code>{a: 1}</code> stay a string, and a comma inside a quoted list item splits it.</li>
  <li><strong>Several documents:</strong> <code>---</code> separators are skipped, so the documents are merged into one object.</li>
  <li><strong>Types:</strong> only lowercase <code>true</code> and <code>false</code> become booleans; <code>yes</code>, <code>on</code>, <code>True</code>, <code>1e5</code>, <code>0x1F</code> and dates stay strings.</li>
</ul>
<p>For files that rely on these features, use a full YAML library.</p>
HTML
    ]
];

$usefulResources = [
    [
        'url' => 'https://yaml.org/spec/1.2.2/',
        'title' => 'YAML 1.2.2 Specification',
        'description' => 'The official YAML spec, including anchors, block scalars and the core schema for types'
    ],
    [
        'url' => 'https://en.wikipedia.org/wiki/YAML',
        'title' => 'Wikipedia: YAML',
        'description' => 'Overview of YAML syntax, its history and how it relates to JSON'
    ],
    [
        'url' => 'https://www.rfc-editor.org/rfc/rfc8259',
        'title' => 'RFC 8259: The JSON Data Interchange Format',
        'description' => 'The standard that defines JSON syntax and data types'
    ],
    [
        'url' => 'https://kubernetes.io/docs/concepts/overview/working-with-objects/kubernetes-objects/',
        'title' => 'Kubernetes: Objects in Kubernetes',
        'description' => 'How Kubernetes manifests are structured and why they are usually written in YAML'
    ],
    [
        'url' => 'https://docs.github.com/en/actions/writing-workflows/workflow-syntax-for-github-actions',
        'title' => 'GitHub Docs: Workflow syntax for GitHub Actions',
        'description' => 'Reference for the YAML keys used in GitHub Actions workflow files'
    ]
];

require_once __DIR__ . '/../partials/tool-base.php';
