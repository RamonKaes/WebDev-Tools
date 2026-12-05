'use strict';

/**
 * Unit tests for codeFormatterTool.js
 *
 * Tests cover: HTML/CSS/JS/XML/SQL beautify & minify, void-element indentation,
 * UI interactions (format, clear, load sample, auto-format), and JS-minify via
 * a mocked Terser.
 */

const path = require('path');

let tool = null;

// ─── Global mock setup ────────────────────────────────────────────────────────

beforeAll(() => {
  global.Tools = {
    _tools: {},
    register: (name, toolObj) => { global.Tools._tools[name] = toolObj; },
    open: jest.fn(),
  };

  global.i18n = { t: (key) => key };

  global.ClipboardUtils = { copyToClipboard: jest.fn().mockResolvedValue(true) };
  global.DownloadUtils  = { downloadText: jest.fn() };

  Object.defineProperty(global.navigator, 'clipboard', {
    value: { writeText: jest.fn().mockResolvedValue(undefined) },
    configurable: true,
  });

  require(path.join(__dirname, '../../assets/js/tools/codeFormatterTool.js'));
  tool = global.Tools._tools.codeFormatterTool;
});

// ─── Helpers ──────────────────────────────────────────────────────────────────

function openTool() {
  const container = document.createElement('div');
  document.body.appendChild(container);
  tool.open(container);
  return container;
}

function cleanup(container) {
  document.body.removeChild(container);
}

function setLanguage(container, lang) {
  const sel = container.querySelector('#codeLanguage');
  sel.value = lang;
  sel.dispatchEvent(new Event('change'));
}

function setMode(container, mode) {
  const radio = container.querySelector(mode === 'minify' ? '#modeMinify' : '#modeBeautify');
  radio.checked = true;
  radio.dispatchEvent(new Event('change'));
}

/**
 * Trigger format and wait one microtask tick so that async paths (minify)
 * can settle before we read the output.
 */
async function format(container, code) {
  container.querySelector('#inputCode').value = code;
  container.querySelector('#formatBtn').click();
  await Promise.resolve();
  return container.querySelector('#outputCode').value;
}

// ─── Registration ─────────────────────────────────────────────────────────────

describe('CodeFormatterTool – Registration', () => {
  test('registers tool under "codeFormatterTool"', () => {
    expect(tool).toBeDefined();
    expect(typeof tool.open).toBe('function');
  });
});

// ─── HTML Beautifier ──────────────────────────────────────────────────────────

describe('CodeFormatterTool – HTML beautify', () => {
  let c;
  beforeEach(() => { c = openTool(); setLanguage(c, 'html'); setMode(c, 'beautify'); });
  afterEach(() => cleanup(c));

  test('nested tags receive correct indentation', async () => {
    const result = await format(c, '<div><p>Hello</p></div>');
    const lines = result.split('\n');
    expect(lines[0]).toBe('<div>');
    expect(lines[1]).toMatch(/^\s+<p>/);
    expect(lines[2]).toBe('</div>');
  });

  test('void elements do not increase indent level', async () => {
    const result = await format(c, '<div><br><img src="x.png"><input type="text"></div>');
    const lines = result.split('\n').filter(l => l.trim());
    const brLine    = lines.find(l => l.trim().startsWith('<br'));
    const imgLine   = lines.find(l => l.trim().startsWith('<img'));
    const inputLine = lines.find(l => l.trim().startsWith('<input'));
    const leading = (s) => s.match(/^(\s*)/)[1].length;
    expect(leading(brLine)).toBe(leading(imgLine));
    expect(leading(brLine)).toBe(leading(inputLine));
    // All void elements should be indented (inside <div>)
    expect(leading(brLine)).toBeGreaterThan(0);
  });

  test('self-closing tags are indented but do not increase indent level', async () => {
    const result = await format(c, '<svg><path d="M0 0"/><circle r="5"/></svg>');
    const lines = result.split('\n').filter(l => l.trim());
    // <path/> and <circle/> should be at depth 1 (indented)
    const pathLine   = lines.find(l => l.trim().startsWith('<path'));
    const circleLine = lines.find(l => l.trim().startsWith('<circle'));
    expect(pathLine).toMatch(/^\s/);
    expect(circleLine).toMatch(/^\s/);
    // </svg> should be at depth 0
    const closeSvg = lines[lines.length - 1];
    expect(closeSvg).toBe('</svg>');
  });

  test('empty input produces empty output', async () => {
    expect(await format(c, '')).toBe('');
  });
});

// ─── HTML Minifier ────────────────────────────────────────────────────────────

describe('CodeFormatterTool – HTML minify', () => {
  let c;
  beforeEach(() => { c = openTool(); setLanguage(c, 'html'); setMode(c, 'minify'); });
  afterEach(() => cleanup(c));

  test('removes HTML comments', async () => {
    const result = await format(c, '<!-- comment --><div>Hello</div>');
    expect(result).not.toContain('<!--');
    expect(result).toContain('<div>Hello</div>');
  });

  test('nested comment markers only reach the read-only text output', async () => {
    const result = await format(c, '<!<!-- a -->-- <img src=x onerror="window.__xss=1"> -->');
    expect(c.querySelector('#outputCode').tagName).toBe('TEXTAREA');
    expect(result).toContain('<img');
    expect(c.querySelector('img')).toBeNull();
    expect(window.__xss).toBeUndefined();
  });

  test('collapses whitespace between tags', async () => {
    const result = await format(c, '<div>  <span>  hi  </span>  </div>');
    expect(result).not.toMatch(/>\s{2,}</);
  });
});

// ─── CSS Beautifier ───────────────────────────────────────────────────────────

describe('CodeFormatterTool – CSS beautify', () => {
  let c;
  beforeEach(() => { c = openTool(); setLanguage(c, 'css'); setMode(c, 'beautify'); });
  afterEach(() => cleanup(c));

  test('places opening brace on same line as selector', async () => {
    const result = await format(c, 'body{color:red;}');
    expect(result).toMatch(/body \{/);
  });

  test('places closing brace on its own line', async () => {
    const result = await format(c, 'body{color:red;}');
    expect(result).toMatch(/^}/m);
  });

  test('indents declarations inside rule', async () => {
    const result = await format(c, 'body{color:red;margin:0;}');
    const declLine = result.split('\n').find(l => l.includes('color'));
    expect(declLine).toMatch(/^\s+/);
  });
});

// ─── CSS Minifier ─────────────────────────────────────────────────────────────

describe('CodeFormatterTool – CSS minify', () => {
  let c;
  beforeEach(() => { c = openTool(); setLanguage(c, 'css'); setMode(c, 'minify'); });
  afterEach(() => cleanup(c));

  test('removes CSS block comments', async () => {
    const result = await format(c, '/* header styles */ body { color: red; }');
    expect(result).not.toContain('/*');
    expect(result).toContain('body');
  });

  test('collapses whitespace around braces, colons and semicolons', async () => {
    const result = await format(c, 'body { color: red ; margin: 0 ; }');
    expect(result).toBe('body{color:red;margin:0}');
  });

  test('keeps the spaces calc() needs around + and -', async () => {
    expect(await format(c, 'a { width: calc(100% - 2rem); margin: calc(1px + 2px); }'))
      .toBe('a{width:calc(100% - 2rem);margin:calc(1px + 2px)}');
  });

  test('copies quoted strings unchanged, also around , ; { }', async () => {
    expect(await format(c, 'p::before { content: "x , y ; { z }"; }')).toBe('p::before{content:"x , y ; { z }"}');
    expect(await format(c, "a { content: '/* not a comment */'; }")).toBe("a{content:'/* not a comment */'}");
  });

  test('a quote inside a comment does not start a string', async () => {
    expect(await format(c, "/* it's */ .a > .b , .c { color: #fff; }")).toBe('.a>.b,.c{color:#fff}');
  });

  test('removes the space before a colon in declarations', async () => {
    expect(await format(c, '.a { color : #fff ; --gap : 1rem }')).toBe('.a{color:#fff;--gap:1rem}');
  });

  test('keeps the space before a colon in selectors ("a :hover" is a descendant)', async () => {
    expect(await format(c, 'a :hover { color : red }')).toBe('a :hover{color:red}');
    expect(await format(c, '.x { a :hover { color : red } }')).toBe('.x{a :hover{color:red}}');
  });

  test('preserves colon spacing inside string values', async () => {
    const result = await format(c, 'p::before { content: "key: value"; }');
    expect(result).toContain('"key: value"');
  });
});

// ─── JavaScript Beautifier ────────────────────────────────────────────────────

describe('CodeFormatterTool – JavaScript beautify', () => {
  let c;
  beforeEach(() => { c = openTool(); setLanguage(c, 'javascript'); setMode(c, 'beautify'); });
  afterEach(() => cleanup(c));

  test('adds newline and indent after opening brace', async () => {
    const result = await format(c, 'function f(){return 1;}');
    expect(result).toMatch(/function f\(\) \{/);
    expect(result).toMatch(/\n\s+return/);
  });

  test('places closing brace on its own line', async () => {
    const result = await format(c, 'function f(){return 1;}');
    expect(result).toMatch(/^}/m);
  });

  test('preserves string content unchanged', async () => {
    const result = await format(c, 'var s = "hello { world }";');
    expect(result).toContain('"hello { world }"');
  });

  test('preserves single-line comment content', async () => {
    const result = await format(c, 'var x = 1; // { not a block }');
    expect(result).toContain('// { not a block }');
  });
});

// ─── JavaScript Minify (mocked Terser) ───────────────────────────────────────

describe('CodeFormatterTool – JavaScript minify (Terser)', () => {
  let c;
  let appendChildSpy;

  beforeEach(() => {
    global.Terser = {
      minify: jest.fn().mockResolvedValue({ code: 'var x=1;' }),
    };

    // Simulate successful CDN script load: trigger onload on the injected script
    appendChildSpy = jest.spyOn(document.head, 'appendChild').mockImplementation((el) => {
      if (el && el.tagName && el.tagName.toUpperCase() === 'SCRIPT') {
        setTimeout(() => { if (typeof el.onload === 'function') el.onload(); }, 0);
        return el;
      }
      return document.head.appendChild.call(document.head, el);
    });

    c = openTool();
    setLanguage(c, 'javascript');
    setMode(c, 'minify');
  });

  afterEach(() => {
    appendChildSpy.mockRestore();
    delete global.Terser;
    cleanup(c);
  });

  test('calls Terser.minify with the input code', async () => {
    c.querySelector('#inputCode').value = 'var x = 1;';
    c.querySelector('#formatBtn').click();
    await new Promise(r => setTimeout(r, 100));
    expect(global.Terser.minify).toHaveBeenCalledWith(
      'var x = 1;',
      expect.objectContaining({ mangle: false })
    );
  });

  test('writes Terser output to output textarea', async () => {
    c.querySelector('#inputCode').value = 'var x = 1;';
    c.querySelector('#formatBtn').click();
    await new Promise(r => setTimeout(r, 100));
    expect(c.querySelector('#outputCode').value).toBe('var x=1;');
  });
});

// ─── XML Beautifier ───────────────────────────────────────────────────────────

describe('CodeFormatterTool – XML beautify', () => {
  let c;
  beforeEach(() => { c = openTool(); setLanguage(c, 'xml'); setMode(c, 'beautify'); });
  afterEach(() => cleanup(c));

  test('indents child elements', async () => {
    const result = await format(c, '<root><item>value</item></root>');
    const lines = result.split('\n');
    expect(lines[0]).toBe('<root>');
    expect(lines[1]).toMatch(/^\s+<item>/);
    expect(lines[2]).toBe('</root>');
  });
});

// ─── SQL Beautifier ───────────────────────────────────────────────────────────

describe('CodeFormatterTool – SQL beautify', () => {
  let c;
  beforeEach(() => { c = openTool(); setLanguage(c, 'sql'); setMode(c, 'beautify'); });
  afterEach(() => cleanup(c));

  test('places SELECT on its own line', async () => {
    const result = await format(c, 'select id, name from users where id = 1');
    expect(result).toMatch(/^SELECT/m);
  });

  test('places FROM on its own line', async () => {
    const result = await format(c, 'select id from users');
    expect(result).toMatch(/^FROM/m);
  });

  test('uppercases SQL keywords', async () => {
    const result = await format(c, 'select * from users where id = 1');
    expect(result).toContain('SELECT');
    expect(result).toContain('FROM');
    expect(result).toContain('WHERE');
  });
});

// ─── SQL Minifier ─────────────────────────────────────────────────────────────

describe('CodeFormatterTool – SQL minify', () => {
  let c;
  beforeEach(() => { c = openTool(); setLanguage(c, 'sql'); setMode(c, 'minify'); });
  afterEach(() => cleanup(c));

  test('removes single-line comments', async () => {
    const result = await format(c, 'SELECT id -- primary key\nFROM users');
    expect(result).not.toContain('--');
  });

  test('collapses whitespace', async () => {
    const result = await format(c, 'SELECT   id   FROM   users');
    expect(result).not.toMatch(/\s{2,}/);
  });
});

// ─── UI – General interactions ────────────────────────────────────────────────

describe('CodeFormatterTool – UI interactions', () => {
  let c;
  beforeEach(() => { c = openTool(); setLanguage(c, 'html'); setMode(c, 'beautify'); });
  afterEach(() => cleanup(c));

  test('clear button empties input and output', () => {
    c.querySelector('#inputCode').value = '<div></div>';
    c.querySelector('#outputCode').value = '<div></div>';
    c.querySelector('#clearBtn').click();
    expect(c.querySelector('#inputCode').value).toBe('');
    expect(c.querySelector('#outputCode').value).toBe('');
  });

  test('output shows line and character count after format', async () => {
    await format(c, '<div><p>hi</p></div>');
    const info = c.querySelector('#outputInfo').textContent;
    expect(info).toMatch(/\d+/);
  });

  test('load sample fills input for html', () => {
    setLanguage(c, 'html');
    c.querySelector('#loadSampleBtn').click();
    expect(c.querySelector('#inputCode').value).toContain('<html>');
  });

  test('load sample fills input for css', () => {
    setLanguage(c, 'css');
    c.querySelector('#loadSampleBtn').click();
    expect(c.querySelector('#inputCode').value).toContain('font-family');
  });

  test('load sample fills input for xml', () => {
    setLanguage(c, 'xml');
    c.querySelector('#loadSampleBtn').click();
    expect(c.querySelector('#inputCode').value).toContain('<root>');
  });

  test('load sample fills input for sql', () => {
    setLanguage(c, 'sql');
    c.querySelector('#loadSampleBtn').click();
    expect(c.querySelector('#inputCode').value.toUpperCase()).toContain('SELECT');
  });

  test('auto-format triggers formatCode after debounce when enabled', async () => {
    c.querySelector('#autoFormat').checked = true;
    c.querySelector('#inputCode').value = '<p>hi</p>';
    c.querySelector('#inputCode').dispatchEvent(new Event('input'));
    await new Promise(r => setTimeout(r, 600));
    expect(c.querySelector('#outputCode').value).toContain('<p>');
  });

  test('auto-format does not trigger when disabled', async () => {
    c.querySelector('#autoFormat').checked = false;
    c.querySelector('#inputCode').value = '<p>hi</p>';
    c.querySelector('#inputCode').dispatchEvent(new Event('input'));
    await new Promise(r => setTimeout(r, 600));
    expect(c.querySelector('#outputCode').value).toBe('');
  });

  test('copy button calls ClipboardUtils when available', async () => {
    await format(c, '<div></div>');
    c.querySelector('#copyBtn').click();
    expect(global.ClipboardUtils.copyToClipboard).toHaveBeenCalled();
  });

  test('download button calls DownloadUtils when available', async () => {
    await format(c, '<div></div>');
    c.querySelector('#downloadBtn').click();
    expect(global.DownloadUtils.downloadText).toHaveBeenCalled();
  });
});

// ─── SQL Beautifier: clause-per-line layout ──────────────────────────────────

describe('CodeFormatterTool – SQL beautify layout', () => {
  let c;
  beforeEach(() => { c = openTool(); setLanguage(c, 'sql'); setMode(c, 'beautify'); });
  afterEach(() => cleanup(c));

  test('formats a join query in the clause-per-line style', async () => {
    const result = await format(c,
      "SELECT u.id, COUNT(o.id) AS orders FROM users u LEFT JOIN orders o ON o.user_id=u.id " +
      "WHERE u.active=1 AND u.name LIKE '%a%' GROUP BY u.id ORDER BY orders DESC LIMIT 10");
    expect(result).toBe([
      'SELECT',
      '    u.id,',
      '    COUNT(o.id) AS orders',
      'FROM',
      '    users u',
      '    LEFT JOIN orders o ON o.user_id = u.id',
      'WHERE',
      '    u.active = 1',
      "    AND u.name LIKE '%a%'",
      'GROUP BY',
      '    u.id',
      'ORDER BY',
      '    orders DESC',
      'LIMIT',
      '    10'
    ].join('\n'));
  });

  test('indents sub-selects one block deeper and keeps IN lists inline', async () => {
    const result = await format(c, 'select id from t where id in (select id from u where x=1) and y in (1,2)');
    expect(result).toBe([
      'SELECT',
      '    id',
      'FROM',
      '    t',
      'WHERE',
      '    id IN (',
      '        SELECT',
      '            id',
      '        FROM',
      '            u',
      '        WHERE',
      '            x = 1',
      '    )',
      '    AND y IN (1, 2)'
    ].join('\n'));
  });

  test('formats INSERT with one VALUES row per line', async () => {
    const result = await format(c, "insert into t (a,b) values (1,'x'),(2,'y');");
    expect(result).toBe([
      'INSERT INTO',
      '    t (a, b)',
      'VALUES',
      "    (1, 'x'),",
      "    (2, 'y');"
    ].join('\n'));
  });

  test('never breaks inside string literals or comments', async () => {
    const result = await format(c, "select 'from here' as label -- from comment\nfrom t");
    expect(result).toBe([
      'SELECT',
      "    'from here' AS label -- from comment",
      'FROM',
      '    t'
    ].join('\n'));
  });

  test('keeps function calls on one line and uses the chosen indent', async () => {
    c.querySelector('#indentType').value = '2';
    const result = await format(c, 'select max(price), min(price) from items');
    expect(result).toBe('SELECT\n  MAX(price),\n  MIN(price)\nFROM\n  items');
  });

  test('SQL minify also strips block comments', async () => {
    setMode(c, 'minify');
    const result = await format(c, 'SELECT /* key */ id FROM users');
    expect(result).toBe('SELECT id FROM users');
  });
});

// ─── Alias preset (e.g. the SQL formatter or CSS minifier pages) ──────────────

describe('codeFormatterTool – Alias preset', () => {
  function openWithPreset(preset) {
    const container = document.createElement('div');
    document.body.appendChild(container);
    tool.open(container, { preset });
    return container;
  }

  test('starts in the language and mode the preset names', async () => {
    const c = openWithPreset({ language: 'css', mode: 'minify' });
    expect(c.querySelector('#codeLanguage').value).toBe('css');
    expect(c.querySelector('#modeMinify').checked).toBe(true);
    expect(await format(c, 'body {\n  color: red;\n}\n')).toBe('body{color:red}');
    cleanup(c);
  });

  test('a beautify preset formats SQL without touching the mode default', async () => {
    const c = openWithPreset({ language: 'sql', mode: 'beautify' });
    expect(c.querySelector('#codeLanguage').value).toBe('sql');
    expect(c.querySelector('#modeBeautify').checked).toBe(true);
    expect(await format(c, 'select a from t where b=1')).toBe('SELECT\n    a\nFROM\n    t\nWHERE\n    b = 1');
    cleanup(c);
  });

  test('unknown preset values fall back to the defaults', () => {
    const c = openWithPreset({ language: 'cobol', mode: 'shrink' });
    expect(c.querySelector('#codeLanguage').value).toBe('html');
    expect(c.querySelector('#modeBeautify').checked).toBe(true);
    cleanup(c);
  });
});

// ─── SQL minify keeps strings intact ──────────────────────────────────────────

describe('CodeFormatterTool – SQL minify', () => {
  let c;
  beforeEach(() => { c = openTool(); setLanguage(c, 'sql'); setMode(c, 'minify'); });
  afterEach(() => cleanup(c));

  test('comment markers inside strings are text, not comments', async () => {
    expect(await format(c, "select 'it''s -- not a comment' from t")).toBe("select 'it''s -- not a comment' from t");
    expect(await format(c, "select x from t where y = '/* no */'")).toBe("select x from t where y = '/* no */'");
  });

  test('spaces inside strings survive, spaces outside collapse', async () => {
    expect(await format(c, "select   'a   b'\n  from   t")).toBe("select 'a   b' from t");
  });

  test('removes real comments and keeps the tokens around them apart', async () => {
    expect(await format(c, 'select a -- the id\nfrom t /* all */ where b=1')).toBe('select a from t where b=1');
    expect(await format(c, 'select a/*x*/from t')).toBe('select a from t');
  });
});

// ─── HTML beautify with custom elements ───────────────────────────────────────

describe('CodeFormatterTool – HTML custom elements', () => {
  test('a custom element holding only text does not shift the following lines', async () => {
    const c = openTool();
    setLanguage(c, 'html');
    setMode(c, 'beautify');
    expect(await format(c, '<div><my-badge>New</my-badge><p>x</p></div>'))
      .toBe('<div>\n    <my-badge>New</my-badge>\n    <p>x</p>\n</div>');
    cleanup(c);
  });
});
