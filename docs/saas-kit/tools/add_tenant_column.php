<?php
/**
 * Inserts `$table->unsignedBigInteger('tenant_id')->nullable()->index();` right after
 * `$table->id();` in the CREATE migration of each listed table (for projects that
 * edit create migrations and rebuild the DB). For live databases use the
 * "add_tenant_id_to_legacy_tables" migration instead.
 *
 *   php docs/saas-kit/tools/add_tenant_column.php "users,roles,products,orders" "database/migrations" "Modules/**\/Migrations"
 */
[$script, $tableArg] = $argv + [null, null];
$dirs = array_slice($argv, 2) ?: ['database/migrations'];
if (!$tableArg) { fwrite(STDERR, "usage: php add_tenant_column.php <table,table,...> [migration-dir-glob ...]\n"); exit(1); }

$files = [];
foreach ($dirs as $d) { $files = array_merge($files, glob(rtrim($d, '/') . '/*.php') ?: []); }

foreach (array_map('trim', explode(',', $tableArg)) as $t) {
    foreach ($files as $f) {
        $src = file_get_contents($f);
        $pos = strpos($src, "Schema::create('$t'");
        if ($pos === false) { continue; }
        $end = strpos($src, '});', $pos);
        $id  = strpos($src, '$table->id();', $pos);
        if ($id === false || $id > $end) { echo "NO id()  $t  $f\n"; continue 2; }
        if (str_contains(substr($src, $pos, $end - $pos), "'tenant_id'")) { echo "has      $t\n"; continue 2; }
        $eol = strpos($src, "\n", $id);
        $nl  = substr($src, $eol - 1, 1) === "\r" ? "\r\n" : "\n";
        $src = substr($src, 0, $eol + 1) . "            \$table->unsignedBigInteger('tenant_id')->nullable()->index();   // SaaS" . $nl . substr($src, $eol + 1);
        file_put_contents($f, $src);
        echo "added    $t  $f\n";
        continue 2;
    }
    echo "MISSING  $t (no create migration found)\n";
}
