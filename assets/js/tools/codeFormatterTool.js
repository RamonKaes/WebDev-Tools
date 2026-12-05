/**
 * Code Formatter & Beautifier Tool
 *
 * Format and beautify HTML, CSS, JavaScript, XML, and SQL code.
 * Supports both beautification and minification with configurable indentation.
 */

(function () {
  'use strict';

  if (typeof window.Tools === 'undefined') {
    console.warn('[codeFormatterTool] Tools registry not available.');
    return;
  }

  /**
   * Helper function for internationalization
   *
   * @param {string} key - Translation key
   * @param {object} params - Parameters for interpolation
   * @returns {string} - Translated string
   */
  function t(key, params) {
    if (window.i18n && typeof window.i18n.t === 'function') {
      return window.i18n.t(key, params);
    }
    return key.split('.').pop();
  }

  // Terser minifier lazy-loading
  let terserLoaded = false;
  let terserLoadPromise = null;

  /**
   * Load Terser library from CDN (lazy-loaded on first minify)
   * @returns {Promise<boolean>} - True if loaded successfully
   */
  function loadTerser() {
    if (terserLoaded) return Promise.resolve(true);
    if (terserLoadPromise) return terserLoadPromise;

    terserLoadPromise = new Promise((resolve) => {
      const script = document.createElement('script');
      script.src = 'https://cdn.jsdelivr.net/npm/terser@5.31.0/dist/bundle.min.js';
      script.integrity = 'sha384-Be6gQ8oRB6kvVWiyo9hE8EhvDDgFKZlw6eWFcDjnoN0SvHE2gQHRgDENlZG1v7dX';
      script.crossOrigin = 'anonymous';
      script.async = true;
      script.onload = () => { terserLoaded = true; resolve(true); };
      script.onerror = () => {
        console.error('[codeFormatterTool] Failed to load Terser.');
        terserLoadPromise = null;
        resolve(false);
      };
      document.head.appendChild(script);
    });

    return terserLoadPromise;
  }

  const formatters = {
    html: {
      /**
       * Beautify HTML code with proper indentation
       *
       * @param {string} code - HTML code to format
       * @param {string} indent - Indentation string (spaces or tab)
       * @returns {string} - Formatted HTML
       */
      beautify: (code, indent = '  ') => {
        const voidElements = new Set([
          'area', 'base', 'br', 'col', 'embed', 'hr', 'img', 'input',
          'link', 'meta', 'param', 'source', 'track', 'wbr'
        ]);

        let formatted = '';
        let indentLevel = 0;
        const lines = code.split(/>\s*</);

        lines.forEach((line, index) => {
          if (index > 0) line = '<' + line;
          if (index < lines.length - 1) line = line + '>';

          const tagName = (line.match(/^<\/?([a-zA-Z][a-zA-Z0-9-]*)/i) || [])[1]?.toLowerCase();
          const isVoid = voidElements.has(tagName);
          const isClosingTag = /^<\//.test(line);
          const isSelfClosing = /\/>$/.test(line);
          // Complete inline element: <tag>content</tag> within a single token
          const isCompleteElement = !isClosingTag && tagName &&
            new RegExp(`</${tagName}>$`, 'i').test(line);

          if (isClosingTag) {
            indentLevel = Math.max(0, indentLevel - 1);
          }

          if (line.trim()) {
            formatted += indent.repeat(indentLevel) + line.trim() + '\n';
          }

          if (!isClosingTag && !isSelfClosing && !isVoid && !isCompleteElement &&
              /^<[^!?]/.test(line)) {
            indentLevel++;
          }
        });

        return formatted.trim();
      },
      /**
       * Minify HTML code by removing comments and whitespace
       *
       * @param {string} code - HTML code to minify
       * @returns {string} - Minified HTML
       */
      minify: (code) => {
        return code
          .replace(/<!--[\s\S]*?-->/g, '')
          .replace(/\s+/g, ' ')
          .replace(/>\s+</g, '><')
          .trim();
      }
    },

    css: {
      /**
       * Beautify CSS code with proper indentation
       *
       * @param {string} code - CSS code to format
       * @param {string} indent - Indentation string (spaces or tab)
       * @returns {string} - Formatted CSS
       */
      beautify: (code, indent = '  ') => {
        let formatted = code
          .replace(/\s+/g, ' ')
          .replace(/\s*{\s*/g, ' {\n')
          .replace(/\s*}\s*/g, '\n}\n')
          .replace(/\s*;\s*/g, ';\n')
          .replace(/,\s*/g, ', ');

        const lines = formatted.split('\n');
        let indentLevel = 0;
        formatted = '';

        lines.forEach(line => {
          line = line.trim();
          if (!line) return;

          if (line === '}') {
            indentLevel = Math.max(0, indentLevel - 1);
          }

          formatted += indent.repeat(indentLevel) + line + '\n';

          if (line.endsWith('{')) {
            indentLevel++;
          }
        });

        return formatted.trim();
      },
      /**
       * Minify CSS code by removing comments and whitespace
       *
       * @param {string} code - CSS code to minify
       * @returns {string} - Minified CSS
       */
      minify: (code) => {
        // Comments, quoted strings and the CSS between them are read in order.
        // Strings are copied unchanged, so content: "a: b" keeps its spaces;
        // only the CSS outside them is compacted.
        const compact = (css) => css
          .replace(/\s+/g, ' ')
          .replace(/\s*([{};,>~])\s*/g, '$1')
          .replace(/([:(])\s+/g, '$1')
          .replace(/\s+\)/g, ')')
          // "color : red" -> "color:red", but only in declarations: in a
          // selector, "a :hover" (descendant) differs from "a:hover"
          .replace(/([{;][-\w]+) :(?=[^{}]*[;}])/g, '$1:');
        const tokens = code.match(/\/\*[\s\S]*?(?:\*\/|$)|"(?:[^"\\]|\\.)*"|'(?:[^'\\]|\\.)*'|[^"'/]+|["'/]/g) || [];
        let out = '';
        let css = '';
        for (const token of tokens) {
          if (token.startsWith('/*')) {
            css += ' ';
          } else if (token.length > 1 && (token[0] === '"' || token[0] === "'")) {
            out += compact(css) + token;
            css = '';
          } else {
            css += token;
          }
        }
        out += compact(css);
        // The last declaration in a block needs no semicolon
        return out.replace(/;}/g, '}').trim();
      }
    },

    javascript: {
      /**
       * Beautify JavaScript code with proper indentation
       *
       * Basic formatter - handles strings, comments, and braces.
       *
       * @param {string} code - JavaScript code to format
       * @param {string} indent - Indentation string (spaces or tab)
       * @returns {string} - Formatted JavaScript
       */
      beautify: (code, indent = '  ') => {
        let formatted = '';
        let indentLevel = 0;
        let inString = false;
        let stringChar = '';
        let inComment = false;

        for (let i = 0; i < code.length; i++) {
          const char = code[i];
          const nextChar = code[i + 1];
          const prevChar = code[i - 1];

          if ((char === '"' || char === "'" || char === '`') && prevChar !== '\\') {
            if (!inString) {
              inString = true;
              stringChar = char;
            } else if (char === stringChar) {
              inString = false;
              stringChar = '';
            }
          }

          if (!inString && char === '/' && nextChar === '/') {
            inComment = true;
          }
          if (inComment && char === '\n') {
            inComment = false;
          }

          if (inString || inComment) {
            formatted += char;
            continue;
          }

          if (char === '{') {
            formatted += ' {\n';
            indentLevel++;
            while (code[i + 1] === ' ' || code[i + 1] === '\n') i++;
            formatted += indent.repeat(indentLevel);
          } else if (char === '}') {
            indentLevel = Math.max(0, indentLevel - 1);
            formatted = formatted.trimEnd();
            formatted += '\n' + indent.repeat(indentLevel) + '}';
            if (nextChar && nextChar !== ';' && nextChar !== ',' && nextChar !== ')') {
              formatted += '\n' + indent.repeat(indentLevel);
            }
          } else if (char === ';') {
            formatted += ';\n' + indent.repeat(indentLevel);
            while (code[i + 1] === ' ' || code[i + 1] === '\n') i++;
          } else if (char === '\n') {
            if (formatted.slice(-1) !== '\n') {
              formatted += '\n' + indent.repeat(indentLevel);
            }
          } else if (char === ' ' && formatted.slice(-1) === ' ') {
            continue;
          } else {
            formatted += char;
          }
        }

        return formatted
          .split('\n')
          .map(line => line.trimEnd())
          .join('\n')
          .replace(/\n{3,}/g, '\n\n')
          .trim();
      },
      /**
       * Minify JavaScript code using Terser library
       *
       * @param {string} code - JavaScript code to minify
       * @returns {Promise<string>} - Minified JavaScript
       */
      minify: async (code) => {
        // Load Terser library on first use
        const loaded = await loadTerser();
        if (!loaded || typeof Terser === 'undefined') {
          throw new Error(t('tools.codeFormatterTool.errorTerserLoad'));
        }

        try {
          const result = await Terser.minify(code, {
            compress: {
              dead_code: true,
              drop_console: false,
              drop_debugger: false,
              keep_classnames: false,
              keep_fnames: false,
            },
            mangle: false, // Don't mangle names for readability
            format: {
              comments: false,
            }
          });

          if (result.error) {
            throw result.error;
          }

          return result.code;
        } catch (error) {
          console.error('[codeFormatterTool] Terser minify error:', error);
          throw new Error(t('tools.codeFormatterTool.errorMinifyDetail', { message: error.message }));
        }
      }
    },

    xml: {
      /**
       * Beautify XML code (uses HTML formatter)
       *
       * @param {string} code - XML code to format
       * @param {string} indent - Indentation string
       * @returns {string} - Formatted XML
       */
      beautify: (code, indent = '  ') => {
        return formatters.html.beautify(code, indent);
      },
      /**
       * Minify XML code (uses HTML minifier)
       *
       * @param {string} code - XML code to minify
       * @returns {string} - Minified XML
       */
      minify: (code) => {
        return formatters.html.minify(code);
      }
    },

    sql: {
      /**
       * Beautify SQL code with proper formatting
       *
       * @param {string} code - SQL code to format
       * @param {string} indent - Indentation string
       * @returns {string} - Formatted SQL
       */
      beautify: (code, indent = '  ') => {
        return formatSql(code, indent);
      },
      /**
       * Minify SQL code by removing comments and whitespace
       *
       * Works on the tokens of the beautifier, so quoted strings and
       * identifiers keep their content: '--', '/*' and repeated spaces inside
       * them are not touched.
       *
       * @param {string} code - SQL code to minify
       * @returns {string} - Minified SQL
       */
      minify: (code) => {
        let out = '';
        let separate = false;
        for (const token of tokenizeSql(code)) {
          if (token.type === 'lineComment' || token.type === 'blockComment') {
            // A removed comment still separates the tokens around it
            separate = true;
            continue;
          }
          if (out && (token.spaceBefore || separate)) out += ' ';
          out += token.value;
          separate = false;
        }
        return out;
      }
    }
  };

  // ─── SQL beautifier ────────────────────────────────────────────────────────

  /** Clauses that start a new line at block level with their content indented below */
  const SQL_CLAUSES = [
    'SELECT DISTINCT', 'SELECT', 'FROM', 'WHERE', 'GROUP BY', 'ORDER BY', 'HAVING',
    'LIMIT', 'OFFSET', 'INSERT INTO', 'VALUES', 'UPDATE', 'SET', 'DELETE FROM', 'DELETE',
    'UNION ALL', 'UNION', 'EXCEPT', 'INTERSECT', 'RETURNING', 'WITH',
    'CREATE TABLE', 'ALTER TABLE', 'DROP TABLE', 'CREATE INDEX', 'DROP INDEX'
  ];

  /** Joins start a new line inside the FROM block */
  const SQL_JOINS = [
    'LEFT OUTER JOIN', 'RIGHT OUTER JOIN', 'FULL OUTER JOIN', 'LEFT JOIN', 'RIGHT JOIN',
    'INNER JOIN', 'FULL JOIN', 'CROSS JOIN', 'NATURAL JOIN', 'JOIN'
  ];

  /** Conditions continue on their own line inside WHERE / ON / HAVING */
  const SQL_CONJUNCTIONS = ['AND', 'OR'];

  /** Everything else that is only upper-cased */
  const SQL_KEYWORDS = new Set([
    'AS', 'ON', 'IN', 'NOT', 'NULL', 'IS', 'LIKE', 'ILIKE', 'BETWEEN', 'EXISTS', 'DISTINCT',
    'CASE', 'WHEN', 'THEN', 'ELSE', 'END', 'ASC', 'DESC', 'USING', 'INTO', 'TABLE', 'INDEX',
    'DATABASE', 'PRIMARY', 'KEY', 'DEFAULT', 'UNIQUE', 'REFERENCES', 'ALL', 'ANY', 'SOME',
    'TRUE', 'FALSE', 'IF', 'COALESCE', 'CAST', 'COUNT', 'SUM', 'AVG', 'MAX', 'MIN', 'NULLS',
    'FIRST', 'LAST', 'CONSTRAINT', 'FOREIGN', 'CHECK', 'VARCHAR', 'INT', 'INTEGER', 'TEXT',
    'BOOLEAN', 'DATE', 'TIMESTAMP', 'DECIMAL', 'FLOAT', 'BIGINT', 'SERIAL', 'TOP', 'FETCH', 'ONLY', 'ROWS'
  ]);

  const SQL_PHRASES = [...SQL_CLAUSES, ...SQL_JOINS].map(p => p.split(' '));

  /**
   * Split SQL into tokens, keeping strings and comments intact
   *
   * @param {string} code - SQL source
   * @returns {Array<{type: string, value: string}>} - Tokens
   */
  function tokenizeSql(code) {
    const tokens = [];
    const pattern = /\s+|--[^\n]*|\/\*[\s\S]*?\*\/|'(?:[^'\\]|\\.|'')*'|"(?:[^"\\]|\\.)*"|`[^`]*`|[A-Za-z_][\w$.]*|\d+(?:\.\d+)?|<>|!=|<=|>=|::|\|\||[(),;]|[^\s\w]/g;
    let m;
    let spaceBefore = false;
    while ((m = pattern.exec(code)) !== null) {
      const value = m[0];
      if (/^\s+$/.test(value)) {
        spaceBefore = true;
        continue;
      }
      let type = 'op';
      if (value.startsWith('--')) type = 'lineComment';
      else if (value.startsWith('/*')) type = 'blockComment';
      else if (/^['"`]/.test(value)) type = 'string';
      else if (/^[A-Za-z_]/.test(value)) type = 'word';
      else if (/^\d/.test(value)) type = 'number';
      else if ('(),;'.includes(value)) type = value;
      tokens.push({ type, value, spaceBefore });
      spaceBefore = false;
    }
    return tokens;
  }

  /**
   * Format SQL in the common "clause per line" style
   *
   * SELECT
   *     u.id,
   *     COUNT(o.id) AS orders
   * FROM
   *     users u
   *     LEFT JOIN orders o ON o.user_id = u.id
   * WHERE
   *     u.active = 1
   *     AND u.name LIKE '%a%'
   *
   * Sub-selects are indented one block deeper; function calls, IN lists and
   * arithmetic stay on one line.
   *
   * @param {string} code - SQL source
   * @param {string} indent - Indentation unit
   * @returns {string} - Formatted SQL
   */
  function formatSql(code, indent) {
    const tokens = tokenizeSql(code);
    const lines = [];
    let line = '';
    let block = 0;          // sub-select nesting
    let parens = 0;         // open parentheses inside the current block (function calls, IN lists)
    const blockParens = []; // paren depth at which each sub-select was opened
    let inClause = false;   // true once a clause keyword has been written for this block
    let prev = null;

    // Each nesting level uses two indents: one for the clause keyword, one for its content
    const clauseLevel = () => block * 2;
    const contentLevel = () => block * 2 + 1;
    const pad = (n) => indent.repeat(n);
    const flush = () => {
      if (line.trim()) lines.push(line.replace(/\s+$/, ''));
      line = '';
    };
    const newLine = (level) => {
      flush();
      line = pad(level);
    };
    const append = (text) => {
      if (line === '' || /[\s(]$/.test(line) || line.trim() === '') {
        line += text;
      } else {
        line += ' ' + text;
      }
    };

    /** Try to match a multi-word keyword phrase at position i */
    const matchPhrase = (i) => {
      for (const phrase of SQL_PHRASES) {
        let ok = true;
        for (let k = 0; k < phrase.length; k++) {
          const tok = tokens[i + k];
          if (!tok || tok.type !== 'word' || tok.value.toUpperCase() !== phrase[k]) { ok = false; break; }
        }
        if (ok) return phrase;
      }
      return null;
    };

    for (let i = 0; i < tokens.length; i++) {
      const tok = tokens[i];
      const upper = tok.type === 'word' ? tok.value.toUpperCase() : null;

      if (tok.type === 'lineComment') {
        append(tok.value);
        newLine(inClause ? contentLevel() : clauseLevel());
        prev = tok;
        continue;
      }

      if (tok.type === 'blockComment' || tok.type === 'string' || tok.type === 'number') {
        append(tok.value);
        prev = tok;
        continue;
      }

      if (tok.type === 'word') {
        const phrase = parens === 0 ? matchPhrase(i) : null;
        if (phrase) {
          const text = phrase.join(' ');
          if (SQL_JOINS.includes(text)) {
            newLine(contentLevel());
            append(text);
          } else {
            newLine(clauseLevel());
            append(text);
            newLine(contentLevel());
            inClause = true;
          }
          i += phrase.length - 1;
          prev = { type: 'keyword', value: text };
          continue;
        }

        if (parens === 0 && SQL_CONJUNCTIONS.includes(upper)) {
          newLine(contentLevel());
          append(upper);
          prev = { type: 'keyword', value: upper };
          continue;
        }

        // Inside parentheses keywords are still upper-cased but never break lines
        append(SQL_KEYWORDS.has(upper) || SQL_CONJUNCTIONS.includes(upper) || matchPhrase(i) ? upper : tok.value);
        prev = tok;
        continue;
      }

      if (tok.type === '(') {
        const next = tokens[i + 1];
        const isSubquery = next && next.type === 'word' && (next.value.toUpperCase() === 'SELECT' || next.value.toUpperCase() === 'WITH');
        // Keep "COUNT(" and "t (" as written: a parenthesis glued to a word in
        // the source stays glued (function call), one after a space keeps it.
        if (prev && prev.type === 'word' && !tok.spaceBefore) {
          line += '(';
        } else {
          append('(');
        }
        if (isSubquery) {
          blockParens.push(parens);
          parens = 0;
          block++;
          inClause = false;
        } else {
          parens++;
        }
        prev = tok;
        continue;
      }

      if (tok.type === ')') {
        if (parens === 0 && block > 0) {
          block--;
          parens = blockParens.pop() || 0;
          inClause = true;
          newLine(contentLevel());
          line += ')';
        } else {
          parens = Math.max(0, parens - 1);
          line += ')';
        }
        prev = tok;
        continue;
      }

      if (tok.type === ',') {
        line += ',';
        if (parens === 0) {
          newLine(contentLevel());
        }
        prev = tok;
        continue;
      }

      if (tok.type === ';') {
        line += ';';
        flush();
        lines.push('');
        block = 0;
        parens = 0;
        blockParens.length = 0;
        inClause = false;
        prev = tok;
        continue;
      }

      // Operators and anything else
      append(tok.value);
      prev = tok;
    }

    flush();
    return lines.join('\n').replace(/\n{3,}/g, '\n\n').trim();
  }

  window.Tools.register('codeFormatterTool', {
    init: function () {
      // no-op
    },

    /**
     * @param {HTMLElement} container - Container element to render the tool
     * @param {Object} [options] - Options from the tool loader
     * @param {Object} [options.preset] - Starting state of an alias page, e.g. { language: 'sql', mode: 'beautify' }
     */
    open: function (container, options = {}) {
      const t = (key, params) => {
        if (window.i18n && typeof window.i18n.t === 'function') {
          return window.i18n.t(key, params);
        }
        return key.split('.').pop();
      };

      container.innerHTML = `
      <div class="row g-3" id="mainRow">
        <!-- Configuration Card -->
        <div class="col-12">
          <div class="card">
            <div class="card-body">
              <div class="row g-3">
                <div class="col-md-3 col-lg-2">
                  <label for="codeLanguage" class="form-label fw-bold">
                    <i class="bi bi-code-slash me-2"></i>${t('tools.codeFormatterTool.formatLabel')}
                  </label>
                  <select class="form-select form-select-sm" id="codeLanguage">
                    <option value="html">${t('tools.codeFormatterTool.html')}</option>
                    <option value="css">${t('tools.codeFormatterTool.css')}</option>
                    <option value="javascript">${t('tools.codeFormatterTool.javascript')}</option>
                    <option value="xml">${t('tools.codeFormatterTool.xml')}</option>
                    <option value="sql">${t('tools.codeFormatterTool.sql')}</option>
                  </select>
                </div>
                <div class="col-md-3 col-lg-2">
                  <label for="indentType" class="form-label fw-bold">
                    <i class="bi bi-text-indent-left me-2"></i>${t('tools.codeFormatterTool.indentLabel')}
                  </label>
                  <select class="form-select form-select-sm" id="indentType">
                    <option value="2">${t('tools.codeFormatterTool.indent2')}</option>
                    <option value="4" selected>${t('tools.codeFormatterTool.indent4')}</option>
                    <option value="tab">${t('tools.codeFormatterTool.indentTab')}</option>
                  </select>
                </div>
                <div class="col-md-4 col-lg-4">
                  <label class="form-label fw-bold">
                    <i class="bi bi-sliders me-2"></i>${t('common.mode')}
                  </label>
                  <div class="btn-group btn-group-sm w-100" role="group">
                    <input type="radio" class="btn-check" name="mode" id="modeBeautify" checked>
                    <label class="btn btn-outline-primary d-inline-flex align-items-center" for="modeBeautify"><i class="bi bi-stars me-1"></i>${t('tools.codeFormatterTool.beautifyBtn')}</label>

                    <input type="radio" class="btn-check" name="mode" id="modeMinify">
                    <label class="btn btn-outline-primary d-inline-flex align-items-center" for="modeMinify"><i class="bi bi-file-earmark-zip me-1"></i>${t('tools.codeFormatterTool.minifyBtn')}</label>
                  </div>
                  <div id="minifyInfo" class="alert alert-info mt-2 mb-0 py-1 px-2 small d-none">
                    <i class="bi bi-info-circle me-1"></i>
                    <span id="minifyInfoText">${t('tools.codeFormatterTool.loadingTerser')}</span>
                  </div>
                </div>
                <div class="col-md-2 col-lg-4">
                  <label class="form-label fw-bold d-block">
                    <i class="bi bi-gear me-2"></i>${t('common.auto')}
                  </label>
                  <div class="form-check form-switch">
                    <input class="form-check-input" type="checkbox" id="autoFormat">
                    <label class="form-check-label" for="autoFormat">
                      ${t('tools.codeFormatterTool.autoFormat')}
                    </label>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>

        <!-- Input/Output with Toggle Button -->
        <div class="col-12 position-relative" id="inputOutputWrapper">
          <div class="row g-3">
            <div class="col-12 col-lg-6">
              <div class="card h-100">
                <div class="card-body">
                  <p class="h6 fw-semibold card-title mb-3"><i class="bi bi-pencil me-2"></i>${t('tools.codeFormatterTool.input_title')}</p>

                  <textarea class="form-control font-monospace mb-3" id="inputCode" rows="20" placeholder="${t('tools.codeFormatterTool.inputPlaceholder')}"></textarea>

                  <div class="d-flex flex-wrap gap-2">
                    <button class="btn btn-sm btn-primary d-inline-flex align-items-center" id="formatBtn"><i class="bi bi-arrow-right me-2"></i>${t('tools.codeFormatterTool.processBtn')}</button>
                    <button class="btn btn-sm btn-outline-secondary d-inline-flex align-items-center" id="clearBtn"><i class="bi bi-trash me-2"></i>${t('common.clear')}</button>
                    <button class="btn btn-sm btn-outline-secondary d-inline-flex align-items-center" id="loadSampleBtn"><i class="bi bi-file-earmark me-2"></i>${t('common.load_sample')}</button>
                  </div>
                </div>
              </div>
            </div>

            <div class="col-12 col-lg-6">
              <div class="card h-100">
                <div class="card-body">
                  <p class="h6 fw-semibold card-title mb-3"><i class="bi bi-code-square me-2"></i>${t('tools.codeFormatterTool.output_title')}</p>

                  <textarea class="form-control bg-body-secondary font-monospace mb-3" id="outputCode" rows="20" readonly placeholder="${t('tools.codeFormatterTool.outputPlaceholder')}"></textarea>

                  <div class="d-flex align-items-center gap-2 flex-wrap">
                    <small class="text-muted me-auto" id="outputInfo"></small>
                    <button class="btn btn-sm btn-outline-secondary d-inline-flex align-items-center" id="copyBtn"><i class="bi bi-clipboard me-2"></i>${t('common.copy')}</button>
                    <button class="btn btn-sm btn-outline-secondary d-inline-flex align-items-center" id="downloadBtn"><i class="bi bi-download me-2"></i>${t('common.download')}</button>
                  </div>
                </div>
              </div>
            </div>
          </div>

          <!-- Floating Toggle Button -->
          <button class="btn btn-secondary btn-layout-toggle d-none d-lg-flex align-items-center justify-content-center position-absolute top-50 start-50 translate-middle shadow"
                  id="toggleLayoutBtn"
                  title="${t('common.layout_stacked')}">
            <i class="bi bi-view-stacked"></i>
          </button>
        </div>
      </div>
      `;

      // DOM elements
      const inputCode = document.getElementById('inputCode');
      const outputCode = document.getElementById('outputCode');
      const languageSelect = document.getElementById('codeLanguage');
      const indentSelect = document.getElementById('indentType');
      const modeBeautify = document.getElementById('modeBeautify');
      const modeMinify = document.getElementById('modeMinify');
      const formatBtn = document.getElementById('formatBtn');
      const clearBtn = document.getElementById('clearBtn');
      const loadSampleBtn = document.getElementById('loadSampleBtn');
      const copyBtn = document.getElementById('copyBtn');
      const downloadBtn = document.getElementById('downloadBtn');
      const autoFormat = document.getElementById('autoFormat');
      const outputInfo = document.getElementById('outputInfo');

      const toggleLayoutBtn = container.querySelector('#toggleLayoutBtn');
      const wrapper = container.querySelector('#inputOutputWrapper');

      if (toggleLayoutBtn && wrapper) {
        toggleLayoutBtn.addEventListener('click', () => {
          const columns = wrapper.querySelectorAll('.row > .col-12');
          const isSideBySide = columns[0].classList.contains('col-lg-6');

          if (isSideBySide) {
            // Switch to stacked
            columns.forEach(col => col.classList.remove('col-lg-6'));
            toggleLayoutBtn.innerHTML = `<i class="bi bi-layout-split"></i>`;
            toggleLayoutBtn.title = t('common.layout_side_by_side');
            toggleLayoutBtn.classList.remove('top-50', 'start-50', 'translate-middle');
            toggleLayoutBtn.classList.add('top-0', 'end-0', 'btn-layout-toggle-stacked');
          } else {
            // Switch to side by side
            columns.forEach(col => col.classList.add('col-lg-6'));
            toggleLayoutBtn.innerHTML = `<i class="bi bi-view-stacked"></i>`;
            toggleLayoutBtn.title = t('common.layout_stacked');
            toggleLayoutBtn.classList.remove('top-0', 'end-0', 'btn-layout-toggle-stacked');
            toggleLayoutBtn.classList.add('top-50', 'start-50', 'translate-middle');
          }
        });
      }

      /**
       * Get indent string based on user selection
       *
       * @returns {string} - Indent string (spaces or tab)
       */
      const getIndent = () => {
        const type = indentSelect.value;
        if (type === 'tab') return '\t';
        return ' '.repeat(parseInt(type));
      };

      /**
       * Format code based on selected language and mode
       */
      const formatCode = async () => {
        const code = inputCode.value.trim();
        if (!code) {
          outputCode.value = '';
          outputInfo.textContent = '';
          return;
        }

        const language = languageSelect.value;
        const isBeautify = modeBeautify.checked;
        const indent = getIndent();

        // Show loading indicator for minify with JavaScript
        const minifyInfo = document.getElementById('minifyInfo');
        const minifyInfoText = document.getElementById('minifyInfoText');
        
        if (!isBeautify && language === 'javascript') {
          minifyInfo.classList.remove('d-none');
          minifyInfoText.textContent = t('tools.codeFormatterTool.loadingTerser');
        }

        try {
          let result;
          if (isBeautify) {
            result = formatters[language].beautify(code, indent);
          } else {
            result = await formatters[language].minify(code);
          }

          outputCode.value = result;

          // Update stats
          const lines = result.split('\n').length;
          const chars = result.length;
          outputInfo.textContent = `${lines} ${t('tools.codeFormatterTool.lines')}, ${chars} ${t('tools.codeFormatterTool.characters')}`;
          
          // Show success message for JS minify
          if (!isBeautify && language === 'javascript') {
            minifyInfoText.innerHTML = '<i class="bi bi-check-circle me-1"></i>' + t('tools.codeFormatterTool.minifiedWithTerser');
            setTimeout(() => minifyInfo.classList.add('d-none'), 3000);
          }
        } catch (error) {
          console.error('Format error:', error);
          outputCode.value = '';
          const errorMsg = isBeautify
            ? t('tools.codeFormatterTool.errorFormat')
            : t('tools.codeFormatterTool.errorMinify');
          outputInfo.textContent = `${errorMsg}: ${error.message}`;
          
          // Show error for JS minify
          if (!isBeautify && language === 'javascript') {
            minifyInfo.classList.remove('alert-info');
            minifyInfo.classList.add('alert-danger');
            minifyInfoText.innerHTML = '<i class="bi bi-exclamation-triangle me-1"></i>';
            minifyInfoText.appendChild(document.createTextNode(error.message));
          }
        }
      };

      /**
       * Update button text based on current mode
       */
      const updateButtonText = () => {
        const isBeautify = modeBeautify.checked;
        const text = isBeautify
          ? t('tools.codeFormatterTool.beautifyBtn')
          : t('tools.codeFormatterTool.minifyBtn');
        formatBtn.innerHTML = `<i class="bi bi-arrow-right me-2"></i>${text}`;
      };

      // Event listeners
      formatBtn.addEventListener('click', formatCode);
      clearBtn.addEventListener('click', () => {
        inputCode.value = '';
        outputCode.value = '';
        outputInfo.textContent = '';
      });

      loadSampleBtn.addEventListener('click', () => {
        const lang = languageSelect.value;
        const samples = {
          javascript: 'function greet(name){console.log("Hello, "+name+"!");}const user={name:"John",age:30,hobbies:["coding","reading"]};greet(user.name);',
          html: '<!DOCTYPE html><html><head><title>Example</title></head><body><div class="container"><h1>Hello World</h1><p>This is a sample.</p></div></body></html>',
          css: 'body{margin:0;padding:0;font-family:Arial,sans-serif;}.container{max-width:1200px;margin:0 auto;padding:20px;}h1{color:#333;font-size:2rem;}',
          xml: '<?xml version="1.0"?><root><item id="1"><name>Example</name><value>42</value></item><item id="2"><name>Sample</name><value>99</value></item></root>',
          sql: 'SELECT id,name,email FROM users WHERE active=1 AND created_at>\'2024-01-01\' ORDER BY name LIMIT 10'
        };
        inputCode.value = samples[lang] || samples.javascript;
        if (autoFormat.checked) {
          formatCode();
        }
      });

      modeBeautify.addEventListener('change', updateButtonText);
      modeMinify.addEventListener('change', updateButtonText);

      // Auto-format
      let autoFormatTimeout;
      const handleAutoFormat = () => {
        if (autoFormat.checked) {
          clearTimeout(autoFormatTimeout);
          autoFormatTimeout = setTimeout(formatCode, 500);
        }
      };

      inputCode.addEventListener('input', handleAutoFormat);
      languageSelect.addEventListener('change', handleAutoFormat);
      indentSelect.addEventListener('change', handleAutoFormat);
      modeBeautify.addEventListener('change', handleAutoFormat);
      modeMinify.addEventListener('change', handleAutoFormat);

      // Alias pages (e.g. SQL formatter, CSS minifier) start in their own language
      // and mode; the controls stay, so everything else remains one click away
      const preset = options?.preset || {};
      if (preset.language && Array.from(languageSelect.options).some(option => option.value === preset.language)) {
        languageSelect.value = preset.language;
      }
      if (preset.mode === 'minify' || preset.mode === 'beautify') {
        (preset.mode === 'minify' ? modeMinify : modeBeautify).checked = true;
        updateButtonText();
      }

      // Copy to clipboard
      copyBtn.addEventListener('click', () => {
        if (!outputCode.value) return;

        if (window.ClipboardUtils && typeof window.ClipboardUtils.copyToClipboard === 'function') {
          window.ClipboardUtils.copyToClipboard(outputCode.value, copyBtn);
        } else {
          navigator.clipboard.writeText(outputCode.value).then(() => {
            const originalText = copyBtn.innerHTML;
            copyBtn.innerHTML = '<i class="bi bi-check me-2"></i>' + t('common.copied');
            setTimeout(() => {
              copyBtn.innerHTML = originalText;
            }, 2000);
          }).catch(() => {
            outputCode.select();
            outputCode.setSelectionRange(0, 99999);
          });
        }
      });

      // Download
      downloadBtn.addEventListener('click', () => {
        if (!outputCode.value) return;

        const language = languageSelect.value;
        const extensions = {
          html: 'html',
          css: 'css',
          javascript: 'js',
          xml: 'xml',
          sql: 'sql'
        };
        const ext = extensions[language] || 'txt';
        const mode = modeBeautify.checked ? 'beautified' : 'minified';
        const filename = `code-${mode}.${ext}`;

        if (window.DownloadUtils && typeof window.DownloadUtils.downloadText === 'function') {
          window.DownloadUtils.downloadText(outputCode.value, filename);
        } else {
          const blob = new Blob([outputCode.value], { type: 'text/plain' });
          const url = URL.createObjectURL(blob);
          const a = document.createElement('a');
          a.href = url;
          a.download = filename;
          a.click();
          URL.revokeObjectURL(url);
        }
      });
    }
  });

})();
