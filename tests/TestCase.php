<?php

declare(strict_types=1);

namespace CraftCms\HtmlField\Tests;

use CraftCms\Cms\Plugin\Testing\PluginTestCase;
use Dotenv\Dotenv;
use Illuminate\Foundation\Bootstrap\LoadEnvironmentVariables;
use Illuminate\Support\Facades\DB;
use Override;

abstract class TestCase extends PluginTestCase
{
    /**
     * html-field is a library, not a plugin, so there is no plugin to install.
     */
    #[Override]
    public function setupInstallsPlugin(): void {}

    #[Override]
    protected function defineEnvironment($app): void
    {
        parent::defineEnvironment($app);

        // Load tests/.env, if there is one
        $app->useEnvironmentPath(__DIR__);
        $app->bootstrapWith([LoadEnvironmentVariables::class]);

        // Tests wipe the database before installing Craft into it. Variables from the shell win over
        // tests/.env, and a shell set up for a Craft project, such as a DDEV container, exports DB_* and
        // DB_URL for that project's database. So the connection is built only from tests/.env, and
        // without one, tests run against an in-memory SQLite database.
        $file = __DIR__.'/.env';
        $settings = is_file($file) ? Dotenv::parse((string) file_get_contents($file)) : [];
        $connection = $settings['DB_CONNECTION'] ?? 'sqlite';

        if ($connection === 'sqlite') {
            $database = $settings['DB_DATABASE'] ?? ':memory:';

            if ($database !== ':memory:' && ! str_starts_with($database, '/')) {
                $database = dirname(__DIR__)."/$database";
            }

            if ($database !== ':memory:' && ! file_exists($database)) {
                touch($database);
            }

            $connectionConfig = [
                'driver' => 'sqlite',
                'database' => $database,
                'prefix' => '',
                'foreign_key_constraints' => true,
            ];
        } else {
            $connectionConfig = [
                'driver' => $connection,
                'host' => $settings['DB_HOST'] ?? '127.0.0.1',
                'port' => $settings['DB_PORT'] ?? null,
                'database' => $settings['DB_DATABASE'] ?? null,
                'username' => $settings['DB_USERNAME'] ?? null,
                'password' => $settings['DB_PASSWORD'] ?? '',
                'prefix' => $settings['DB_PREFIX'] ?? '',
                ...($connection === 'pgsql'
                    ? ['charset' => 'utf8', 'search_path' => $settings['DB_SCHEMA'] ?? 'public']
                    : ['charset' => 'utf8mb4', 'collation' => 'utf8mb4_unicode_ci']),
            ];
        }

        $config = $app->make('config');
        $config->set('database.default', $connection);
        $config->set("database.connections.$connection", $connectionConfig);

        DB::purge($connection);
    }
}
