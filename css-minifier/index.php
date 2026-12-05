<?php

declare(strict_types=1);

// Start output buffering for HTML minification
ob_start();

// Alias page: runs codeFormatterTool with a preset (see config/tools.php)
$toolId = 'cssMinifier';
$lang = 'en';
$featuresSectionTitle = 'Features';
$resourcesSectionTitle = 'Useful Resources';

$features = [
    'Minify CSS: comments removed, whitespace collapsed',
    'Quoted strings stay untouched, last semicolon dropped',
    'Beautify minified CSS again with one click',
    'Beautify indentation: 2 spaces, 4 spaces or tab',
    'Auto-format while typing, copy or download as .css',
    'Runs entirely in your browser, nothing is uploaded'
];

$additionalSections = [
    [
        'title' => 'What CSS Minification Saves',
        'icon' => 'file-earmark-zip',
        'content' => <<<HTML
<p>Stylesheets are written for people: indentation, line breaks, blank lines between rules and comments that explain why a workaround exists. The browser needs none of it. <strong>Minifying</strong> removes those characters, so the file gets smaller and downloads faster while the page looks exactly the same.</p>
<p>How much you save depends on how the CSS was written. Well-commented, generously indented code often loses a quarter or more of its size, as in the example below; code that is already compact gains little. Minification works <strong>together with gzip or Brotli</strong> on the server, not instead of it: compression shrinks repeated patterns, minification removes bytes before they are compressed at all. Use both.</p>
HTML
    ],
    [
        'title' => 'How This Minifier Works',
        'icon' => 'gear',
        'content' => <<<HTML
<p>The minifier reads your stylesheet in order and tells comments, quoted strings and the CSS between them apart. That lets it remove a lot without changing what the CSS means:</p>
<ul>
  <li>comments <code>/* … */</code> are removed</li>
  <li>line breaks, tabs and repeated spaces collapse; spaces around <code>{</code> <code>}</code> <code>;</code> <code>,</code> <code>&gt;</code> <code>~</code>, after <code>:</code> and <code>(</code> and before <code>)</code> disappear</li>
  <li>the last semicolon in a block is dropped: <code>body { color: red; }</code> becomes <code>body{color:red}</code></li>
  <li>quoted strings are copied unchanged, so <code>content: "x , y ; { z }"</code> keeps every character</li>
  <li>the spaces <code>calc()</code> needs around <code>+</code> and <code>-</code> stay, so <code>calc(100% - 2rem)</code> remains valid</li>
</ul>
<p>Nothing is renamed, merged or shortened: colours such as <code>#ffffff</code>, units like <code>0px</code> and duplicate rules stay as you wrote them. That makes the tool a good fit for quick size savings, inline <code>&lt;style&gt;</code> snippets and CSS you paste into a CMS. For maximum compression in production builds, a build-step minifier such as <strong>Lightning CSS</strong>, <strong>cssnano</strong> or <strong>esbuild</strong> goes further.</p>
HTML
    ],
    [
        'title' => 'Example: Minify and Beautify Again',
        'icon' => 'code-slash',
        'content' => <<<HTML
<p>This stylesheet has a comment, a selector list and indentation (121 characters):</p>
<pre class="bg-body-secondary p-3 rounded"><code>/* Buttons */
.btn,
.btn-primary {
  padding: 8px 16px;
  color: #fff;
}

.nav &gt; a:hover {
  width: calc(100% - 2rem);
}</code></pre>
<p>Minified, it becomes a single line of 83 characters:</p>
<pre class="bg-body-secondary p-3 rounded"><code>.btn,.btn-primary{padding:8px 16px;color:#fff}.nav&gt;a:hover{width:calc(100% - 2rem)}</code></pre>
<p>To read minified CSS, switch the mode to <strong>Beautify</strong>. Every rule and declaration gets its own line, indented with the width you choose (here 2 spaces). Neither the comment nor the spaces after colons and the last semicolon come back, so the result is readable but not identical to your original:</p>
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
        'title' => 'Tips Before You Ship',
        'icon' => 'lightbulb',
        'content' => <<<HTML
<ul>
  <li><strong>Keep the original.</strong> Edit the readable file and minify a copy. This tool does not create source maps; build tools can write a <code>.map</code> file so that DevTools shows your original lines instead of one long line.</li>
  <li><strong>License comments disappear too.</strong> Comments starting with <code>/*!</code> are removed like any other. If a license requires the notice, add it back by hand.</li>
  <li><strong>Space before a colon.</strong> If you write <code>color : #fff</code>, the space before the colon stays (<code>a{color :#fff}</code>), because removing it would break selectors such as <code>div :first-child</code>. Write declarations without that space to save the byte.</li>
</ul>
HTML
    ]
];

$usefulResources = [
    [
        'url' => 'https://developer.mozilla.org/en-US/docs/Glossary/Minification',
        'title' => 'MDN: Minification',
        'description' => 'Short definition of minification and what it removes from code'
    ],
    [
        'url' => 'https://developer.mozilla.org/en-US/docs/Web/HTTP/Guides/Compression',
        'title' => 'MDN: Compression in HTTP',
        'description' => 'How gzip and Brotli compression work alongside minification'
    ],
    [
        'url' => 'https://developer.chrome.com/docs/lighthouse/performance/unminified-css',
        'title' => 'Chrome for Developers: Minify CSS',
        'description' => 'Why Lighthouse flags unminified CSS and how to fix it in your build'
    ],
    [
        'url' => 'https://lightningcss.dev/',
        'title' => 'Lightning CSS',
        'description' => 'Fast build-step CSS minifier and transformer for production builds'
    ],
    [
        'url' => 'https://www.w3.org/TR/css-syntax-3/',
        'title' => 'W3C: CSS Syntax Module Level 3',
        'description' => 'The official rules for how CSS is tokenized, including comments and whitespace'
    ]
];

require_once __DIR__ . '/../partials/tool-base.php';
