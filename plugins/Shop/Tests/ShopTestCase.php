<?php

namespace Plugins\Shop\Tests;

use Illuminate\Foundation\Testing\DatabaseTransactions;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Schema;
use Tests\TestCase;

/**
 * Base test case for all Shop plugin tests.
 *
 * The bootstrap (Tests/bootstrap.php) ensures the shop plugin row is active
 * in the test database before the application boots, so PluginServiceProvider
 * → PluginManager → Plugin::boot() registers routes, policies, and bindings
 * through the normal Laravel boot sequence — no manual wiring needed here.
 *
 * This class only handles:
 *  - Running shop migrations when the tables are absent (first run).
 *  - Wrapping every test in a rolled-back database transaction.
 */
abstract class ShopTestCase extends TestCase
{
    use DatabaseTransactions;

    protected function setUp(): void
    {
        parent::setUp();

        $this->withoutVite();

        // Migrate shop tables if missing (DDL is auto-committed in MySQL,
        // so this is safe to run outside the per-test transaction).
        if (! Schema::hasTable('products')) {
            Artisan::call('migrate', [
                '--path'  => 'plugins/Shop/Database/Migrations',
                '--force' => true,
            ]);
        }
    }
}
