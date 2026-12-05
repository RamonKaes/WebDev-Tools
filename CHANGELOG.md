# Changelog – WebDev-Tools

Format: [Keep a Changelog](https://keepachangelog.com/en/1.0.0/) · Versioning: [SemVer](https://semver.org/)

---

## [Unreleased]

### ✨ Added
- **Unix Timestamp Converter** – its own page in all 6 languages
  (`/unix-timestamp-converter/`, `/de/unix-timestamp-konverter/`, …) with a
  home page card. It opens the data converter in timestamp mode and explains
  epoch time, seconds vs. milliseconds, code snippets and common pitfalls.
- **Alias pages** – a registry entry can now run another tool's script with a
  preset (`module`, `preset`, optional `listed => false` in
  `config/tools.php`), so existing features get their own URL and text
  without new JavaScript. Alias and parent tool link to each other first under
  "Related tools".
- **Seven more alias pages** in all 6 languages: CSV to JSON, JSON ↔ YAML,
  XML to JSON (data converter) and SQL formatter, HTML formatter, CSS minifier,
  JavaScript minifier (code formatter). Aliases sit indented under their parent
  in the sidebar and appear as links in the parent's home card footer.

### 🐛 Fixed
- **CSS minifier** – removes the space before a colon in declarations
  (`color : #fff` → `color:#fff`); selectors such as `a :hover` keep it.
- **Page size** – tool pages sent the full translation data (~80 KB) twice;
  the footer now skips its fallback copy when the head already has it.
- **Code formatter** – SQL minify no longer changes string literals, CSS minify
  keeps strings intact and drops needless spaces, and HTML custom elements with
  a hyphen no longer break the indentation.
- **QR code generator** – phone cameras could not read the codes, above all
  on the dark theme: the code filled the canvas edge to edge, without the
  4-module quiet zone the QR standard requires, so the finder patterns sat
  directly on the dark page. Preview, PNG and SVG now keep a light border of
  exactly 4 modules; module edges are rounded to whole pixels so they stay
  sharp.
- **QR code generator** – text is encoded as UTF-8; the library's Latin-1
  default turned characters such as € or emoji into wrong bytes.

## [2.4.0] – 2026-11-08

Everything below went live on 2026-11-08 (PRs #24, #26, #27, #28, #29).

### 🐛 Fixed
- **Stale caches after deploys.** Tool scripts, `config/manifest.json` and
  the translations are requested with `?v=<manifest version>` and the
  translations are also kept in `localStorage` under that version. The
  version was a timestamp written only when someone ran
  `generate-manifest.php` by hand, so deploys that changed scripts or texts
  did not reach returning visitors. The version is now a hash of every
  shipped script, translation file and `config/tools.php`; `build.sh`
  regenerates the manifest and CI fails when the committed one is stale.
- **HTML minifier commented out the inline configuration.** It joined the
  lines inside `<script>` blocks, so the `//` comment at the top of the
  configuration script in `head.php` swallowed `window.__I18N__`,
  `__BASE_PATH__` and `BUILD_HASH` on every production page; `i18n.js` then
  fell back to a `localStorage` cache keyed `1.0.0` that never expired. The
  minifier leaves `<script>`, `<pre>` and `<textarea>` untouched, the inline
  scripts use block comments, and `footer.php` now preloads the
  translations on the start, about, imprint and privacy pages too. A
  browser test checks the preload and the hash on every page.
- **Data converter** – XML → JSON returned `"\n  "` for indented XML, including
  the tool's own JSON → XML output; whitespace text nodes are skipped now.
- Lorem ipsum clamps typed values to the field's min/max; URL decoder and
  regex tester no longer double their error prefix; the JSON formatter's
  minify status uses a "Minified" label.

### 🔐 Privacy
- **Privacy policy** in all six languages: the Google AdSense sections (no ads
  exist) are gone; a new section explains the two jsDelivr-hosted scripts
  (QR code generator, terser in the code formatter) and the data the CDN
  receives.

### 📝 Texts
- Factual corrections in all languages: Punycode examples re-verified, regex
  flags listed as "g, i, m, s, u, y" and no "live while typing", UUID v1 uses
  a random node ID (RFC 4122 / 9562), exactly 2,231 characters, the JWT
  decoder does not verify signatures, no e-mail/multi-line/logo/shortcode
  claims, "20 tools" in the home meta, password hints match the sliders.
- Visible defects: "Client-Side Only" badge and theme labels translated,
  French `&nbsp;`/`&eacute;` and FR/IT backslashes, truncated DE/ES cards.
- Language pass: German consistently formal (Sie) with hyphenated compounds,
  Portuguese switched to the Brazilian variant (`og:locale` pt_BR), Italian
  grammar and consistent "tu", Spanish "tú" throughout, French "Déséchapper"
  and typography. One name per tool across navigation, headings, cards and
  SEO titles in every language.

### 🔧 Tooling
- `npm run test:browser:live` runs the Playwright suite against the live site.

### 🔐 Security & Privacy
- **DOMPurify removed.** Every tool page loaded `dompurify@3.0.9` from jsDelivr
  although no code ever called it; the request leaked the visitor's IP to the
  CDN for nothing, and the pinned version had known sanitizer bypasses. The
  CSP no longer allows `www.googletagmanager.com` (never used) and allows
  jsDelivr only for scripts: the QR code library and terser are the last two
  CDN resources, both with SRI. Error pages dropped their jsDelivr preconnect.

### 🗑️ Removed
- **Dead JavaScript** that was shipped to the server but never loaded: the ES
  modules `lib/dom-utils`, `json-tree-renderer`, `json-utils`,
  `performance-guards`, `storage-utils`, `validators`, `formatters`,
  `dragdrop-utils`, plus `performance-budget.js` and `logger.js` (about 2,700
  lines). Tools are classic scripts and could not import them. With them went
  the unused `jsLibraries` field of the tool registry, `generateToolPreloads()`
  (never called) and the one-off script `suggest_extensions.py`.

### 🐛 Fixed
- **Tool registry** – when a tool's `open()` threw, the error message could
  not be rendered: `safeName` was declared inside the "tool not found" branch
  and the catch block hit a `ReferenceError` instead (found by ESLint
  `no-undef`). The page showed an empty tool container.
- `tests/unit/characterReference.test.js` flushed the search debounce with
  fake timers in a suite that had not enabled them (one Jest warning per test).

### 🔧 Tooling
- `tool-loader.js` and `i18n.js` log through `console.debug` instead of
  `console.log`, so the default console level of a visitor stays quiet.
- CI runs Jest on Node 22 and 24 (18 and 20 are end-of-life) with a coverage
  threshold; `collectCoverageFrom` now counts every shipped script.
- ESLint (flat config, `npm run lint`) enforces `no-var`/`prefer-const` and
  runs in CI; the last 33 `var` declarations were replaced.
- Unused dev dependencies `cssnano`, `cssnano-cli`, `terser` and `watch` and
  the `build:css` script (it wrote a file nothing loads) were removed.

### 📝 Documentation
- `docs/` rewritten against the code; see the commit for details.

---

## [2.3.0] – 2026-11-05

### 🔍 SEO
- **Titles and descriptions** of all 20 tools rewritten in all 6 languages:
  benefit first, a local-processing promise, title ≤ 60 characters,
  description 120–155 characters. Trigger were 11 pages with many impressions
  and a CTR below 2 % in Search Console; the other 9 had descriptions cut off
  mid-sentence.
- **Related tools** – new `partials/related-tools.php` under every tool: up to
  four tools of the same category, filled from the registry starting after the
  current tool so cross-links spread evenly. New key `common.related_tools`.
- **Structured data** – removed the second `WebApplication` node that
  duplicated `generateToolSchema()`; the remaining one carries an `@id` and the
  `h1_title`. Added missing `featureList`/`keywords` for the JWT decoder,
  Punycode converter and aspect ratio calculator.
- `head.php` reused `$toolId` as its manifest loop variable and so showed the
  SRI generator's badges on every tool page.

### 🔄 Changed
- **Base64 encoder** now outputs standard Base64 with padding by default
  (`hello` → `aGVsbG8=`). URL-safe encoding without padding is opt-in.

### 🐛 Fixed
- **Build** copies only the translation files from `config/i18n`, so local
  leftovers and the README in that folder no longer reach the server.

### 🚀 Deployment
- **`npm run deploy`** now refuses a build that is not a fresh, clean build of
  `origin/main` or that contains backups or files unknown to git. It stops on
  files that are new on the server unless `--allow-new` is given, and checks
  production after the upload (`npm run verify:prod`).

### ♿ Accessibility
- **Lorem Ipsum and QR code generator** no longer use blocking `alert()`
  dialogs for validation and error messages; they show an inline Bootstrap
  alert with `aria-live` inside the tool, like every other tool.
- **WCAG 2.2 AA colors**: secondary text, outline buttons, inline code and
  the primary, success, danger and warning text colors now reach 4.5:1 in the
  light and dark theme.
- **Form fields and icon buttons** in seven tools have accessible names.
- `tests/browser/accessibility.spec.js` runs axe-core over every English page
  in both themes.

### 🔧 Tooling
- **GitHub Actions** (`.github/workflows/ci.yml`) on every push to `main`
  and every pull request: Jest on Node 18 and 20, i18n key and placeholder
  parity (`npm run check:i18n`, new `build-tools/check-i18n.js`), `php -l`
  over every PHP file, sitemap freshness, and a full `build.sh` run.
- `package-lock.json` is now committed so CI can use `npm ci`.
- Dependabot keeps npm dev dependencies and the actions current (weekly,
  grouped). A weekly lychee run checks the external "Useful Resources"
  links on all pages, and CodeQL scans the shipped JavaScript.
- `pt.json` used `{count}` in `showingCount` where the code substitutes
  `{showing}`; caught by the new check.

### 🗑️ Removed
- **Hash generator SRI mode** – it duplicated the SRI Generator tool with a
  smaller feature set (one algorithm, URL only). The mode is gone; the hash
  generator links to the SRI Generator instead. Related i18n keys were
  dropped in all six languages.

### ✨ Features
- **Install as app** – one web app manifest per language
  (`site.webmanifest`, `de/site.webmanifest`, …) with start page, scope,
  id, description, the site's theme colour and icons for both the `any`
  and `maskable` purpose, replacing the bare manifest under `assets/img/`
  that had no start page and so was installed per tool page. A floating
  bookmark button above the language button opens the browser's install
  dialog while the browser offers one (Chromium); it is hidden otherwise
  and inside the installed app (`assets/js/install-prompt.js`). No service
  worker by design: nothing is cached on the device.
- **Feedback buttons** – "Report a bug" (GitHub Issues) and "Help" (easyQ
  project page) sit above the legal links in the sidebar. On tablet and
  phone the legal links and the two buttons moved out of the off-canvas
  menu into a footer below the page content, rendered from the new
  `partials/legal-links.php` so both places share one source.
- **Layout toggle** between the input and output cards shows a stacked-rows
  icon while the cards sit side by side and a split icon while they are
  stacked, so the symbol names the layout you get. The tooltip does the
  same ("Stacked" / "Side by side") instead of a generic "Toggle layout".
- **SQL beautifier** rewritten as a tokenizer. It breaks only before
  clauses (SELECT, FROM, WHERE, GROUP BY, …), indents JOINs and AND/OR under
  their clause, keeps function calls and IN lists on one line, indents
  sub-selects one block deeper and never touches string literals or
  comments. Previously every keyword, including AS and ON, started a new
  line and function parentheses were torn apart.
- **Regex tester** shows the name of named capture groups next to the
  group number and includes them in the JSON download; previously
  `(?<year>…)` was listed only as "Group 1".

### 🐛 Bugfixes
- **Floating buttons** on tablet and phone: the lift of the language button
  above the footer never applied (a later rule overrode it), leaving 6 px
  between it and the theme button. All three floating buttons now share one
  spacing scale with 54 px between them, on every screen size.
- **Base64 decoder** treated every input of 20+ characters as a binary file,
  so even the built-in sample decoded to "Binary file decoded". Plain Base64
  is now decoded as UTF-8 text first and only falls back to a file (with
  image preview for PNG/JPEG/GIF/WebP by magic bytes) when it is not valid UTF-8.
- **i18n placeholders** – `i18n.t()` only substituted `{{name}}`, while the
  translation files mostly use `{name}`. Strings such as "Detected type:
  {type}", "Match {number}" and "HTTP error {status}" rendered verbatim.
  Both syntaxes are now accepted.
- **HTML entity encoder** – the "all named entities" mode turned every
  ordinary space into `&nbsp;` (the map keyed a plain space instead of
  U+00A0). Numeric and hex modes skipped characters above U+9999 and split
  emoji into surrogate halves; they now encode by code point.
- **Punycode converter** worked on UTF-16 code units instead of code points,
  so emoji domains encoded wrongly (💩.la → `xn--8c9by4f.la` instead of
  `xn--ls8h.la`) and could not be decoded.
- **Data converter** – JSON → YAML misaligned lists of objects and left
  values like `yes`, `123` or empty strings unquoted; YAML → JSON could not
  read lists of objects. Both directions were rewritten. A top-level JSON
  array now gets a root element in XML, dates without a zone are read as UTC
  (matching the UTC output of the reverse direction), and quoted CSV fields
  may contain line breaks.
- **JSON formatter auto-fix** quoted everything before a colon, breaking
  valid JSON containing URLs or times inside strings. Fixes now only apply
  outside string literals and unquoted keys are only quoted in key position.
- **String escaper** – JavaScript unescape replaced sequences one after
  another, so the escaped backslash in `C:\\new` became a newline. It now
  parses every escape in a single pass and also understands `\xHH`, `\uHHHH`
  and `\u{…}`. HTML unescape parses through a textarea instead of a div, so
  markup in the input can no longer trigger resource loads.
- **Hash generator** used an undefined `hidden` class, so an empty info box
  and progress bar (file mode) and the "Fetching resource…" spinner (SRI mode)
  were always visible. Replaced with Bootstrap's `d-none`.
- **UUID v1** now sets the multicast bit of its random node ID as
  RFC 4122 §4.5 requires, so generated IDs can never collide with a real
  MAC address.
- **Redirects** – `.htaccess` and `.htaccess.production` now redirect the
  English slug to the localized directory for all tools; eleven
  combinations were missing (six German slugs and the aspect ratio
  calculator in every language) and returned 404.
- **SRI generator** result blocks carried inline `style` attributes that the
  CSP blocks; they use the `pre-wrap`, `text-break` and `small` classes now.

### 🔐 Security
- **Password generator** picked characters with `byte % charset.length`,
  which favoured the first 76 of the 90 standard characters by 50 %. All
  random draws (characters, words, the appended number, pattern letters)
  now use rejection sampling on 32-bit values.
- **Password strength** was always computed from the characters, so a
  four-word passphrase showed 166 bits and "Very strong". The meter now
  receives the entropy of the generation process: words × log2(wordlist)
  for passphrases, consonant/vowel slots for pattern passwords, and
  length × log2(charset) for random passwords.
- **Wordlist** – `assets/js/lib/wordlist.js` claimed to be the EFF long
  wordlist but held 2,055 words. It is now the real list with 7,776 words
  (12.9 bits per word, CC BY 3.0).

### 🌍 i18n
- Moved the remaining hardcoded UI strings of seven tool modules into the
  translation files: the German "Modus" label that showed on every language
  of the code formatter, "Download"/"Auto"/"Output"/"Algorithms" labels, all
  hints, spinners and result boxes of the hash generator, and the error
  messages of the data converter, JWT decoder, JSON formatter and code
  formatter (about 45 new keys in all six languages).

### 📝 Documentation
- README, `llms.txt`, `llms-full.txt` and `faq-ai.txt` (all six languages)
  no longer advertise MD5, TOML, syntax highlighting, live regex matching,
  JWT signature validation or a CSS-escape column in the character
  reference; `llms-full.txt` claimed MD5 was "implemented in pure
  JavaScript". Tool descriptions, SEO metadata and feature lists were
  aligned with the actual behaviour, and the About pages now point to
  GitHub Issues and the easyQ project page for feedback.

### ✅ Tests
- 41 new regression tests (898 total, 22 suites), including a first suite for
  `assets/js/i18n.js`.

---

## [2.2.0] – 2026-08-20

### 🎨 Design
- **Bootstrap palette** – Replaced the Tabler colour overrides with Bootstrap's
  own values. Tabler pairs its light colours with near-white text
  (`--tblr-success-fg` is `#f9fafb` on `#2fb344`, a contrast of 2.6:1), which
  is below WCAG AA. Bootstrap's palette reaches at least 4.5:1 on every
  variant. Green, red, blue and the remaining accent colours change site-wide.
- **Alert colours** – Border and dark-mode fill values now reference
  `--bs-*-rgb` instead of pinned Tabler triplets, so they follow the palette.

### ✨ Features
- **Copy feedback** – Copy buttons now raise a Bootstrap toast. Previously the
  only feedback was a checkmark swap that never ran (see Bugfixes).
- **CSS build** – Added the `toasts`, `spinners`, `progress` and `list-group`
  components, which the markup already used but the custom build omitted.

### ♿ Accessibility
- Status and result regions announce themselves (`aria-live`) across 12 tools
- New `assets/js/lib/a11y-utils.js` for debounced announcements where a region
  re-renders on every keystroke, with 10 unit tests
- Generated QR codes carry `role="img"` and a translated `aria-label`
- The language switcher marks the active entry with `aria-current`
- Homepage category filters dropped their tab roles - there are no tabpanels
  behind them - in favour of `aria-pressed`

### 🔍 SEO
- Removed `SearchAction` structured data; no search endpoint backed it
- `aspectRatioCalculator` had no `seo` entry and rendered the fallback title on
  all six languages
- Shortened 27 meta descriptions exceeding 160 characters
- Dropped the `noindex`-marked legal pages from the sitemaps

### 🐛 Bugfixes
- **Password strength bar** rendered at height 0, i.e. was invisible
- **Copy icon feedback** looked up `<i>` elements that `icon-system.js` had
  already replaced with SVG sprites, so it silently did nothing in 11 places
- **Cross-tool buttons** called `Tools.open()` for a module the page never
  loaded, replacing the running tool with a "Tool not found" box
- **HTML validity** – 65 errors across all 144 pages and 20 rendered tool DOMs,
  including unclosed `<main>` on 11 legal pages and mismatched heading tags in
  13 localised tool pages
- **X-Frame-Options** – `.htaccess.production` sent `SAMEORIGIN` while the PHP
  config and the CSP said deny; resolved to `DENY`
- **Notice cards** in five `code-formatter` pages nested a card inside a card
- **`de/zeichen-referenz`** loaded its template before defining its variables,
  so the resources card never rendered

### 📝 Documentation
- `SECURITY.md` rewritten around reporting, scope and verifiable headers
- Corrected the claim that all external libraries carry SRI - there are two

---

## [2.1.2] – 2026-04-17

### 🖼️ Assets
- **OG Images** – Standardized to single image:
  - All pages now use `assets/img/webdev-tools.png` (41 KB)
  - Removed: `assets/img/og/` directory (~140 KB, 24+ SVG files)
  - Removed: `config/generate-og-images.php` and `config/validate-og-images.php`
  - Updated: 15 PHP files (index.php, about.php for all 6 languages, partials, config)
  - Updated: `build.sh` (removed OG copy section)
  - Affects: Homepage, About pages, all ~120 tool pages, error pages

### 🐛 Bugfixes
- **Homepage Tool Cards** – Fixed consistency issues:
  - Added missing `$toolsConfig` variable in localized index.php (DE/ES/PT/FR/IT)
  - Removed duplicate variable definitions in de/index.php
  - Replaced 19 incorrect `</h3>` tags with `</div>`
  - Standardized card-body indentation (16 spaces across all languages)
  - Standardized card indentation (14 spaces across all languages)
  - Corrected icon and content indentation (20 spaces)
  - Added 120 missing `title` attributes (20 tools × 6 languages)
  - Result: Identical HTML structure across all 6 languages

---

## [2.1.1] – 2026-04-17

### 🔍 SEO
- **Page Titles** – Optimized 26 problematic page titles (55-65 characters, keyword-optimized):
  - 24 PHP pages: index, about, privacy, imprint (all 6 languages)
  - 6 i18n JSON entries: aspectRatioCalculator meta_title
  - Template: "[Tool] – [Function] [Benefits] [Keywords]"
- **Internal Link Texts** – Improved internal link texts:
  - linkTitle.card expanded from <60 to 60-80 characters (EN: 95%, DE: 80%)
  - Added keywords: Format names (HTML, JSON), features (drag & drop), benefits (secure, online)
  - Navigation: title attributes for legal links (About, Imprint, Privacy) in all 6 languages
- **Heading Structure** – Fixed heading hierarchy:
  - Hierarchy gaps: 6 → 0 (100% fixed)
  - Empty headings: 120 → 0 (100% fixed)
  - Template: `<h6>` → `<h3>` for "On this page" sidebar
  - Homepage: `<h3>` tool-cards → `<div>` (no semantic headings for navigation)
  - Tools: `<h3>` alert-headings → `<div>` in customNoticeContent (~60 files)
  - Correct hierarchy: H1 (tool title) → H2 (sections) → H3 (subsections)
  - Dual-title system: `h1_title` (SEO-optimized, keyword-rich) + `toc_title` (navigation-friendly, short)
  - tool-base.php: `h1_title` for `<h1>` content, `toc_title` for `data-toc-title` attribute
  - index.php (6 languages): `h1_title` in link title attributes for better tooltips
- **Meta-Descriptions** – Added meta-descriptions for static pages:
  - 24 new meta-descriptions: 4 static pages (home, about, privacy, imprint) × 6 languages
  - Critical issues: 24 → 0 (100% fixed)
  - Optimal descriptions (140-160 characters): 75 → 83
  - Template: Call-to-action + keywords + clear value proposition
- **Strong/Bold Tags** – Audit completed, optimization not necessary:
  - Found 10 overly long tags (>70 characters), all in privacy.php
  - Privacy pages have `noindex, follow` → no SEO relevance
  - Emphasis for user experience only, not for search engines
  - Decision: No changes needed

### 🎨 UI/UX
- **Tabler-Style Alert Colors** – Adapted alert colors to Tabler design:
  - Light mode: Brighter pastel backgrounds (#fbe7e7, #fff8e1, #e6f4ea, #e7f1ff)
  - Light mode: Softer border colors (25% transparency)
  - Dark mode: Semi-transparent backgrounds (15% opacity) + visible borders (40% opacity)
  - Dark mode: Brighter text colors for better readability (#f8b4b4, #ffd966, #8fd19e, #74c0fc)
  - No left borders (subtler design)



---

## [2.1.0] – 2026-04-17

### ✨ Features
- **SRI Generator** – New tool (#20): Generate Subresource Integrity hashes for CDN resources; SHA-256, SHA-384, SHA-512; URL fetch, file upload or text input; ready-made `<script>`/`<link>` tags with integrity attribute; Web Crypto API based
- **UI Redesign** – More compact heading hierarchy: Tool titles h3→h5, section headings h5→h6, grid gaps g-4→g-3
- **Tabler Color Palette** – Replaced Bootstrap colors with Tabler-inspired palette (#066fd1 Blue, #2fb344 Green, etc.)

### 🔒 Security
- **CSP** – Added `connect-src 'self' https:` (for SRI URL fetch)

### 🐛 Bug Fixes
- **TOC Generator** – Tool header heading incorrectly appeared in table of contents
- **Tool Cards** – Removed hover animation (translateY) for less distraction

### 🧪 Tests
- `sriGeneratorTool.test.js` – 31 tests (Registration, UI rendering, hash generation, algorithm selection, copy, sample)
- Total: **841 tests** (20 suites)

### 🏗️ Build
- `sri-generator` included in build script
- sass updated from ^1.70.0 to ^1.99.0
- Sitemaps regenerated with updated data

---

## [2.0.2] – 2026-04-02

### 🔒 Security
- **Code Formatter** – Fixed DOM XSS vulnerability in `codeFormatterTool.js`: `error.message` from Terser library was rendered unfiltered via `innerHTML`; since Terser embeds parts of user input in parse error messages, an attacker could execute HTML/JS through crafted code input; Fix: Icon as static `innerHTML`, error message appended as separate text node via `createTextNode()`

---

## [2.0.1] – 2026-03-24

### 🐛 Bug Fixes
- **Sidebar Navigation** – Fixed Bootstrap loading order: `sidebar-navigation.js` checked `typeof bootstrap` on load but couldn't find Bootstrap object yet since `footer.php` (with Bootstrap) was included afterwards; swapped order in `partials/tool-base.php` and all 6 homepage variants (en, de, es, fr, it, pt)
- **Sidebar Navigation** – Fixed race condition between `sidebar-persistence.js` and `sidebar-navigation.js`: `restoreStatesEarly()` opened saved categories via `requestAnimationFrame` **after** DOMContentLoaded and overwrote the correctly set state from `initSidebarNavigation()`; rAF callback now aborts if active tool link exists

### 🔒 Security / CSP
- **clipboard-utils.js** – Fixed CSP violation (`style-src-elem`): `addToastStyles()` injected a dynamic `<style>` element via JavaScript that was blocked by `style-src 'self'`; styles extracted to `assets/css/clipboard-toast.css` and included via `<link>` in `partials/head.php`

### ✨ Features
- **Hash Generator** – Added "Load Example" button in text mode (`Hello, World!`) and HMAC mode (`The quick brown fox…` / Secret `secret-key`); fills input fields and triggers calculation immediately; i18n added in all 6 languages
- **Regex Tester** – Added example dropdown with 5 predefined patterns (Email, URL, Date YYYY-MM-DD, IPv4, Named Groups); fills pattern, flags and test string at once and triggers test automatically; i18n added in all 6 languages

---

## [2.0.0] – 2026-03-23

### 🐛 Bug Fixes
- **UUID Generator** – `generateUUIDv1()` systematically produced incorrect UUIDs: JavaScript bitwise operators (`>>`, `&`) truncate to 32-bit integers, causing the 60-bit timestamp (~1.4×10¹⁷) to overflow — `timeMid` was always `0000`, `timeHiVersion` always `1000` regardless of system time; switched to `BigInt` arithmetic, now generates RFC 4122 compliant v1 UUIDs
- **UUID Generator** – Fixed `<h3>...</h2>` HTML tag mismatch in `$customNoticeContent` of all 5 non-EN language versions (de, es, fr, it, pt)
- **UUID Generator** – `$featuresSectionTitle` and `$resourcesSectionTitle` were missing in `pt/uuid-generator/index.php`
- **UUID Generator** – Download button used direct DOM manipulation (`Blob`, `URL.createObjectURL`, `<a>.click()`) instead of `window.DownloadUtils.downloadText()` — restored project convention
- **UUID Generator** – Copy icon reset bug: after successful copy, icon was reset to `'bi bi-clipboard'`, losing the `me-2` class of the bulk copy button; icon classes are now fully preserved and only `bi-clipboard` is replaced with `bi-check`

### 🧪 Tests
- `uuidGeneratorTool.test.js` – 60 tests (Registration, UI rendering, UUID v4/v1/v7/NIL generation, version format validation, single format options, version help text, bulk generation, bulk output formats, copy buttons, download button, auto-generate checkbox, crypto error handling)
- Total: **810 tests** (19 suites)

### 🐛 Bug Fixes
- **URL Encoder/Decoder** – `uri_info` translation in `fr.json` was `"Informations URI"` (incomplete/incorrect) instead of the correct French description — replaced with complete translation
- **URL Encoder/Decoder** – Removed feature claim "Auto-detection: Automatically detect encoding requirements" in all 6 PHP language versions; feature not implemented in JS — replaced with "Live Mode: Real-time encoding/decoding as you type" (actually present)

### 🧪 Tests
- `urlEncoderDecoderTool.test.js` – 75 tests (Registration, UI rendering, mode switching, encode/decode component+URI, line-by-line, error handling, clear, load sample, live mode, copy, keyboard shortcuts, URL parser, mode info banner)
- Total: **750 tests** (18 suites)

### 🐛 Bug Fixes
- **String Escaper** – `loadSampleBtn` handler called `handleProcess()` (undefined) instead of `process()` — sample data was loaded but never automatically processed when auto-process was enabled
- **String Escaper** – Removed dead outer `t()` helper function (was shadowed by identical local `t()` in `open()` and never called)
- **String Escaper** – Removed unused variable `mainRow` in `open()`

### 🧪 Tests
- `stringEscaperTool.test.js` – 83 tests (Registration, UI rendering, HTML/XML/JavaScript/JSON/SQL/CSV escape+unescape, empty input, output info, clear, auto-process, load sample, copy, layout toggle)
- Total: **675 tests** (17 suites)

### 🔒 Security
- **Regex Tester** – Fixed XSS vulnerability in `highlightMatches()`: `before`/`after` text segments were never escaped with `escapeHtml()` before being rendered via `innerHTML` — `<script>` tags in test string could be executed; highlighting logic switched to linear construction (ascending sorted), all segments now properly escaped

### 🐛 Bug Fixes
- **Regex Tester** – `handleCopyMatches()` built `matchesText` but never called `copyToClipboard()` — clipboard stayed empty, toast appeared anyway; added `copyToClipboard(matchesText)`
- **Regex Tester** – `handleClear()` showed `test_button` translation key as placeholder text instead of the correct `placeholder_text` hint; placeholder HTML now identical to `renderUI()`
- **Regex Tester** – Fixed `<h3>...</h2>` HTML tag mismatch in `$customNoticeContent` of all 5 non-EN language versions (de, es, fr, it, pt)
- **Regex Tester** – Feature list: Removed "Common regex patterns library" (not implemented) in all 6 language versions and replaced with "Copy and download match results"
- **Regex Tester** – Flag listing in all 6 language versions corrected from `(g, i, m, s, u)` to `(g, i, m, s, u, y)` (`y` flag is implemented but was missing in description)
- **Regex Tester** – Replaced hardcoded English strings `"Highlighted Matches"` and `"Match N"` with i18n keys (`highlighted_matches_title`, `match_label`); added 2 new keys to all 6 language JSONs
- **Regex Tester** – Removed unused variable `highlightedText` in `renderResults()`

### 🧪 Tests
- `regexTesterTool.test.js` – 51 tests (Registration, UI rendering, flag sync, successful matches, no match, invalid pattern, XSS security, clear, copy matches, download, infinite loop prevention, keyboard shortcuts)
- Total: **592 tests** (16 suites)

### 🐛 Bug Fixes
- **QR Code Generator** – Fixed `<h3>...</h2>` tag mismatch in `$customNoticeContent` of all 5 non-EN language versions (de, es, fr, it, pt)
- **QR Code Generator** – Corrected size labels in all 6 i18n JSONs: dropdown options showed wrong pixels (200×200/300×300/400×400/512×512 instead of actual 128×128/256×256/512×512/1024×1024)
- **QR Code Generator** – Fixed library resource link in all 6 PHP files: linked to `davidshimjs/qrcodejs` (unused library), now correctly `kazuhikoarase/qrcode-generator`
- **QR Code Generator** – Replaced hardcoded English error messages in `downloadQRCode()` (`'No QR code to download'`, `'Error downloading QR code'`) with i18n keys; added 2 new keys (`noQRCodeToDownload`, `errorDownload`) to all 6 language JSONs
- **QR Code Generator** – Changed `console.log` → `console.debug` in `generateQRCode()`
- **QR Code Generator** – Corrected misleading feature claim "Error correction levels (L, M, Q, H)" in all 6 PHP files: tool hardcodes level H without UI selector; now declared as "Maximum error correction (level H)"

### 🧪 Tests
- `qrCodeGeneratorTool.test.js` – 65 tests (Registration, UI rendering, mode switching, URL/text/vCard/WiFi content builder, WiFi escaping, QR generation, download button states, clearAll)
- Total: **541 tests** (15 suites)

### 🐛 Bug Fixes
- **Homepage (index.php)** – Corrected wrong tool keys `characterReference` / `emojiReference` in es/, fr/, it/, pt/ (correct: `characterReferenceTool` / `emojiReferenceTool`); i18n data for these two cards was never loaded
- **Homepage (index.php)** – Applied missing HTML minification in all 5 language versions (de/, es/, fr/, it/, pt/): added `ob_start()` at beginning and `minify_html_output(ob_get_clean())` at end
- **Homepage (index.php)** – Replaced German fallback texts (`'Daten-Konverter'`, `'PX ⇄ REM Konverter'`, `'Passwort Generator'`) in es/, fr/, it/, pt/ with English fallbacks (`'Data Converter'`, `'PX ⇄ REM Converter'`, `'Password Generator'`)
- **Homepage pt/index.php** – Fixed broken button text `Utilit\n\nários` (line break in middle of word) to `Utilitários`
- **Homepage (index.php)** – Replaced outdated German HTML comments `<!-- Dienstprogramme Kategorie -->` in es/, fr/, it/, pt/ with `<!-- Utilities -->`

- **PX to REM Converter** – Fixed `<h3>...</h2>` tag mismatch in all 5 non-EN language versions (de, es, fr, it, pt)
- **Punycode Converter** – Fixed `<h3>...</h4>` tag mismatch in all 5 non-EN language versions (de, es, fr, it, pt); `downloadBtn` now uses `window.DownloadUtils.downloadText()` instead of manual blob/URL pattern; implemented batch processing (multi-line input) – each line is converted separately (previously entire text was treated as one domain)

### 🧪 Tests
- `pxToRemConverterTool.test.js` – 66 tests (Registration, UI rendering, px→rem/em/percent/tailwind, reverse conversion, preset buttons, clear buttons, copy buttons, conversion table, reverse labels)
- `punycodeConverterTool.test.js` – 36 tests (Registration, UI rendering, encoding Unicode→Punycode, decoding Punycode→Unicode, auto-detection, example button, clear, manual convert, copy, download, stats)
- Total: **476 tests** (14 suites)

### 🔒 Security
- `tool-loader.js` / `tool-registry.js`: `toolId` secured via `escapeHtml()` before `innerHTML` (XSS)
- `i18n.js`: `getCookie()` uses regex escaping (ReDoS prevention)

### 🐛 Bug Fixes
- **JSON Formatter & Validator** – Removed empty `getIndent()` declaration (line 421) (duplicate function without body); changed `var` → `const`/`let` for all variables in `initializeTool()` (9 variables); `downloadBtn` now uses `window.DownloadUtils.downloadText()` instead of manual blob/URL pattern
- **HTML Entity Encoder/Decoder** – Fixed `performConversion` → `convert` (ReferenceError in `loadSampleBtn` handler); `encodeToAllNamedEntities` regex `/./g` → `/[\s\S]/g` (newlines were skipped); download now uses `window.DownloadUtils.downloadText()` instead of manual blob/URL
- **Hash Generator** – Fixed `</h3>` instead of `</h2>` in `$customNoticeContent` of all 5 language versions (de, es, fr, it, pt); removed dead variables (`chunkSize`, `chunks`, `offset`) in `hashFile()`; fixed event listener leak in `generateSRI()` (guard flag prevents double registration)
- **Emoji Reference** – Search ignored active category (`renderEmojis()` without `currentCategory`); `setupCopyButtons()` accumulated event listeners on every pagination (now once in `setupEventListeners`)
- **Data Converter** – Fixed `handleConversion` → `performConversion` (ReferenceError); `indentationWrapper` shown again after timestamp → XML/CSV; replaced dead samples; removed unused variables
- **Data Converter** – `timestampToDate` outputs ` UTC` suffix; roundtrip timestamp ↔ date now timezone-independent and correct
- **Code Formatter** – Fixed `handleFormat` → `formatCode` (ReferenceError); HTML beautifier void/self-closing handling; CSS minifier removed colon stripping; `execCommand` → `clipboard.writeText`; replaced dead samples; removed duplicate `t()`
- **Aspect Ratio Calculator** – GCD recursive → iterative; `simplifyRatio` decimal scaling refined; preset labels i18n-ized; removed `t()` duplicate
- **Base64 Encoder/Decoder** – `=` padding for URL-safe in `decodeToFile()`; added regex `$` anchor; fixed memory leak (unrevoked object URLs); `clearBtn` resets file state
- **Character Reference** – Fixed `t.xxx` → `t('xxx')` (10 places); removed duplicate event listener; extracted `buildRowHTML` / `appendLoadMoreRow`; added 16 missing i18n keys
- **assets/js (20 Fixes)** – Race condition in `i18n.js`; `throttle()` this context; null checks in `color-modes.js`; sidebar scroll for desktop+mobile; replaced deprecated `performance.timing` API; etc.
- **Layout Toggle Button** – Fixed CSS transform conflict (`translate-middle` vs. `.btn-layout-toggle-stacked`)

### 🌐 i18n
- **JSON Formatter & Validator** – `en.json` `card_description`: ". in" → "in" (faulty sentence break); `de.json` `card_description`: truncated "Features:." → complete sentence
- **HTML Entity Encoder/Decoder** – Filled `featureList` and `keywords` in SEO section of all 6 language JSONs (were empty)
- **Emoji Reference** – Extracted 7 hardcoded English UI strings to all 6 language JSONs (`loadingEmojis`, `loadError`, `noResults`, `loadMore`, `loading`, `copyEmoji`, `copyCode`); fixed typo in `en.json` `card_description`

### ✨ Features
- Sidebar navigation: Accordion behavior (only one category open at a time)

### 🏗️ Build
- Removed JS bundling (382 → 129 lines `build.sh`); files loaded individually
- Removed duplicate logger module (`assets/js/lib/logger.js`)

### 🐛 Bug Fixes
- **Password Generator** – Used `d-none` instead of `hidden` for `#customCharsetOptions` (Bootstrap 5 doesn't know `.hidden`; custom charset panel was visible in all modes); fixed `</h3>` instead of `</h2>` in `$customNoticeContent` of all 5 non-EN language versions (de, es, fr, it, pt); corrected minimum length in feature list from "4" to "8" (matches `min="8"` of slider) – all 6 language versions; added `require()` fallback in `loadWordlist()` for CJS environments (Jest)
- **JWT Decoder** – Fixed `</h3>` instead of `</h2>` in `$customNoticeContent` of German version (`de/jwt-dekodierer/index.php`)
- **Lorem Ipsum** – Fixed `</h3>` instead of `</h2>` in `$customNoticeContent` of all 5 non-EN language versions (de, es, fr, it, pt); fixed missing `</p>` in `it/lorem-ipsum/index.php`; fixed missing line breaks in `es/lorem-ipsum/index.php`; removed false HTML output feature claims from all 6 PHP files and `config/tools.php` (feature not implemented)

### 🧪 Tests
- `codeFormatterTool.test.js` – 35 tests (HTML/CSS/JS/XML/SQL beautify+minify, UI)
- `dataConverterTool.test.js` – 45 tests (JSON↔XML, JSON↔YAML, JSON↔CSV, timestamp↔date, UI)
- `aspectRatioCalculator.test.js` – 14 tests · `base64EncoderDecoder.test.js` – 13 tests · `characterReference.test.js` – 16 tests
- `emojiReferenceTool.test.js` – 19 tests (Registration, initial render, category filter, search, XSS, copy, fetch error)
- `hashGeneratorTool.test.js` – 26 tests (Registration, UI rendering all 5 modes, CryptoUtils, text hashing, HMAC, hash comparison, uppercase toggle)
- `htmlEntityTool.test.js` – 30 tests (Named/decimal/hex/all-named encoding, decoding, round-trip, UI state, copy, download)
- `jsonFormatterValidatorTool.test.js` – 44 tests (Registration, UI rendering, format, validate, minify, sort keys, auto-fix, clear, load sample, copy, download, path extractor, escape/unescape)
- `jwtDecoderTool.test.js` – 30 tests (Registration, UI rendering, decode happy path, no-expiry, error handling, clear, load example, keyboard shortcut, whitespace trimming)
- `loremIpsumTool.test.js` – 42 tests (Registration, UI rendering, auto-generation, paragraphs, sentences, words, combined, validation, counts, clear, copy)
- `passwordGeneratorTool.test.js` – 55 tests (Registration, UI rendering, auto-generation, password generation, pattern generation, passphrase generation, strength indicator, download, mode switching, copy, clear, custom charset)
- Total: **374 tests** (12 suites) · Framework: Jest 30 + jsdom · Shell scripts removed

---

## [1.0.0] – 2026-01-03

Initial production release: 19 tools × 6 languages, client-side only, 100% OWASP compliant.

### Tools
| Category | Tools |
|----------|-------|
| Cryptography | UUID Generator, Password Generator, Hash Generator, JWT Decoder |
| Data | JSON Formatter, Code Formatter, Data Converter |
| Encoding | Base64, URL Encoder, Punycode, HTML Entity |
| Strings | String Escaper, Regex Tester |
| Frontend | Aspect Ratio Calculator, Px→Rem, QR Code, Lorem Ipsum |
| Reference | Character Reference, Emoji Reference |

### Stack
- Frontend: Bootstrap 5.3.0 + Bootstrap Icons 1.11.0 + Vanilla JS
- Backend: PHP 8+ (100% `strict_types`) + Apache 2.4+
- Security: Web Crypto API, CSP (nonce), DOMPurify 3.0.9, SRI, HSTS
- i18n: 6 languages (en, de, es, pt, fr, it), ~1261 keys per language

---

## Contributors
- **Ramon Kaes** – Development, Architecture
- **Claude Sonnet 4.6** (Anthropic) – Code Assistant & Reviewer
