<?php

namespace Tests\Unit\Core;

use App\Core\PluginManager;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Illuminate\Support\Facades\DB;
use PHPUnit\Framework\Attributes\Test;
use Tests\TestCase;

class PluginManagerTest extends TestCase
{
    use DatabaseTransactions;

    #[Test]
    public function discoverReturnsEmptyCollectionWhenPluginsDirIsAbsent(): void
    {
        if (is_dir(base_path('plugins'))) {
            $this->markTestSkipped('plugins/ directory exists — Phase 2+ covers this.');
        }

        $manager = new PluginManager();

        $this->assertTrue($manager->discover()->isEmpty());
    }

    #[Test]
    public function discoverResultsAreCachedOnSubsequentCalls(): void
    {
        $manager = new PluginManager();

        $first  = $manager->discover();
        $second = $manager->discover();

        $this->assertSame($first, $second);
    }

    #[Test]
    public function activeReturnsEmptyCollectionWhenTableHasNoRecords(): void
    {
        $manager = new PluginManager();

        $this->assertTrue($manager->active()->isEmpty());
    }

    #[Test]
    public function activeReturnsEmptyCollectionWhenDbRecordExistsButNoPluginClassIsDiscovered(): void
    {
        DB::table('plugins')->insert([
            'slug'         => 'blog',
            'name'         => 'Blog',
            'version'      => '1.0.0',
            'is_active'    => true,
            'installed_at' => now(),
            'created_at'   => now(),
            'updated_at'   => now(),
        ]);

        $manager = new PluginManager();

        // No Plugin.php files exist, so discover() finds nothing.
        // active() must therefore return empty regardless of the DB record.
        $this->assertTrue($manager->active()->isEmpty());
    }

    #[Test]
    public function activeReturnsEmptyCollectionWhenDbRecordIsInactive(): void
    {
        DB::table('plugins')->insert([
            'slug'         => 'membership',
            'name'         => 'Membership',
            'version'      => '1.0.0',
            'is_active'    => false,
            'installed_at' => now(),
            'created_at'   => now(),
            'updated_at'   => now(),
        ]);

        $manager = new PluginManager();

        $this->assertTrue($manager->active()->isEmpty());
    }

    #[Test]
    public function bootAllCompletesWithoutExceptionWhenNoPluginsAreActive(): void
    {
        $this->expectNotToPerformAssertions();

        (new PluginManager())->bootAll();
    }
}
