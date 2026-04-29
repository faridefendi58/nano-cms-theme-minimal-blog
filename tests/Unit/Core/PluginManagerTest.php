<?php

namespace Tests\Unit\Core;

use App\Core\PluginManager;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Illuminate\Support\Facades\DB;
use PHPUnit\Framework\Attributes\Test;
use Plugins\Blog\Plugin as BlogPlugin;
use Tests\TestCase;

class PluginManagerTest extends TestCase
{
    use DatabaseTransactions;

    #[Test]
    public function discoverFindsBlogPlugin(): void
    {
        $manager = new PluginManager();

        $plugins = $manager->discover();

        $this->assertFalse($plugins->isEmpty());
        $this->assertTrue(
            $plugins->contains(fn ($p) => $p->slug() === 'blog'),
        );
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
    public function activeReturnsBlogWhenPluginIsSeededAndActive(): void
    {
        $manager = new PluginManager();

        $active = $manager->active();

        $this->assertFalse($active->isEmpty());
        $this->assertTrue(
            $active->contains(fn ($p) => $p->slug() === 'blog'),
        );
    }

    #[Test]
    public function activeExcludesBlogWhenMarkedInactive(): void
    {
        DB::table('plugins')->where('slug', 'blog')->update(['is_active' => false]);

        $manager = new PluginManager();

        $this->assertFalse(
            $manager->active()->contains(fn ($p) => $p->slug() === 'blog'),
        );
    }

    #[Test]
    public function activeExcludesPluginsNotPresentInDatabase(): void
    {
        // Remove blog from DB so the discovered plugin has no DB record.
        DB::table('plugins')->where('slug', 'blog')->delete();

        $manager = new PluginManager();

        $this->assertFalse(
            $manager->active()->contains(fn ($p) => $p->slug() === 'blog'),
        );
    }

    #[Test]
    public function discoverReturnsBlogPluginInstance(): void
    {
        $manager = new PluginManager();

        $plugin = $manager->discover()->first(fn ($p) => $p->slug() === 'blog');

        $this->assertInstanceOf(BlogPlugin::class, $plugin);
        $this->assertSame('Blog', $plugin->name());
        $this->assertSame('1.0.0', $plugin->version());
        $this->assertSame([], $plugin->requires());
    }

    #[Test]
    public function bootAllCompletesWithoutExceptionWhenNoPluginsAreActive(): void
    {
        $this->expectNotToPerformAssertions();

        DB::table('plugins')->update(['is_active' => false]);

        (new PluginManager())->bootAll();
    }
}
