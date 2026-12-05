<?php

declare(strict_types=1);

// Start output buffering for HTML minification
ob_start();

// Alias page: runs codeFormatterTool with a preset (see config/tools.php)
$toolId = 'htmlFormatter';
$lang = 'en';
$featuresSectionTitle = 'Features';
$resourcesSectionTitle = 'Useful Resources';

$features = [
    'Beautify HTML into one tag per line with clean indentation',
    'Indent with 2 spaces, 4 spaces or tabs',
    'Void elements and self-closing SVG tags never shift the indentation',
    'Minify mode removes comments and line breaks again',
    'Copy the result or download it as an .html file',
    'Runs in your browser; the result is shown as plain text, nothing is uploaded'
];

$additionalSections = [
    [
        'title' => 'When You Need an HTML Formatter',
        'icon' => 'info-circle',
        'content' => <<<HTML
<p>HTML from build tools, CMS editors, email builders or a page’s source view often arrives as one endless line. An <strong>HTML formatter</strong> (or <em>HTML beautifier</em>) puts each tag on its own line and indents every nesting level, so you see at a glance which element sits inside which, spot a missing closing tag and can copy a single block cleanly.</p>
<p>The way back is one click away: <strong>Minify</strong> strips comments and line breaks again, for example before you paste a snippet into a template. Everything happens in your browser; the markup is never uploaded.</p>
HTML
    ],
    [
        'title' => 'How the Formatter Treats Your Markup',
        'icon' => 'list-nested',
        'content' => <<<HTML
<ul>
  <li><strong>Line breaks:</strong> a new line starts wherever one tag ends and the next begins. Text written together with inline tags stays on one line, so <code>&lt;p&gt;Hello &lt;strong&gt;world&lt;/strong&gt;!&lt;/p&gt;</code> is left as it is.</li>
  <li><strong>Elements with only text</strong>, such as <code>&lt;li&gt;One&lt;/li&gt;</code> or a custom element like <code>&lt;my-badge&gt;New&lt;/my-badge&gt;</code>, stay on a single line and do not open a new level.</li>
  <li><strong>Void elements</strong> (<code>br</code>, <code>img</code>, <code>input</code>, <code>meta</code>, <code>link</code>, <code>hr</code> and the other void elements) and tags closed with <code>/&gt;</code>, like SVG’s <code>&lt;path/&gt;</code>, <code>&lt;circle/&gt;</code>, never increase the indentation.</li>
  <li><strong>Comments and the DOCTYPE</strong> keep their own line.</li>
  <li><strong>Indentation:</strong> 4 spaces by default, or 2 spaces or a tab.</li>
  <li><strong>Nothing else changes:</strong> tag names keep their case, attributes keep their order and quotes, and the content of <code>&lt;script&gt;</code> and <code>&lt;style&gt;</code> is not reformatted. For that, switch the format to CSS or JavaScript.</li>
</ul>
HTML
    ],
    [
        'title' => 'Example: Beautify and Minify a Form',
        'icon' => 'code-slash',
        'content' => <<<HTML
<p>Input on a single line:</p>
<pre class="bg-body-secondary p-3 rounded"><code>&lt;form&gt;&lt;!-- search --&gt;&lt;label for="q"&gt;Search&lt;/label&gt;&lt;input id="q" name="q"&gt;&lt;button&gt;Go&lt;/button&gt;&lt;/form&gt;</code></pre>
<p>Result with 2 spaces of indentation:</p>
<pre class="bg-body-secondary p-3 rounded"><code>&lt;form&gt;
  &lt;!-- search --&gt;
  &lt;label for="q"&gt;Search&lt;/label&gt;
  &lt;input id="q" name="q"&gt;
  &lt;button&gt;Go&lt;/button&gt;
&lt;/form&gt;</code></pre>
<p>Minified again, the comment and all line breaks are gone:</p>
<pre class="bg-body-secondary p-3 rounded"><code>&lt;form&gt;&lt;label for="q"&gt;Search&lt;/label&gt;&lt;input id="q" name="q"&gt;&lt;button&gt;Go&lt;/button&gt;&lt;/form&gt;</code></pre>
HTML
    ],
    [
        'title' => 'Pitfalls and Tips',
        'icon' => 'exclamation-triangle',
        'content' => <<<HTML
<ul>
  <li><strong>No protected zones:</strong> <code>&lt;pre&gt;</code>, <code>&lt;textarea&gt;</code>, <code>&lt;script&gt;</code> and <code>&lt;style&gt;</code> are treated like any other element. Beautify moves a <code>&lt;code&gt;</code> inside <code>&lt;pre&gt;</code> onto its own indented line, which changes what the browser shows. Minify collapses every run of whitespace into one space, inside <code>&lt;pre&gt;</code> and <code>&lt;textarea&gt;</code> too, and a <code>//</code> comment in an inline script then swallows the code after it. Keep scripts in external files or minify them in JavaScript mode.</li>
  <li><strong>Spaces between inline elements:</strong> minify deletes whitespace between two tags, so <code>&lt;strong&gt;Hi&lt;/strong&gt; &lt;em&gt;there&lt;/em&gt;</code> becomes <code>&lt;strong&gt;Hi&lt;/strong&gt;&lt;em&gt;there&lt;/em&gt;</code> and the words run together. Beautify does the reverse: <code>&lt;span&gt;a&lt;/span&gt;&lt;span&gt;b&lt;/span&gt;</code> lands on two lines, and the browser then shows a space.</li>
  <li><strong>Comments are removed when minifying</strong>, conditional comments like <code>&lt;!--[if IE]&gt;</code> included.</li>
  <li><strong>Not a validator:</strong> an unclosed tag shifts the indentation of everything after it. If the indentation looks wrong, check the markup with a validator.</li>
  <li><strong>Safe with untrusted HTML:</strong> the result appears as plain text in a read-only field. The markup is never rendered, and scripts in it never run.</li>
</ul>
HTML
    ]
];

$usefulResources = [
    [
        'url' => 'https://en.wikipedia.org/wiki/HTML_element',
        'title' => 'Wikipedia: HTML element',
        'description' => 'How elements, tags, attributes and nesting fit together in HTML'
    ],
    [
        'url' => 'https://developer.mozilla.org/en-US/docs/Glossary/Void_element',
        'title' => 'MDN: Void element',
        'description' => 'Which HTML elements never have content or a closing tag'
    ],
    [
        'url' => 'https://developer.mozilla.org/en-US/docs/Web/CSS/Guides/Text/Whitespace',
        'title' => 'MDN: How whitespace is handled',
        'description' => 'Why spaces and line breaks between inline elements can become visible'
    ],
    [
        'url' => 'https://html.spec.whatwg.org/multipage/syntax.html',
        'title' => 'HTML Living Standard: Syntax',
        'description' => 'The official rules for tags, comments, void elements and raw text elements'
    ],
    [
        'url' => 'https://validator.w3.org/',
        'title' => 'W3C Markup Validation Service',
        'description' => 'Find unclosed tags and other errors before you format your HTML'
    ]
];

require_once __DIR__ . '/../partials/tool-base.php';
