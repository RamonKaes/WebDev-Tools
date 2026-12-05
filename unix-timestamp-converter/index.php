<?php

declare(strict_types=1);

// Start output buffering for HTML minification
ob_start();

// Alias page: runs the Data Converter in timestamp mode (see config/tools.php)
$toolId = 'unixTimestampConverter';
$lang = 'en';
$featuresSectionTitle = 'Features';
$resourcesSectionTitle = 'Useful Resources';

$features = [
    'Convert Unix timestamps to readable dates (UTC)',
    'Convert dates back to Unix timestamps',
    'Seconds and milliseconds supported',
    'Current Unix timestamp, updated every second',
    'Auto-convert while you type',
    'Runs entirely in your browser, nothing is uploaded'
];

$additionalSections = [
    [
        'title' => 'What Is a Unix Timestamp?',
        'icon' => 'info-circle',
        'content' => <<<HTML
<p>
  A <strong>Unix timestamp</strong> (also called <em>epoch time</em> or <em>POSIX time</em>) counts the seconds
  that have passed since <strong>1 January 1970, 00:00:00 UTC</strong>, the so-called Unix epoch.
  The timestamp <code>1700000000</code>, for example, is <code>2023-11-14 22:13:20 UTC</code>.
</p>
<p>
  Because it is a single number without a time zone, a timestamp means the same moment everywhere in the world.
  That makes it the usual way to store and exchange points in time in databases, log files, APIs and JWT tokens
  (<code>iat</code>, <code>exp</code>). Only when a timestamp is displayed does it get converted to a local time.
</p>
HTML
    ],
    [
        'title' => 'Seconds or Milliseconds?',
        'icon' => 'stopwatch',
        'content' => <<<HTML
<p>Not every system counts in seconds. The number of digits usually tells you which unit you have:</p>
<ul>
  <li><strong>10 digits</strong>, e.g. <code>1700000000</code>: seconds. Used by Unix, PHP <code>time()</code>, Python <code>time.time()</code>, MySQL and JWT.</li>
  <li><strong>13 digits</strong>, e.g. <code>1700000000000</code>: milliseconds. Used by JavaScript <code>Date.now()</code>, Java <code>System.currentTimeMillis()</code> and many JSON APIs.</li>
</ul>
<p>
  Choose the matching unit above the input. If you pick the wrong one, the result is off by a factor of 1000:
  <code>1700000000</code> read as milliseconds becomes 20 January 1970.
</p>
HTML
    ],
    [
        'title' => 'Getting the Current Timestamp in Code',
        'icon' => 'code-slash',
        'content' => <<<HTML
<p>The current Unix timestamp in seconds, in the languages you are most likely to need:</p>
<pre class="bg-body-secondary p-3 rounded"><code>// JavaScript (Node.js, browser)
Math.floor(Date.now() / 1000)

# Python
import time
int(time.time())

// PHP
time();

# Bash / Linux / macOS
date +%s

-- MySQL
SELECT UNIX_TIMESTAMP();

-- PostgreSQL
SELECT EXTRACT(EPOCH FROM now())::bigint;</code></pre>
HTML
    ],
    [
        'title' => 'Common Pitfalls',
        'icon' => 'exclamation-triangle',
        'content' => <<<HTML
<ul>
  <li><strong>Time zones:</strong> a timestamp is always UTC. This tool shows results in UTC and reads dates without a time zone as UTC. For local time add an offset, e.g. <code>2023-11-14T23:13:20+01:00</code>.</li>
  <li><strong>Seconds vs. milliseconds:</strong> a date in 1970 or tens of thousands of years in the future almost always means the wrong unit.</li>
  <li><strong>The year 2038 problem:</strong> systems that store timestamps as signed 32-bit integers overflow after <code>2147483647</code>, which is 19 January 2038, 03:14:07 UTC. Use 64-bit integers for new code.</li>
  <li><strong>Leap seconds:</strong> Unix time ignores them; every day has exactly 86,400 seconds. For everyday use this makes no difference.</li>
</ul>
HTML
    ]
];

$usefulResources = [
    [
        'url' => 'https://en.wikipedia.org/wiki/Unix_time',
        'title' => 'Wikipedia: Unix time',
        'description' => 'Introduction to Unix time, its history and how it handles leap seconds'
    ],
    [
        'url' => 'https://pubs.opengroup.org/onlinepubs/9799919799/basedefs/V1_chap04.html',
        'title' => 'POSIX: Seconds Since the Epoch',
        'description' => 'The official definition of Unix time in the POSIX standard (section 4)'
    ],
    [
        'url' => 'https://developer.mozilla.org/en-US/docs/Web/JavaScript/Reference/Global_Objects/Date/now',
        'title' => 'MDN: Date.now()',
        'description' => 'How JavaScript returns the current time in milliseconds'
    ],
    [
        'url' => 'https://en.wikipedia.org/wiki/Year_2038_problem',
        'title' => 'Wikipedia: Year 2038 problem',
        'description' => 'Why 32-bit timestamps overflow in January 2038'
    ],
    [
        'url' => 'https://datatracker.ietf.org/doc/html/rfc3339',
        'title' => 'RFC 3339: Date and Time on the Internet',
        'description' => 'The date format based on ISO 8601 used by most APIs'
    ]
];

require_once __DIR__ . '/../partials/tool-base.php';
