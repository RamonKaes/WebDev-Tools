<?php

declare(strict_types=1);

// Start output buffering for HTML minification
ob_start();

// Alias page: runs dataConverterTool with a preset (see config/tools.php)
$toolId = 'xmlToJsonConverter';
$lang = 'en';
$featuresSectionTitle = 'Features';
$resourcesSectionTitle = 'Useful Resources';

$features = [
    'Convert XML to JSON in one click or while you type',
    'Attributes kept in an @attributes object',
    'Repeated elements become JSON arrays',
    'Handles CDATA, entities and namespace prefixes',
    'Indent with 2 or 4 spaces, tabs or compact output',
    'Runs entirely in your browser, nothing is uploaded'
];

$additionalSections = [
    [
        'title' => 'When You Need XML as JSON',
        'icon' => 'info-circle',
        'content' => <<<HTML
<p>XML is still everywhere interfaces are old or formal: <strong>SOAP</strong> web services, <strong>RSS and Atom</strong> feeds, XML <strong>sitemaps</strong>, Maven or Android <strong>config files</strong> and exports from ERP, accounting or banking software. Modern code, on the other hand, expects JSON: JavaScript works with it natively, REST APIs speak it and document databases store it.</p>
<p>Converting an XML response to JSON lets you see its structure at a glance, build test fixtures or check which fields a legacy API really returns before you write a parser. Paste the XML, convert it, then copy the result or download it as <code>converted.json</code>.</p>
HTML
    ],
    [
        'title' => 'How Elements, Attributes and Text Are Mapped',
        'icon' => 'diagram-3',
        'content' => <<<HTML
<p>XML has concepts that JSON lacks, so every converter needs conventions. This one uses these:</p>
<ul>
  <li><strong>Root element:</strong> its name is dropped; its content becomes the top-level JSON object.</li>
  <li><strong>Attributes</strong> go into an <code>@attributes</code> object under their exact names.</li>
  <li><strong>Text:</strong> an element that contains only text becomes a string. If it also has attributes, the text moves to <code>#text</code>.</li>
  <li><strong>Repeated elements</strong> with the same name become an array; a single element stays an object.</li>
  <li><strong>Whitespace</strong> used for indentation is ignored, and text is trimmed at both ends.</li>
  <li><strong>CDATA</strong> is treated as normal text, entities such as <code>&amp;amp;</code> are decoded, and comments and processing instructions are dropped.</li>
  <li><strong>Namespaces:</strong> prefixes stay part of the key (<code>soap:Body</code>), and <code>xmlns</code> declarations appear under <code>@attributes</code>.</li>
</ul>
<p>The JSON can be indented with 2 or 4 spaces or tabs, or written compactly on one line. The root and item name fields only matter for the opposite direction, JSON → XML.</p>
HTML
    ],
    [
        'title' => 'Example: A Small Book Catalog',
        'icon' => 'code-slash',
        'content' => <<<HTML
<p>Two <code>book</code> elements with attributes and a CDATA section:</p>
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
<p>Result with 2-space indentation:</p>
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
<p>The repeated <code>book</code> became an array, <code>id</code> landed in <code>@attributes</code>, and the price with a currency attribute keeps its value in <code>#text</code>. The CDATA content is now plain text.</p>
HTML
    ],
    [
        'title' => 'Common Pitfalls',
        'icon' => 'exclamation-triangle',
        'content' => <<<HTML
<ul>
  <li><strong>One or many:</strong> a feed with a single <code>item</code> yields an object, with two it yields an array. Code that reads the JSON should handle both cases.</li>
  <li><strong>Everything is a string:</strong> <code>&lt;age&gt;30&lt;/age&gt;</code> becomes <code>"30"</code>, not the number 30, and <code>true</code> stays a string too. Without a schema, XML has no data types.</li>
  <li><strong>Empty elements</strong> such as <code>&lt;note/&gt;</code> become an empty object <code>{}</code>.</li>
  <li><strong>Mixed content:</strong> in <code>&lt;p&gt;Hello &lt;b&gt;world&lt;/b&gt;&lt;/p&gt;</code> the text is collected into a single <code>#text</code> next to <code>b</code>, and its position is lost. For HTML-like documents, JSON is the wrong target.</li>
  <li><strong>Invalid XML:</strong> the parser is strict. Unclosed tags, a bare <code>&amp;</code>, HTML entities such as <code>&amp;nbsp;</code> or two root elements produce the message “Invalid XML format” without a line number. If you cannot spot the problem, run the XML through a validator first.</li>
</ul>
HTML
    ]
];

$usefulResources = [
    [
        'url' => 'https://en.wikipedia.org/wiki/XML',
        'title' => 'Wikipedia: XML',
        'description' => 'Overview of XML, its syntax and where it is used'
    ],
    [
        'url' => 'https://en.wikipedia.org/wiki/JSON',
        'title' => 'Wikipedia: JSON',
        'description' => 'Overview of the JSON data format and its data types'
    ],
    [
        'url' => 'https://developer.mozilla.org/en-US/docs/Web/API/DOMParser',
        'title' => 'MDN: DOMParser',
        'description' => 'The browser API that parses XML strings into a document'
    ],
    [
        'url' => 'https://www.w3.org/TR/xml/',
        'title' => 'W3C: Extensible Markup Language (XML) 1.0',
        'description' => 'The official XML specification, including CDATA sections and entities'
    ],
    [
        'url' => 'https://www.w3.org/TR/xml-names/',
        'title' => 'W3C: Namespaces in XML 1.0',
        'description' => 'How namespace prefixes and xmlns declarations work'
    ]
];

require_once __DIR__ . '/../partials/tool-base.php';
