<?php

declare(strict_types=1);

// Start output buffering for HTML minification
ob_start();

$toolId = 'codeFormatterTool';
$lang = 'en';
$featuresSectionTitle = 'Features';
$resourcesSectionTitle = 'Useful Resources';

$features = [
    'HTML, CSS, JavaScript, XML, SQL formatting',
    'Beautify and minify modes',
    'Customizable indentation (2/4 spaces, tabs)',
    'Real-time auto-formatting',
    'JavaScript minification powered by Terser',
    'Copy and download support'
];

$customNoticeContent = <<<HTML
<h2 class="h6 fw-semibold alert-heading mb-3"><i class="bi bi-info-circle me-2"></i>Formatting Options</h2>
<ul class="mb-0">
  <li>Beautify: makes code readable with proper indentation and line breaks</li>
  <li>Minify: strips unnecessary whitespace to shrink the file</li>
  <li>Indentation: choose between 2 spaces, 4 spaces or tabs</li>
</ul>
HTML;

$additionalSections = [
    [
        'title' => 'Common Use Cases',
        'icon' => 'lightbulb',
        'content' => <<<HTML
<div class="row">
  <div class="col-md-6">
    <h3 class="h6">Development</h3>
    <ul>
      <li>Beautify minified code for easier reading and debugging</li>
      <li>Standardize code formatting across your team</li>
      <li>Clean up messy or auto-generated code</li>
      <li>Format code before committing to version control</li>
    </ul>
  </div>
  <div class="col-md-6">
    <h3 class="h6">Production</h3>
    <ul>
      <li>Minify code to reduce file size and improve load times</li>
      <li>Prepare code for deployment</li>
      <li>Optimize bandwidth usage</li>
      <li>Improve website performance</li>
    </ul>
  </div>
</div>
HTML
    ]
];

$usefulResources = [
    [
        'url' => 'https://en.wikipedia.org/wiki/Prettyprint',
        'title' => 'Wikipedia: Pretty-printing',
        'description' => 'Beginner-friendly introduction to code formatting and pretty-printing'
    ],
    [
        'url' => 'https://developer.mozilla.org/en-US/docs/Web/JavaScript/Reference',
        'title' => 'MDN JavaScript Reference',
        'description' => 'Complete guide to JavaScript syntax and best practices'
    ],
    [
        'url' => 'https://www.w3.org/Style/CSS/',
        'title' => 'W3C CSS Specifications',
        'description' => 'Official CSS standards and formatting guidelines'
    ],
    [
        'url' => 'https://html.spec.whatwg.org/',
        'title' => 'HTML Living Standard',
        'description' => 'Current HTML specification and syntax rules'
    ],
    [
        'url' => 'https://www.w3.org/TR/xml/',
        'title' => 'W3C XML Specification',
        'description' => 'Extensible Markup Language (XML) standard'
    ]
];

require_once __DIR__ . '/../partials/tool-base.php';
