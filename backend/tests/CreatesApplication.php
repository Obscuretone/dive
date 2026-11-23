<?php

namespace Tests;

use Illuminate\Contracts\Console\Kernel;
use Illuminate\Foundation\Application;
use RuntimeException;

trait CreatesApplication
{
    /**
     * Creates the application.
     */
    public function createApplication(): Application
    {
        $app = require __DIR__.'/../bootstrap/app.php';

        $app->make(Kernel::class)->bootstrap();

        // RefreshDatabase can drop every table on the configured connection.
        $config = $app['config'];
        $database = $config->get('database.connections.mysql');

        if ($config->get('database.default') !== 'mysql'
            || $database['database'] !== 'dive_test'
            || $database['username'] !== 'dive_test'
            || ! in_array($database['host'], ['127.0.0.1', 'localhost', '::1'], true)
            || ! empty($database['url'])) {
            throw new RuntimeException(
                'Dive tests require the local dive_test schema and dive_test user. '
                .'Set up backend/.env.testing as described in the README.'
            );
        }

        return $app;
    }
}
