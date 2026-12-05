<?php

declare(strict_types=1);

// Start output buffering for HTML minification
ob_start();

// Alias page: runs codeFormatterTool with a preset (see config/tools.php)
$toolId = 'jsMinifier';
$lang = 'en';
$featuresSectionTitle = 'Features';
$resourcesSectionTitle = 'Useful Resources';

$features = [
    'Minify JavaScript with Terser 5.31',
    'Removes whitespace, line breaks and all comments',
    'Drops unreachable code and unused local variables',
    'Variable and function names stay unchanged and readable',
    'Copy the result or download it as a .js file',
    'Your code is processed in your browser, nothing is uploaded'
];

$additionalSections = [
    [
        'title' => 'What a JavaScript Minifier Does',
        'icon' => 'info-circle',
        'content' => <<<HTML
<p>Browsers do not need indentation, line breaks or comments to run a script. A <strong>JavaScript minifier</strong> removes everything that only exists for human readers, so the file travels faster over the network and is parsed sooner. Typical steps are:</p>
<ul>
  <li><strong>Whitespace and comments:</strong> indentation, blank lines and comments disappear.</li>
  <li><strong>Compression:</strong> the code is rewritten into a shorter equivalent, for example by merging declarations or dropping braces that are not needed.</li>
  <li><strong>Dead code:</strong> branches that can never run and local variables that are never used are removed.</li>
  <li><strong>Renaming (mangling):</strong> many minifiers also shorten local names such as <code>totalPrice</code> to <code>t</code>.</li>
</ul>
<p>This tool does the first three. Renaming is deliberately switched off, see below.</p>
HTML
    ],
    [
        'title' => 'How This Minifier Handles Your Code',
        'icon' => 'gear',
        'content' => <<<HTML
<p>The first time you minify JavaScript, the page loads <strong>Terser 5.31.0</strong> from the jsDelivr CDN. The script tag carries a Subresource Integrity hash, so the browser refuses the file if it was altered. After that, minification runs entirely in your browser; your code is never sent anywhere.</p>
<ul>
  <li>Terser's <code>compress</code> step is on, including dead code removal.</li>
  <li><code>console.*</code> calls and <code>debugger</code> statements are <strong>kept</strong>.</li>
  <li>Names are <strong>not mangled</strong>, so the output stays readable and error messages still show your own names. The file is therefore larger than with full mangling.</li>
  <li><strong>All</strong> comments are removed, including <code>/*! … */</code> license banners.</li>
  <li>No source map is created.</li>
</ul>
<p>If your code has a syntax error, there is no output: you see Terser's parser message instead. If Terser cannot be loaded (offline, CDN blocked), the tool shows an error and does not fall back to a simpler method; just try again once the connection works.</p>
HTML
    ],
    [
        'title' => 'Example',
        'icon' => 'code-slash',
        'content' => <<<HTML
<pre class="bg-body-secondary p-3 rounded"><code>/*! my-lib v1.0 | MIT */
// Sum up all prices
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
<p>Minified, this becomes a single line. The two comments are gone, including the license banner. Because <code>debug</code> is always <code>false</code>, Terser drops the variable together with the whole <code>if</code> block. The braces around the one-line loop body disappear too. The final <code>console.log</code> stays, and <code>total</code>, <code>items</code>, <code>sum</code> and <code>item</code> keep their names.</p>
HTML
    ],
    [
        'title' => 'Tips Before You Ship',
        'icon' => 'lightbulb',
        'content' => <<<HTML
<ul>
  <li><strong>Keep the original.</strong> Minified code is hard to edit. Always change the source file and minify again; never edit the output.</li>
  <li><strong>Source maps for debugging:</strong> in a build pipeline, let your bundler or the Terser CLI write a source map so browser dev tools can show the original lines. This tool is meant for quick, one-off files.</li>
  <li><strong>License comments:</strong> if a license requires its notice, add the banner back to the top of the output.</li>
  <li><strong>Top-level code stays:</strong> unused global functions and variables are kept, because another script on the page might use them.</li>
  <li><strong>Syntax support:</strong> ES modules (<code>import</code>/<code>export</code>) and modern syntax work as far as Terser 5.31 supports them. TypeScript and JSX are not JavaScript and must be compiled first.</li>
</ul>
HTML
    ]
];

$usefulResources = [
    [
        'url' => 'https://en.wikipedia.org/wiki/Minification_(programming)',
        'title' => 'Wikipedia: Minification (programming)',
        'description' => 'What minification is, why it is used and how it differs from compression'
    ],
    [
        'url' => 'https://terser.org/docs/api-reference/',
        'title' => 'Terser API reference',
        'description' => 'Official documentation of the minifier used here, with all compress and mangle options'
    ],
    [
        'url' => 'https://developer.mozilla.org/en-US/docs/Glossary/Source_map',
        'title' => 'MDN: Source map',
        'description' => 'How source maps link minified code back to the original files'
    ],
    [
        'url' => 'https://tc39.es/source-map/',
        'title' => 'ECMA-426: Source map format',
        'description' => 'The official specification of the source map format'
    ],
    [
        'url' => 'https://developer.mozilla.org/en-US/docs/Web/Security/Subresource_Integrity',
        'title' => 'MDN: Subresource Integrity',
        'description' => 'How integrity hashes protect scripts loaded from a CDN'
    ]
];

require_once __DIR__ . '/../partials/tool-base.php';
