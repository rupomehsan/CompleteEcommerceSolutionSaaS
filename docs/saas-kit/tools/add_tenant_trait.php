<?php
/**
 * Adds `use \App\Tenancy\Concerns\BelongsToTenant;` to every model matched by a glob.
 *
 *   php docs/saas-kit/tools/add_tenant_trait.php "Modules/Management/*\/*\/Database/Models/*.php" --skip=SaaSManagement,Permission.php
 *   php docs/saas-kit/tools/add_tenant_trait.php "app/Models/*.php" --skip=User.php --dry-run
 *
 * Idempotent: files that already use the trait are left alone.
 */
[$script, $pattern] = $argv + [null, null];
if (!$pattern) { fwrite(STDERR, "usage: php add_tenant_trait.php <glob> [--skip=a,b] [--dry-run]\n"); exit(1); }
$skip = []; $dry = in_array('--dry-run', $argv, true);
foreach ($argv as $a) { if (str_starts_with($a, '--skip=')) { $skip = array_filter(explode(',', substr($a, 7))); } }

$changed = 0;
foreach (glob($pattern) as $file) {
    foreach ($skip as $s) { if (str_contains($file, $s)) { echo "skip   $file\n"; continue 2; } }
    $src = file_get_contents($file);
    if (str_contains($src, 'BelongsToTenant')) { echo "has    $file\n"; continue; }
    $new = preg_replace('/(class\s+\w+\s+extends\s+[\w\\\\]+[^{]*\{)(\r?\n)/',
        "$1$2    use \\App\\Tenancy\\Concerns\\BelongsToTenant;   // SaaS: rows belong to one tenant$2$2", $src, 1, $n);
    if ($n !== 1) { echo "NOFIT  $file\n"; continue; }
    if (!$dry) { file_put_contents($file, $new); }
    echo ($dry ? "would  " : "added  ") . "$file\n"; $changed++;
}
echo "\n$changed model(s) " . ($dry ? 'would be ' : '') . "updated\n";
