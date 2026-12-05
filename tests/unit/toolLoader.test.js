'use strict';

/**
 * Unit tests for tool-loader.js: which tool module a page opens and with which options.
 *
 * Alias pages (own URL and text, e.g. the Unix timestamp converter) run another
 * tool's script; tool-base.php renders data-module and data-preset onto the container.
 */

const path = require('path');

const LOADER = path.join(__dirname, '../../assets/js/tool-loader.js');
const MANIFEST = {
  version: 'test',
  tools: {
    dataConverterTool: { jsPath: '/assets/js/tools/dataConverterTool.js' },
    unixTimestampConverter: { jsPath: '/assets/js/tools/dataConverterTool.js', module: 'dataConverterTool' },
  },
};

let registered;

beforeEach(() => {
  document.body.innerHTML = '';
  localStorage.clear();
  window.APP_BASE_PATH = '';
  delete window.MANIFEST_VERSION;
  delete window.i18n;

  // The script tag already being in the page makes loadScript() resolve without a network load
  const script = document.createElement('script');
  script.setAttribute('src', '/assets/js/tools/dataConverterTool.js?v=test');
  document.body.appendChild(script);

  // The loader logs its progress; keep the test output readable
  jest.spyOn(console, 'debug').mockImplementation(() => {});
  jest.spyOn(console, 'warn').mockImplementation(() => {});

  registered = { open: jest.fn() };
  window.Tools = { get: jest.fn((id) => (id === 'dataConverterTool' ? registered : undefined)) };
  global.fetch = jest.fn().mockResolvedValue({ ok: true, json: async () => MANIFEST });
});

afterEach(() => {
  jest.restoreAllMocks();
  delete global.fetch;
});

/**
 * Render the container, load the loader fresh and run its DOMContentLoaded handler
 *
 * @param {Object} attrs - data-* attributes for #tool-container
 * @returns {Promise<HTMLElement>} The container
 */
async function runLoader(attrs) {
  const container = document.createElement('div');
  container.id = 'tool-container';
  Object.assign(container.dataset, attrs);
  document.body.appendChild(container);

  let onReady = null;
  const addEventListener = document.addEventListener.bind(document);
  jest.spyOn(document, 'addEventListener').mockImplementation((type, handler, options) => {
    if (type === 'DOMContentLoaded') {
      onReady = handler;
    } else {
      addEventListener(type, handler, options);
    }
  });

  jest.isolateModules(() => {
    require(LOADER);
  });
  expect(onReady).toEqual(expect.any(Function));
  await onReady();
  return container;
}

describe('tool-loader – which tool a page opens', () => {
  test('an alias page opens the tool it names in data-module, with its preset', async () => {
    const container = await runLoader({
      toolId: 'unixTimestampConverter',
      module: 'dataConverterTool',
      preset: '{"conversionType":"timestampToDate"}',
    });

    expect(window.Tools.get).toHaveBeenCalledWith('dataConverterTool');
    expect(registered.open).toHaveBeenCalledWith(container, { preset: { conversionType: 'timestampToDate' } });
  });

  test('a regular tool page opens its own tool with an empty preset', async () => {
    const container = await runLoader({ toolId: 'dataConverterTool' });

    expect(window.Tools.get).toHaveBeenCalledWith('dataConverterTool');
    expect(registered.open).toHaveBeenCalledWith(container, { preset: {} });
  });

  test('an invalid preset is ignored instead of breaking the page', async () => {
    const container = await runLoader({
      toolId: 'unixTimestampConverter',
      module: 'dataConverterTool',
      preset: '{not json',
    });

    expect(registered.open).toHaveBeenCalledWith(container, { preset: {} });
  });

  test('a preset that is not an object is ignored', async () => {
    const container = await runLoader({
      toolId: 'unixTimestampConverter',
      module: 'dataConverterTool',
      preset: '["timestampToDate"]',
    });

    expect(registered.open).toHaveBeenCalledWith(container, { preset: {} });
  });
});
