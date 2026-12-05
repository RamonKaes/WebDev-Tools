<?php

declare(strict_types=1);

return [
  'base64EncoderDecoder' => [
    'id' => 'base64EncoderDecoder',
    'slug' => 'base64-encoder-decoder',
    'slugs' => [
      'en' => 'base64-encoder-decoder',
      'de' => 'base64-kodierer-dekodierer',
      'es' => 'base64-encoder-decoder',
      'pt' => 'base64-encoder-decoder',
      'fr' => 'base64-encoder-decoder',
      'it' => 'base64-encoder-decoder'
    ],
    'category' => 'encoders',
    'icon' => 'bi-file-binary',
    'jsModule' => 'tools/base64EncoderDecoderTool.js',
    'features' => ['drag-drop', 'file-upload', 'live-mode'],
    'seoTemplate' => 'default',
    'hasFeaturesSection' => true
  ],

  'urlEncoderDecoder' => [
    'id' => 'urlEncoderDecoder',
    'slug' => 'url-encoder-decoder',
    'slugs' => [
      'en' => 'url-encoder-decoder',
      'de' => 'url-kodierer-dekodierer',
      'es' => 'url-encoder-decoder',
      'pt' => 'url-encoder-decoder',
      'fr' => 'url-encoder-decoder',
      'it' => 'url-encoder-decoder'
    ],
    'category' => 'encoders',
    'icon' => 'bi-link-45deg',
    'jsModule' => 'tools/urlEncoderDecoderTool.js',
    'features' => ['bulk-processing', 'url-parsing'],
    'seoTemplate' => 'default',
    'hasFeaturesSection' => true
  ],

  'htmlEntityTool' => [
    'id' => 'htmlEntityTool',
    'slug' => 'html-entity-encoder-decoder',
    'slugs' => [
      'en' => 'html-entity-encoder-decoder',
      'de' => 'html-entity-kodierer-dekodierer',
      'es' => 'html-entity-encoder-decoder',
      'pt' => 'html-entity-encoder-decoder',
      'fr' => 'html-entity-encoder-decoder',
      'it' => 'html-entity-encoder-decoder'
    ],
    'category' => 'encoders',
    'icon' => 'bi-code-square',
    'jsModule' => 'tools/htmlEntityTool.js',
    'features' => ['named-entities', 'numeric-entities', 'bidirectional'],
    'seoTemplate' => 'default',
    'hasFeaturesSection' => true
  ],

  'jsonFormatterValidator' => [
    'id' => 'jsonFormatterValidator',
    'slug' => 'json-formatter-validator',
    'slugs' => [
      'en' => 'json-formatter-validator',
      'de' => 'json-formatierer-validator',
      'es' => 'json-formatter-validator',
      'pt' => 'json-formatter-validator',
      'fr' => 'json-formatter-validator',
      'it' => 'json-formatter-validator'
    ],
    'category' => 'formatters',
    'icon' => 'bi-filetype-json',
    'jsModule' => 'tools/jsonFormatterValidatorTool.js',
    'features' => ['syntax-highlighting', 'tree-view', 'minification', 'validation'],
    'seoTemplate' => 'default',
    'hasFeaturesSection' => true
  ],

  'codeFormatterTool' => [
    'id' => 'codeFormatterTool',
    'slug' => 'code-formatter',
    'slugs' => [
      'en' => 'code-formatter',
      'de' => 'code-formatierer',
      'es' => 'code-formatter',
      'pt' => 'code-formatter',
      'fr' => 'code-formatter',
      'it' => 'code-formatter'
    ],
    'category' => 'formatters',
    'icon' => 'bi-code-square',
    'jsModule' => 'tools/codeFormatterTool.js',
    'features' => [],
    'seoTemplate' => 'default',
    'hasFeaturesSection' => true
  ],

  'sqlFormatter' => [
    'id' => 'sqlFormatter',
    'slug' => 'sql-formatter',
    'slugs' => [
      'en' => 'sql-formatter',
      'de' => 'sql-formatierer',
      'es' => 'formateador-sql',
      'pt' => 'formatador-sql',
      'fr' => 'formateur-sql',
      'it' => 'formattatore-sql'
    ],
    'category' => 'formatters',
    'icon' => 'bi-filetype-sql',
    'jsModule' => 'tools/codeFormatterTool.js',
    'module' => 'codeFormatterTool',
    'preset' => ['language' => 'sql', 'mode' => 'beautify'],
    'features' => ['sql-beautify', 'sql-minify', 'indentation'],
    'seoTemplate' => 'default',
    'hasFeaturesSection' => true
  ],

  'htmlFormatter' => [
    'id' => 'htmlFormatter',
    'slug' => 'html-formatter',
    'slugs' => [
      'en' => 'html-formatter',
      'de' => 'html-formatierer',
      'es' => 'formateador-html',
      'pt' => 'formatador-html',
      'fr' => 'formateur-html',
      'it' => 'formattatore-html'
    ],
    'category' => 'formatters',
    'icon' => 'bi-filetype-html',
    'jsModule' => 'tools/codeFormatterTool.js',
    'module' => 'codeFormatterTool',
    'preset' => ['language' => 'html', 'mode' => 'beautify'],
    'features' => ['html-beautify', 'html-minify', 'indentation'],
    'seoTemplate' => 'default',
    'hasFeaturesSection' => true
  ],

  'cssMinifier' => [
    'id' => 'cssMinifier',
    'slug' => 'css-minifier',
    'slugs' => [
      'en' => 'css-minifier',
      'de' => 'css-minifier',
      'es' => 'minificador-css',
      'pt' => 'minificador-css',
      'fr' => 'minificateur-css',
      'it' => 'minificatore-css'
    ],
    'category' => 'formatters',
    'icon' => 'bi-filetype-css',
    'jsModule' => 'tools/codeFormatterTool.js',
    'module' => 'codeFormatterTool',
    'preset' => ['language' => 'css', 'mode' => 'minify'],
    'features' => ['css-minify', 'css-beautify'],
    'seoTemplate' => 'default',
    'hasFeaturesSection' => true
  ],

  'jsMinifier' => [
    'id' => 'jsMinifier',
    'slug' => 'js-minifier',
    'slugs' => [
      'en' => 'js-minifier',
      'de' => 'js-minifier',
      'es' => 'minificador-js',
      'pt' => 'minificador-js',
      'fr' => 'minificateur-js',
      'it' => 'minificatore-js'
    ],
    'category' => 'formatters',
    'icon' => 'bi-filetype-js',
    'jsModule' => 'tools/codeFormatterTool.js',
    'module' => 'codeFormatterTool',
    'preset' => ['language' => 'javascript', 'mode' => 'minify'],
    'features' => ['js-minify-terser', 'js-beautify'],
    'seoTemplate' => 'default',
    'hasFeaturesSection' => true
  ],

  'pxToRemConverter' => [
    'id' => 'pxToRemConverter',
    'slug' => 'px-to-rem-converter',
    'slugs' => [
      'en' => 'px-to-rem-converter',
      'de' => 'px-zu-rem-konverter',
      'es' => 'conversor-px-a-rem',
      'pt' => 'conversor-px-para-rem',
      'fr' => 'convertisseur-px-vers-rem',
      'it' => 'convertitore-px-rem'
    ],
    'category' => 'converters',
    'icon' => 'bi-arrows-angle-expand',
    'jsModule' => 'tools/pxToRemConverterTool.js',
    'features' => ['live-calculation', 'conversion-tables', 'tailwind-support'],
    'seoTemplate' => 'default',
    'hasFeaturesSection' => true
  ],

  'dataConverterTool' => [
    'id' => 'dataConverterTool',
    'slug' => 'data-converter',
    'slugs' => [
      'en' => 'data-converter',
      'de' => 'daten-konverter',
      'es' => 'conversor-datos',
      'pt' => 'conversor-dados',
      'fr' => 'convertisseur-donnees',
      'it' => 'convertitore-dati'
    ],
    'category' => 'converters',
    'icon' => 'bi-arrow-left-right',
    'jsModule' => 'tools/dataConverterTool.js',
    'features' => ['bidirectional-conversion', 'multiple-formats', 'timestamp-conversion'],
    'seoTemplate' => 'default',
    'hasFeaturesSection' => true
  ],

  // Alias page: its own URL and text, but it runs another tool's script.
  // 'module' names the tool that script registers, 'preset' its starting state.
  // An alias with 'listed' => false stays out of the sidebar.
  'unixTimestampConverter' => [
    'id' => 'unixTimestampConverter',
    'slug' => 'unix-timestamp-converter',
    'slugs' => [
      'en' => 'unix-timestamp-converter',
      'de' => 'unix-timestamp-konverter',
      'es' => 'conversor-timestamp-unix',
      'pt' => 'conversor-timestamp-unix',
      'fr' => 'convertisseur-timestamp-unix',
      'it' => 'convertitore-timestamp-unix'
    ],
    'category' => 'converters',
    'icon' => 'bi-clock-history',
    'jsModule' => 'tools/dataConverterTool.js',
    'module' => 'dataConverterTool',
    'preset' => ['conversionType' => 'timestampToDate'],
    'features' => ['timestamp-to-date', 'date-to-timestamp', 'seconds-and-milliseconds', 'current-timestamp'],
    'seoTemplate' => 'default',
    'hasFeaturesSection' => true
  ],

  'csvToJsonConverter' => [
    'id' => 'csvToJsonConverter',
    'slug' => 'csv-to-json',
    'slugs' => [
      'en' => 'csv-to-json',
      'de' => 'csv-zu-json',
      'es' => 'csv-a-json',
      'pt' => 'csv-para-json',
      'fr' => 'csv-en-json',
      'it' => 'csv-in-json'
    ],
    'category' => 'converters',
    'icon' => 'bi-filetype-csv',
    'jsModule' => 'tools/dataConverterTool.js',
    'module' => 'dataConverterTool',
    'preset' => ['conversionType' => 'csvToJson'],
    'features' => ['csv-to-json', 'delimiter-options', 'header-row', 'json-to-csv'],
    'seoTemplate' => 'default',
    'hasFeaturesSection' => true
  ],

  'jsonYamlConverter' => [
    'id' => 'jsonYamlConverter',
    'slug' => 'json-yaml-converter',
    'slugs' => [
      'en' => 'json-yaml-converter',
      'de' => 'json-yaml-konverter',
      'es' => 'conversor-json-yaml',
      'pt' => 'conversor-json-yaml',
      'fr' => 'convertisseur-json-yaml',
      'it' => 'convertitore-json-yaml'
    ],
    'category' => 'converters',
    'icon' => 'bi-filetype-yml',
    'jsModule' => 'tools/dataConverterTool.js',
    'module' => 'dataConverterTool',
    'preset' => ['conversionType' => 'jsonToYaml'],
    'features' => ['json-to-yaml', 'yaml-to-json', 'indentation'],
    'seoTemplate' => 'default',
    'hasFeaturesSection' => true
  ],

  'xmlToJsonConverter' => [
    'id' => 'xmlToJsonConverter',
    'slug' => 'xml-to-json',
    'slugs' => [
      'en' => 'xml-to-json',
      'de' => 'xml-zu-json',
      'es' => 'xml-a-json',
      'pt' => 'xml-para-json',
      'fr' => 'xml-en-json',
      'it' => 'xml-in-json'
    ],
    'category' => 'converters',
    'icon' => 'bi-filetype-xml',
    'jsModule' => 'tools/dataConverterTool.js',
    'module' => 'dataConverterTool',
    'preset' => ['conversionType' => 'xmlToJson'],
    'features' => ['xml-to-json', 'attributes', 'json-to-xml'],
    'seoTemplate' => 'default',
    'hasFeaturesSection' => true
  ],

  'jwtDecoderTool' => [
    'id' => 'jwtDecoderTool',
    'slug' => 'jwt-decoder',
    'slugs' => [
      'en' => 'jwt-decoder',
      'de' => 'jwt-dekodierer',
      'es' => 'jwt-decoder',
      'pt' => 'jwt-decoder',
      'fr' => 'jwt-decoder',
      'it' => 'jwt-decoder'
    ],
    'category' => 'encoders',
    'icon' => 'bi-shield-lock',
    'jsModule' => 'tools/jwtDecoderTool.js',
    'features' => ['decode-jwt', 'verify-expiry', 'algorithm-detection'],
    'seoTemplate' => 'default',
    'hasFeaturesSection' => true
  ],

  'punycodeConverterTool' => [
    'id' => 'punycodeConverterTool',
    'slug' => 'punycode-converter',
    'slugs' => [
      'en' => 'punycode-converter',
      'de' => 'punycode-konverter',
      'es' => 'punycode-converter',
      'pt' => 'punycode-converter',
      'fr' => 'punycode-converter',
      'it' => 'punycode-converter'
    ],
    'category' => 'encoders',
    'icon' => 'bi-globe',
    'jsModule' => 'tools/punycodeConverterTool.js',
    'features' => ['idn-support', 'bidirectional', 'auto-detect'],
    'seoTemplate' => 'default',
    'hasFeaturesSection' => true
  ],

  'uuidGeneratorTool' => [
    'id' => 'uuidGeneratorTool',
    'slug' => 'uuid-generator',
    'slugs' => [
      'en' => 'uuid-generator',
      'de' => 'uuid-generator',
      'es' => 'generador-uuid',
      'pt' => 'gerador-uuid',
      'fr' => 'generateur-uuid',
      'it' => 'generatore-uuid'
    ],
    'category' => 'generators',
    'icon' => 'bi-fingerprint',
    'jsModule' => 'tools/uuidGeneratorTool.js',
    'features' => ['bulk-generation', 'uuid-v4', 'rfc-4122'],
    'seoTemplate' => 'default',
    'hasFeaturesSection' => true
  ],

  'passwordGeneratorTool' => [
    'id' => 'passwordGeneratorTool',
    'slug' => 'password-generator',
    'slugs' => [
      'en' => 'password-generator',
      'de' => 'passwort-generator',
      'es' => 'generador-contrasenas',
      'pt' => 'gerador-senhas',
      'fr' => 'generateur-mots-de-passe',
      'it' => 'generatore-password'
    ],
    'category' => 'generators',
    'icon' => 'bi-shield-lock',
    'jsModule' => 'tools/passwordGeneratorTool.js',
    'features' => ['random-password', 'passphrase', 'pattern-based', 'strength-meter'],
    'seoTemplate' => 'default',
    'hasFeaturesSection' => true
  ],

  'hashGeneratorTool' => [
    'id' => 'hashGeneratorTool',
    'slug' => 'hash-generator',
    'slugs' => [
      'en' => 'hash-generator',
      'de' => 'hash-generator',
      'es' => 'generador-hash',
      'pt' => 'gerador-hash',
      'fr' => 'generateur-hash',
      'it' => 'generatore-hash'
    ],
    'category' => 'generators',
    'icon' => 'bi-hash',
    'jsModule' => 'tools/hashGeneratorTool.js',
    'features' => ['multiple-algorithms', 'file-hashing'],
    'seoTemplate' => 'default',
    'hasFeaturesSection' => true
  ],

  'loremIpsumTool' => [
    'id' => 'loremIpsumTool',
    'slug' => 'lorem-ipsum',
    'slugs' => [
      'en' => 'lorem-ipsum',
      'de' => 'lorem-ipsum',
      'es' => 'lorem-ipsum',
      'pt' => 'lorem-ipsum',
      'fr' => 'lorem-ipsum',
      'it' => 'lorem-ipsum'
    ],
    'category' => 'generators',
    'icon' => 'bi-file-text',
    'jsModule' => 'tools/loremIpsumTool.js',
    'features' => ['paragraphs', 'words', 'sentences'],
    'seoTemplate' => 'default',
    'hasFeaturesSection' => true
  ],

  'qrCodeGeneratorTool' => [
    'id' => 'qrCodeGeneratorTool',
    'slug' => 'qr-code-generator',
    'slugs' => [
      'en' => 'qr-code-generator',
      'de' => 'qr-code-generator',
      'es' => 'generador-qr',
      'pt' => 'gerador-qr',
      'fr' => 'generateur-qr',
      'it' => 'generatore-qr'
    ],
    'category' => 'generators',
    'icon' => 'bi-qr-code',
    'jsModule' => 'tools/qrCodeGeneratorTool.js',
    'externalLibraries' => [
      [
        'url' => 'https://cdn.jsdelivr.net/npm/qrcode-generator@1.4.4/qrcode.min.js',
        'integrity' => 'sha384-lQXOAyZwHXE55JFyrOMB7nY2Wv+m5ZWNtJcHrd1rceRQXAYNLak8ukN5TjBTcIwz',
        'crossorigin' => 'anonymous'
      ]
    ],
    'features' => ['qr-generation', 'customizable', 'download-svg-png'],
    'seoTemplate' => 'default',
    'hasFeaturesSection' => true
  ],

  'stringEscaperTool' => [
    'id' => 'stringEscaperTool',
    'slug' => 'string-escaper',
    'slugs' => [
      'en' => 'string-escaper',
      'de' => 'string-maskierer',
      'es' => 'escapador-cadenas',
      'pt' => 'escapador-strings',
      'fr' => 'echappeur-chaines',
      'it' => 'escapatore-stringhe'
    ],
    'category' => 'stringtools',
    'icon' => 'bi-code-slash',
    'jsModule' => 'tools/stringEscaperTool.js',
    'features' => [],
    'seoTemplate' => 'default',
    'hasFeaturesSection' => true
  ],

  'characterReferenceTool' => [
    'id' => 'characterReferenceTool',
    'slug' => 'character-reference',
    'slugs' => [
      'en' => 'character-reference',
      'de' => 'zeichen-referenz',
      'es' => 'referencia-caracteres',
      'pt' => 'referencia-caracteres',
      'fr' => 'reference-caracteres',
      'it' => 'riferimento-caratteri'
    ],
    'category' => 'references',
    'icon' => 'bi-table',
    'jsModule' => 'tools/characterReferenceTool.js',
    'features' => ['search', 'categories', 'toggle-view', 'copy-codes'],
    'seoTemplate' => 'default',
    'hasFeaturesSection' => true,
    'hasAboutSection' => false
  ],

  'emojiReferenceTool' => [
    'id' => 'emojiReferenceTool',
    'slug' => 'emoji-reference',
    'slugs' => [
      'en' => 'emoji-reference',
      'de' => 'emoji-referenz',
      'es' => 'referencia-emojis',
      'pt' => 'referencia-emojis',
      'fr' => 'reference-emoji',
      'it' => 'riferimento-emoji'
    ],
    'category' => 'references',
    'icon' => 'bi-emoji-smile',
    'jsModule' => 'tools/emojiReferenceTool.js',
    'features' => ['search', 'categories', 'copy-emoji', 'copy-codes'],
    'seoTemplate' => 'default',
    'hasFeaturesSection' => true
  ],

  'regexTesterTool' => [
    'id' => 'regexTesterTool',
    'slug' => 'regex-tester',
    'slugs' => [
      'en' => 'regex-tester',
      'de' => 'regex-tester',
      'es' => 'testador-regex',
      'pt' => 'testador-regex',
      'fr' => 'testeur-regex',
      'it' => 'tester-regex'
    ],
    'category' => 'utilities',
    'icon' => 'bi-regex',
    'jsModule' => 'tools/regexTesterTool.js',
    'features' => ['live-testing', 'match-highlighting', 'group-extraction', 'multiple-flags'],
    'seoTemplate' => 'default',
    'hasFeaturesSection' => true
  ],

  'aspectRatioCalculator' => [
    'id' => 'aspectRatioCalculator',
    'slug' => 'aspect-ratio-calculator',
    'slugs' => [
      'en' => 'aspect-ratio-calculator',
      'de' => 'seitenverhaeltnis-rechner',
      'es' => 'calculadora-relacion-aspecto',
      'pt' => 'calculadora-proporcao-aspecto',
      'fr' => 'calculateur-ratio-aspect',
      'it' => 'calcolatore-rapporto-aspetto'
    ],
    'category' => 'converters',
    'icon' => 'bi-aspect-ratio',
    'jsModule' => 'tools/aspectRatioCalculatorTool.js',
    'features' => ['dimension-calculation', 'common-presets', 'css-padding-trick', 'responsive-design'],
    'seoTemplate' => 'default',
    'hasFeaturesSection' => true
  ],

  'sriGeneratorTool' => [
    'id' => 'sriGeneratorTool',
    'slug' => 'sri-generator',
    'slugs' => [
      'en' => 'sri-generator',
      'de' => 'sri-generator',
      'es' => 'generador-sri',
      'pt' => 'gerador-sri',
      'fr' => 'generateur-sri',
      'it' => 'generatore-sri'
    ],
    'category' => 'utilities',
    'icon' => 'bi-shield-check',
    'jsModule' => 'tools/sriGeneratorTool.js',
    'features' => ['sha256', 'sha384', 'sha512', 'url-fetch', 'file-upload', 'tag-generation'],
    'seoTemplate' => 'default',
    'hasFeaturesSection' => true
  ]
];
