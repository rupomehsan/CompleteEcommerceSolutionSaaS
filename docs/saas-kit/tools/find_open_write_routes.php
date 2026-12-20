<?php
/**
 * Lists POST/PUT/PATCH/DELETE routes that have NO auth middleware.
 * Run inside the Laravel project:  php docs/saas-kit/tools/find_open_write_routes.php
 * Everything listed is callable by anyone on the internet: check each one.
 */
require __DIR__ . '/../../../vendor/autoload.php';
$app = require __DIR__ . '/../../../bootstrap/app.php';
$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();

$open = 0;
foreach (app('router')->getRoutes() as $route) {
    $methods = array_diff($route->methods(), ['GET', 'HEAD', 'OPTIONS']);
    if (!$methods) { continue; }
    $mw = implode(',', $route->gatherMiddleware());
    if (preg_match('/auth|platform|signed/', $mw)) { continue; }
    printf("%-7s %-60s %s\n", implode('|', $methods), $route->uri(), $mw);
    $open++;
}
echo "\n$open write route(s) without auth. Public ones (order form, signup, IPN, login) are expected; anything admin-like is a hole.\n";
