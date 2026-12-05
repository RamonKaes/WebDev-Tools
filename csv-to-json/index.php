<?php

declare(strict_types=1);

// Start output buffering for HTML minification
ob_start();

// Alias page: runs dataConverterTool with a preset (see config/tools.php)
$toolId = 'csvToJsonConverter';
$lang = 'en';
$featuresSectionTitle = 'Features';
$resourcesSectionTitle = 'Useful Resources';

$features = [
    'Turn CSV rows into a JSON array of objects',
    'Comma, semicolon or tab as delimiter',
    'Header row becomes the JSON keys, or use column1, column2 …',
    'Quoted fields with delimiters, doubled quotes and line breaks',
    'Indent with 2 or 4 spaces, tabs, or compact output',
    'Runs entirely in your browser, nothing is uploaded'
];

$additionalSections = [
    [
        'title' => 'From Spreadsheet Rows to JSON Objects',
        'icon' => 'table',
        'content' => <<<HTML
<p>CSV is what spreadsheets, databases and analytics tools export; JSON is what APIs, JavaScript code and NoSQL databases expect. Converting CSV to JSON is the step in between when you want to seed a database, mock an API response or load a product list into a web app.</p>
<p>This converter turns every data row into one JSON object and collects them in an array. The first row supplies the keys, so a column called <code>email</code> becomes the property <code>"email"</code> in every object.</p>
HTML
    ],
    [
        'title' => 'How Your CSV Is Read',
        'icon' => 'sliders',
        'content' => <<<HTML
<ul>
<li><strong>Delimiter:</strong> comma, semicolon or tab. Other separators such as the pipe <code>|</code> are not offered.</li>
<li><strong>Header row:</strong> on by default. Turn it off and the keys become <code>column1</code>, <code>column2</code> and so on, and the first row is kept as data.</li>
<li><strong>Quoting (RFC 4180):</strong> a field in double quotes may contain the delimiter, line breaks and quotes written twice (<code>""</code>).</li>
<li><strong>Blank lines</strong> are skipped, and both Windows (CRLF) and Unix (LF) line endings work.</li>
<li><strong>Every value stays a string.</strong> <code>30</code> becomes <code>"30"</code> and <code>true</code> becomes <code>"true"</code>. Nothing is guessed, so ZIP codes like <code>02134</code> keep their leading zero.</li>
</ul>
HTML
    ],
    [
        'title' => 'Example',
        'icon' => 'code-square',
        'content' => <<<HTML
<p>A name containing a comma and a nickname in quotes, read with the comma delimiter and the header row switched on:</p>
<pre class="bg-body-secondary p-3 rounded"><code>id,name,city
1,"Smith, Jane",London
2,"Tom ""TJ"" Lee",</code></pre>
<p>Result with the default indentation of 2 spaces:</p>
<pre class="bg-body-secondary p-3 rounded"><code>[
  {
    "id": "1",
    "name": "Smith, Jane",
    "city": "London"
  },
  {
    "id": "2",
    "name": "Tom \"TJ\" Lee",
    "city": ""
  }
]</code></pre>
<p>The empty last field becomes an empty string, and the doubled quotes turn into an escaped quote in JSON.</p>
HTML
    ],
    [
        'title' => 'Common Pitfalls',
        'icon' => 'exclamation-triangle',
        'content' => <<<HTML
<ul>
<li><strong>Wrong delimiter:</strong> if each object has a single key holding the whole line, your file uses a different separator. Pick it and click Convert again.</li>
<li><strong>Spaces after the delimiter</strong> are kept, so <code>name, age</code> produces the key <code>" age"</code>.</li>
<li><strong>Uneven rows:</strong> missing trailing fields are left out of that object; extra fields end up under the key <code>"undefined"</code>.</li>
<li><strong>Duplicate column names:</strong> the last column with that name wins.</li>
<li><strong>Unclosed quote:</strong> everything after it is read as one field, without an error message.</li>
</ul>
HTML
    ]
];

$usefulResources = [
    [
        'url' => 'https://datatracker.ietf.org/doc/html/rfc4180',
        'title' => 'RFC 4180: CSV Format',
        'description' => 'The specification for quoting, delimiters and line breaks in CSV files'
    ],
    [
        'url' => 'https://datatracker.ietf.org/doc/html/rfc8259',
        'title' => 'RFC 8259: The JSON Data Interchange Format',
        'description' => 'The current JSON standard, including strings and escaping'
    ],
    [
        'url' => 'https://en.wikipedia.org/wiki/Comma-separated_values',
        'title' => 'Wikipedia: Comma-separated values',
        'description' => 'History of CSV and its many dialects, from Excel to TSV'
    ],
    [
        'url' => 'https://developer.mozilla.org/en-US/docs/Web/JavaScript/Reference/Global_Objects/JSON/parse',
        'title' => 'MDN: JSON.parse()',
        'description' => 'How to load the converted JSON in JavaScript'
    ],
    [
        'url' => 'https://support.microsoft.com/en-us/office/import-or-export-text-txt-or-csv-files-5250ac4c-663c-47ce-937b-339e391393ba',
        'title' => 'Microsoft: Import or export CSV files in Excel',
        'description' => 'How to save a spreadsheet as CSV and which delimiter Excel uses'
    ]
];

require_once __DIR__ . '/../partials/tool-base.php';
