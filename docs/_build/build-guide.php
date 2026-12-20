<?php
/**
 * Builds docs/saas-conversion-guide.html from docs/_build/guide.template.html.
 *
 *   php docs/_build/build-guide.php
 *
 * In the template:
 *   <!--CODE:path/to/file.php-->                 the whole file, collapsible
 *   <!--CODE:path/to/file.php|open-->            the whole file, expanded
 *   <!--CODE:path/to/file.php|lines=10-40-->     only those lines
 *   <!--STATS-->                                 file / line counts of the kit
 *
 * Code always comes from the repository, so the guide never drifts from the code.
 */

$root     = dirname(__DIR__, 2);
$template = file_get_contents(__DIR__ . '/guide.template.html');
$kitFiles = [];

$out = preg_replace_callback('/<!--CODE:([^|>]+?)(?:\|([^>]*?))?-->/', function ($m) use ($root, &$kitFiles) {
    $path = trim($m[1]);
    $opts = $m[2] ?? '';
    $file = $root . '/' . $path;

    if (!is_file($file)) {
        fwrite(STDERR, "MISSING: $path\n");
        return '<div class="callout danger"><p>ফাইল পাওয়া যায়নি: <code>' . htmlspecialchars($path) . '</code></p></div>';
    }

    $lines = preg_split('/\r?\n/', rtrim(file_get_contents($file)));
    $total = count($lines);
    $range = '';
    if (preg_match('/lines=(\d+)-(\d+)/', $opts, $r)) {
        $lines = array_slice($lines, $r[1] - 1, $r[2] - $r[1] + 1);
        $range = " · লাইন {$r[1]}–{$r[2]}";
    } else {
        $kitFiles[$path] = $total;
    }

    $code = htmlspecialchars(implode("\n", $lines), ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
    $open = str_contains($opts, 'open') ? ' open' : '';
    $name = htmlspecialchars($path);

    return <<<HTML
<details class="code"$open>
  <summary><span class="fname">$name</span><span class="meta">{$total} লাইন$range</span></summary>
  <div class="code-tools"><button type="button" class="copy">কপি</button></div>
  <pre><code>$code</code></pre>
</details>
HTML;
}, $template);

$stats = count($kitFiles) . ' টি ফাইল · ' . array_sum($kitFiles) . ' লাইন কোড';
$out   = str_replace('<!--STATS-->', $stats, $out);
$out   = str_replace('<!--BUILT_AT-->', date('Y-m-d H:i'), $out);

file_put_contents($root . '/docs/saas-conversion-guide.html', $out);
echo "Built docs/saas-conversion-guide.html — $stats\n";
