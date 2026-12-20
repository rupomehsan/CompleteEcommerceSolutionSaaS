<?php

namespace Tests;

use Illuminate\Contracts\Console\Kernel;
use Illuminate\Foundation\Application;

trait CreatesApplication
{
    /**
     * Creates the application.
     */
    public function createApplication(): Application
    {
        $app = require __DIR__.'/../bootstrap/app.php';

        $app->make(Kernel::class)->bootstrap();

        // Safety net: tests migrate and roll back data. Never let them touch a
        // real database (phpunit.xml sets DB_DATABASE=..._test).
        $connection = $app['config']->get('database.default');
        $database   = (string) $app['config']->get("database.connections.{$connection}.database");
        if (!str_ends_with($database, '_test') && $database !== ':memory:') {
            throw new \RuntimeException("Refusing to run tests against database [{$database}]: its name must end in _test.");
        }

        return $app;
    }
}
