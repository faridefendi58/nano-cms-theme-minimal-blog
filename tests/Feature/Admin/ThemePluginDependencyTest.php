<?php

namespace Tests\Feature\Admin;

use App\Core\Contracts\PluginContract;
use App\Core\Contracts\ThemeContract;
use App\Core\PluginManager;
use App\Core\ThemeManager;
use App\Enums\Role;
use App\Models\User;
use App\Services\Admin\ThemePluginDependencyService;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use PHPUnit\Framework\Attributes\Test;
use Tests\TestCase;

class ThemePluginDependencyTest extends TestCase
{
    use DatabaseTransactions;

    // -----------------------------------------------------------------------
    // ThemeContract::requiredPlugins() — unit level
    // -----------------------------------------------------------------------

    #[Test]
    public function traderMentorThemeDeclaresRequiredPlugins(): void
    {
        $theme = $this->resolveTheme('trader-mentor');

        $this->assertSame(['blog', 'membership'], $theme->requiredPlugins());
    }

    #[Test]
    public function minimalBlogThemeDeclaresRequiredPlugins(): void
    {
        $theme = $this->resolveTheme('minimal-blog');

        $this->assertSame(['blog'], $theme->requiredPlugins());
    }

    // -----------------------------------------------------------------------
    // ThemePluginDependencyService — unit level
    // -----------------------------------------------------------------------

    #[Test]
    public function analyseReturnsEmptyForThemeWithNoDependencies(): void
    {
        $theme      = $this->makeThemeStub([]);
        $service    = $this->makeService(discovered: [], active: []);

        $this->assertSame([], $service->analyse($theme));
    }

    #[Test]
    public function analyseMarksActivePluginsCorrectly(): void
    {
        $theme   = $this->makeThemeStub(['blog']);
        $service = $this->makeService(discovered: ['blog'], active: ['blog']);

        $result = $service->analyse($theme);

        $this->assertSame('active', $result['blog']);
    }

    #[Test]
    public function analyseMarksInstalledButInactivePluginsAsWillEnable(): void
    {
        $theme   = $this->makeThemeStub(['blog']);
        $service = $this->makeService(discovered: ['blog'], active: []);

        $result = $service->analyse($theme);

        $this->assertSame('will_enable', $result['blog']);
    }

    #[Test]
    public function analyseMarksMissingPluginsCorrectly(): void
    {
        $theme   = $this->makeThemeStub(['blog']);
        $service = $this->makeService(discovered: [], active: []);

        $result = $service->analyse($theme);

        $this->assertSame('missing', $result['blog']);
    }

    #[Test]
    public function isSatisfiedReturnsTrueWhenAllDepsAreActiveOrWillEnable(): void
    {
        $theme   = $this->makeThemeStub(['blog', 'membership']);
        $service = $this->makeService(discovered: ['blog', 'membership'], active: ['blog']);

        $this->assertTrue($service->isSatisfied($theme));
    }

    #[Test]
    public function isSatisfiedReturnsFalseWhenADepIsMissing(): void
    {
        $theme   = $this->makeThemeStub(['blog', 'membership']);
        $service = $this->makeService(discovered: ['blog'], active: ['blog']);

        $this->assertFalse($service->isSatisfied($theme));
    }

    #[Test]
    public function missingReturnsSlugsThatAreNotDiscoverable(): void
    {
        $theme   = $this->makeThemeStub(['blog', 'membership']);
        $service = $this->makeService(discovered: ['blog'], active: ['blog']);

        $this->assertSame(['membership'], $service->missing($theme));
    }

    // -----------------------------------------------------------------------
    // HTTP — activate endpoint enforces dependencies
    // -----------------------------------------------------------------------

    #[Test]
    public function activatingThemeWithMissingPluginIsBlocked(): void
    {
        $admin = User::factory()->create(['role' => Role::Admin]);

        // Bind a ThemeManager whose active theme requires a plugin that is not discoverable.
        $theme   = $this->makeThemeStub(['nonexistent-plugin'], 'dep-test-theme', 'Dep Test Theme');
        $manager = $this->createMock(ThemeManager::class);
        $manager->method('discover')->willReturn(collect([$theme]));
        $manager->method('active')->willReturn($theme);
        $this->app->instance(ThemeManager::class, $manager);

        // PluginManager has no plugins at all.
        $pm = $this->createMock(PluginManager::class);
        $pm->method('discover')->willReturn(collect());
        $pm->method('active')->willReturn(collect());
        $this->app->instance(PluginManager::class, $pm);
        $this->app->instance(ThemePluginDependencyService::class, new ThemePluginDependencyService($pm));

        $response = $this->actingAs($admin)
            ->post(route('admin.themes.activate', 'dep-test-theme'));

        $response->assertSessionHas('error');
        $this->assertStringContainsString(
            'nonexistent-plugin',
            (string) $response->getSession()->get('error')
        );
    }

    #[Test]
    public function activatingThemeWithAllDepsActiveProceedsSuccessfully(): void
    {
        $admin = User::factory()->create(['role' => Role::Admin]);

        // Theme with no plugin requirements.
        $theme   = $this->makeThemeStub([], 'nodep-theme', 'No Dep Theme');
        $manager = $this->createMock(ThemeManager::class);
        $manager->method('discover')->willReturn(collect([$theme]));
        $manager->method('active')->willReturn($theme);
        $this->app->instance(ThemeManager::class, $manager);

        $pm = $this->createMock(PluginManager::class);
        $pm->method('discover')->willReturn(collect());
        $pm->method('active')->willReturn(collect());
        $this->app->instance(PluginManager::class, $pm);
        $this->app->instance(ThemePluginDependencyService::class, new ThemePluginDependencyService($pm));

        $response = $this->actingAs($admin)
            ->post(route('admin.themes.activate', 'nodep-theme'));

        $response->assertSessionHas('success');
        $response->assertSessionMissing('error');
    }

    #[Test]
    public function activatingThemeAutoEnablesInactiveButInstalledPlugins(): void
    {
        $admin = User::factory()->create(['role' => Role::Admin]);

        // Theme requires 'blog'; it is discoverable but inactive.
        $theme   = $this->makeThemeStub(['blog'], 'auto-enable-theme', 'Auto Enable Theme');
        $manager = $this->createMock(ThemeManager::class);
        $manager->method('discover')->willReturn(collect([$theme]));
        $manager->method('active')->willReturn($theme);
        $this->app->instance(ThemeManager::class, $manager);

        $blogPlugin = $this->makePluginStub('blog', 'Blog');

        $pm = $this->createMock(PluginManager::class);
        $pm->method('discover')->willReturn(collect([$blogPlugin]));
        $pm->method('active')->willReturn(collect()); // inactive
        $pm->expects($this->once())->method('toggle')->with('blog', true);
        $this->app->instance(PluginManager::class, $pm);
        $this->app->instance(ThemePluginDependencyService::class, new ThemePluginDependencyService($pm));

        $response = $this->actingAs($admin)
            ->post(route('admin.themes.activate', 'auto-enable-theme'));

        $response->assertSessionHas('success');
        $this->assertStringContainsString(
            'automatically enabled',
            (string) $response->getSession()->get('success')
        );
    }

    // -----------------------------------------------------------------------
    // View — dependency badges rendered on theme cards
    // -----------------------------------------------------------------------

    #[Test]
    public function themesIndexShowsDependencyBadgesForThemesWithRequirements(): void
    {
        $admin = User::factory()->create(['role' => Role::Admin]);

        $theme   = $this->makeThemeStub(['blog'], 'badge-theme', 'Badge Theme');
        $manager = $this->createMock(ThemeManager::class);
        $manager->method('discover')->willReturn(collect([$theme]));
        $manager->method('active')->willReturn($theme);
        $this->app->instance(ThemeManager::class, $manager);

        $pm = $this->createMock(PluginManager::class);
        $pm->method('discover')->willReturn(collect());
        $pm->method('active')->willReturn(collect());
        $this->app->instance(PluginManager::class, $pm);
        $this->app->instance(ThemePluginDependencyService::class, new ThemePluginDependencyService($pm));

        $response = $this->withoutVite()
            ->actingAs($admin)
            ->get(route('admin.themes.index'));

        $response->assertOk();
        $response->assertSee('Requires:');
        $response->assertSee('Blog', false);
    }

    #[Test]
    public function themesIndexShowsUnmetDepBannerForActiveThemeWithMissingPlugin(): void
    {
        $admin = User::factory()->create(['role' => Role::Admin]);

        $theme   = $this->makeThemeStub(['missing-plugin'], 'warn-theme', 'Warn Theme');
        $manager = $this->createMock(ThemeManager::class);
        $manager->method('discover')->willReturn(collect([$theme]));
        $manager->method('active')->willReturn($theme);
        $this->app->instance(ThemeManager::class, $manager);

        $pm = $this->createMock(PluginManager::class);
        $pm->method('discover')->willReturn(collect());
        $pm->method('active')->willReturn(collect());
        $this->app->instance(PluginManager::class, $pm);
        $this->app->instance(ThemePluginDependencyService::class, new ThemePluginDependencyService($pm));

        $response = $this->withoutVite()
            ->actingAs($admin)
            ->get(route('admin.themes.index'));

        $response->assertOk();
        $response->assertSee('Plugin dependencies missing');
        $response->assertSee('missing-plugin');
    }

    // -----------------------------------------------------------------------
    // Helpers
    // -----------------------------------------------------------------------

    /**
     * Resolve a real theme instance discovered by ThemeManager.
     */
    private function resolveTheme(string $slug): ThemeContract
    {
        /** @var ThemeManager $manager */
        $manager = $this->app->make(ThemeManager::class);

        $theme = $manager->discover()
            ->first(fn (ThemeContract $t) => $t->slug() === $slug);

        $this->assertNotNull($theme, "Theme [{$slug}] not found in themes/ directory.");

        return $theme;
    }

    /**
     * Build a minimal anonymous ThemeContract stub.
     *
     * @param array<int, string> $requiredPlugins
     */
    private function makeThemeStub(
        array $requiredPlugins,
        string $slug = 'stub-theme',
        string $name = 'Stub Theme',
    ): ThemeContract {
        return new class ($requiredPlugins, $slug, $name) implements ThemeContract {
            /** @param array<int, string> $requiredPlugins */
            public function __construct(
                private readonly array $requiredPlugins,
                private readonly string $slugValue,
                private readonly string $nameValue,
            ) {
            }

            public function name(): string
            {
                return $this->nameValue;
            }
            public function slug(): string
            {
                return $this->slugValue;
            }
            public function version(): string
            {
                return '1.0.0';
            }
            public function viewPath(): string
            {
                return '';
            }
            public function assetManifest(): string
            {
                return '';
            }
            /** @return array<string, mixed> */
            public function config(): array
            {
                return [];
            }
            /** @return array<int, array{slug: string, title: string, content?: string}> */
            public function pages(): array
            {
                return [];
            }
            public function install(): void
            {
            }
            public function cmsRequires(): string
            {
                return '>=1.0.0';
            }
            public function upgrade(string $fromVersion): void
            {
            }
            /** @return array<int, string> */
            public function requiredPlugins(): array
            {
                return $this->requiredPlugins;
            }
        };
    }

    /**
     * Build an anonymous PluginContract stub for mocking.
     */
    private function makePluginStub(string $slug, string $name): PluginContract
    {
        return new class ($slug, $name) implements PluginContract {
            public function __construct(
                private readonly string $slugValue,
                private readonly string $nameValue,
            ) {
            }

            public function name(): string
            {
                return $this->nameValue;
            }
            public function slug(): string
            {
                return $this->slugValue;
            }
            public function version(): string
            {
                return '1.0.0';
            }
            public function boot(): void
            {
            }
            public function install(): void
            {
            }
            public function deactivate(): void
            {
            }
            /** @return array<string> */
            public function requires(): array
            {
                return [];
            }
            public function cmsRequires(): string
            {
                return '>=1.0.0';
            }
            public function upgrade(string $fromVersion): void
            {
            }
            /** @return array<int, array{title: string, adminOnly?: bool, items: array<int, array{label: string, route: string, pattern: string, icon: string}>}> */
            public function adminMenu(): array
            {
                return [];
            }
            /** @return array<int, array{label: string, route: string, pattern: string, authOnly?: bool}> */
            public function navMenu(): array
            {
                return [];
            }
        };
    }

    /**
     * Build a ThemePluginDependencyService backed by a mock PluginManager.
     *
     * @param list<string> $discovered  Slugs of discoverable (installed) plugins.
     * @param list<string> $active      Slugs of currently-active plugins.
     */
    private function makeService(array $discovered, array $active): ThemePluginDependencyService
    {
        $discoverCollection = collect(
            array_map(fn (string $s) => $this->makePluginStub($s, ucfirst($s)), $discovered)
        );
        $activeCollection = collect(
            array_map(fn (string $s) => $this->makePluginStub($s, ucfirst($s)), $active)
        );

        $pm = $this->createMock(PluginManager::class);
        $pm->method('discover')->willReturn($discoverCollection);
        $pm->method('active')->willReturn($activeCollection);

        return new ThemePluginDependencyService($pm);
    }
}
