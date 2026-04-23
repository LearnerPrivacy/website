<?php
/**
 * Base path when site runs in a subdirectory (e.g. /LearnerPrivacy)
 * Auto-detected from SCRIPT_NAME
 */
function base_path() {
    $script = $_SERVER['SCRIPT_NAME'] ?? '/index.php';
    $base = dirname($script);
    return ($base === '/' || $base === '\\') ? '' : $base;
}

/**
 * Parse Markdown file with YAML front matter
 * Returns ['meta' => [...], 'body' => '...', 'excerpt' => '...']
 */
function parse_article($path) {
    if (!file_exists($path)) return null;

    $raw = file_get_contents($path);

    // Parse front matter
    $meta = [];
    $body = $raw;

    if (preg_match('/^---\s*\n(.*?)\n---\s*\n(.*)/s', $raw, $m)) {
        foreach (explode("\n", trim($m[1])) as $line) {
            if (preg_match('/^([a-z_]+):\s*(.*)$/', trim($line), $kv)) {
                $val = trim($kv[2], ' "\'');
                $meta[$kv[1]] = $val;
            }
        }
        $body = trim($m[2]);
    }

    // Extract excerpt (before <!--more-->)
    $excerpt = $body;
    if (strpos($body, '<!--more-->') !== false) {
        $parts = explode('<!--more-->', $body);
        $excerpt = trim($parts[0]);
        $body = trim($parts[0]) . "\n\n" . trim($parts[1] ?? ''); // strip the marker from body
    }

    return [
        'meta' => $meta,
        'body' => $body,
        'excerpt' => $excerpt
    ];
}

/**
 * Convert internal /posts/xxx/ links to /xxx for new URL structure
 */
function fix_internal_links($html, $base = '') {
    return preg_replace('#href="(/posts/([^"/]+))/?"#', 'href="' . $base . '/$2"', $html);
}

/**
 * Get all articles from articles/ directory (ordered)
 */
function get_articles() {
    $order = ['about', 'ims', 'references', 'urls'];
    $dir = __DIR__ . '/../articles';
    $all = [];
    foreach (glob($dir . '/*.md') as $f) {
        $slug = basename($f, '.md');
        $data = parse_article($f);
        if ($data) $all[$slug] = $data;
    }
    $ordered = [];
    foreach ($order as $slug) {
        if (isset($all[$slug])) $ordered[$slug] = $all[$slug];
    }
    foreach ($all as $slug => $data) {
        if (!isset($ordered[$slug])) $ordered[$slug] = $data;
    }
    return $ordered;
}
