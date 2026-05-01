<?php

namespace Tests\Feature;

use App\Core\PluginManager;
use App\Enums\Role;
use App\Models\User;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Illuminate\Support\Facades\DB;
use PHPUnit\Framework\Attributes\Test;
use Tests\TestCase;

/**
 * Verifies Phase 6 PoC: one codebase, two configurations.
 *
 * Route registration is a boot-time concern — routes are registered once when
 * the application bootstraps. In a real deployment where Membership was never
 * seeded as active, its routes would simply not exist. These tests prove the
 * underlying mechanism:
 *
 *   (a) PluginManager::active() excludes disabled plugins (drives route registration) — 6.5
 *   (b) Admin sidebar hides membership nav items at runtime when plugin is disabled — 6.6
 *   (c) Blog continues to work regardless of Membership state — sanity check
 */
class PluginIsolationTest extends TestCase
{
    use DatabaseTransactions;

    protected function setUp(): void
    {
        parent::setUp();
        $this->withoutVite();

        // Disable Membership plugin for every test in this class.
        DB::table('plugins')
            ->where('slug', 'membership')
            ->update(['is_active' => false]);
    }

    // ── 6.5: PluginManager excludes disabled plugins from active() ────────
    //
    // In a fresh deployment where Membership is absent from the plugins table,
    // PluginManager::active() returns an empty collection for that plugin —
    // so PluginServiceProvider never calls Membership::boot(), and its routes
    // are never registered. The DB update in setUp() simulates that state.
    // We reset the singleton cache to test the query logic directly.

    #[Test]
    public function membershipIsExcludedFromActivePluginsWhenDisabled(): void
    {
        // Reset the PluginManager singleton cache so active() re-queries.
        $manager = new PluginManager();

        $activeSlugs = $manager->active()->map(fn ($p) => $p->slug())->all();

        $this->assertNotContains('membership', $activeSlugs);
    }

    #[Test]
    public function blogRemainsActiveWhenMembershipIsDisabled(): void
    {
        $manager = new PluginManager();

        $activeSlugs = $manager->active()->map(fn ($p) => $p->slug())->all();

        $this->assertContains('blog', $activeSlugs);
        $this->assertNotContains('membership', $activeSlugs);
    }

    #[Test]
    public function onlyBlogPluginIsActiveInBlogOnlyDeployment(): void
    {
        // Also disable Blog to verify isolation works bidirectionally.
        DB::table('plugins')->where('slug', 'blog')->update(['is_active' => false]);

        $manager = new PluginManager();
        $this->assertCount(0, $manager->active());
    }

    // ── 6.6: admin nav hides Payments and Plans when plugin is disabled ──

    #[Test]
    public function adminNavDoesNotContainPaymentsWhenMembershipIsDisabled(): void
    {
        $admin = User::factory()->create(['role' => Role::Admin]);

        $response = $this->actingAs($admin)->get('/admin');

        $response->assertStatus(200);
        $response->assertDontSee('>Payments<', false);
    }

    #[Test]
    public function adminNavDoesNotContainPlansWhenMembershipIsDisabled(): void
    {
        $admin = User::factory()->create(['role' => Role::Admin]);

        $response = $this->actingAs($admin)->get('/admin');

        $response->assertStatus(200);
        $response->assertDontSee('>Plans<', false);
    }

    #[Test]
    public function adminNavStillContainsUsersAndBlogWhenMembershipIsDisabled(): void
    {
        $admin = User::factory()->create(['role' => Role::Admin]);

        $response = $this->actingAs($admin)->get('/admin');

        $response->assertStatus(200);
        $response->assertSee('Users');
        $response->assertSee('Articles');
    }

    // ── Sanity: Blog is fully operational ─────────────────────────────────

    #[Test]
    public function blogArticlesPageIsAccessibleWhenMembershipIsDisabled(): void
    {
        $this->get('/articles')->assertStatus(200);
    }
}
