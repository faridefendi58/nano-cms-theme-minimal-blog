<?php

namespace Tests\Feature\Admin;

use App\Enums\Role;
use App\Models\User;
use App\Services\Admin\ThemeMarketplaceService;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;
use PHPUnit\Framework\Attributes\Test;
use Tests\TestCase;

class ThemeMarketplaceTest extends TestCase
{
    use DatabaseTransactions;

    protected function setUp(): void
    {
        parent::setUp();
        $this->withoutVite();
    }

    // -----------------------------------------------------------------------
    // Authorization guards
    // -----------------------------------------------------------------------

    #[Test]
    public function guestCannotViewMarketplace(): void
    {
        $response = $this->get(route('admin.themes.marketplace'));

        $response->assertRedirect(route('login'));
    }

    #[Test]
    public function nonAdminCannotViewMarketplace(): void
    {
        $member = User::factory()->create(['role' => Role::Member]);

        $response = $this->actingAs($member)->get(route('admin.themes.marketplace'));

        $response->assertStatus(403);
    }

    #[Test]
    public function adminCanViewMarketplacePage(): void
    {
        Http::fake([
            '*' => Http::response($this->sampleRegistry(), 200),
        ]);

        $admin = User::factory()->create(['role' => Role::Admin]);

        $response = $this->actingAs($admin)->get(route('admin.themes.marketplace'));

        $response->assertStatus(200);
        $response->assertViewHas('available');
        $response->assertViewHas('installedSlugs');
    }

    // -----------------------------------------------------------------------
    // Content rendering
    // -----------------------------------------------------------------------

    #[Test]
    public function marketplacePageShowsThemesFromRegistry(): void
    {
        Http::fake([
            '*' => Http::response($this->sampleRegistry(), 200),
        ]);

        // Clear any previously cached data so the fake HTTP response is used.
        Cache::forget('nano_theme_marketplace_registry');

        $admin = User::factory()->create(['role' => Role::Admin]);

        $response = $this->actingAs($admin)->get(route('admin.themes.marketplace'));

        $response->assertStatus(200);
        $response->assertSee('Sample Theme One');
        $response->assertSee('Sample Theme Two');
    }

    #[Test]
    public function marketplaceShowsEmptyStateWhenRegistryIsUnavailable(): void
    {
        Http::fake([
            '*' => Http::response(null, 503),
        ]);

        Cache::forget('nano_theme_marketplace_registry');

        $admin = User::factory()->create(['role' => Role::Admin]);

        $response = $this->actingAs($admin)->get(route('admin.themes.marketplace'));

        $response->assertStatus(200);
        $response->assertSee('No themes found in the marketplace');
    }

    // -----------------------------------------------------------------------
    // Marketplace install endpoint guards
    // -----------------------------------------------------------------------

    #[Test]
    public function guestCannotInstallFromMarketplace(): void
    {
        $response = $this->post(route('admin.themes.marketplace.install', 'some-theme'));

        $response->assertRedirect(route('login'));
    }

    #[Test]
    public function nonAdminCannotInstallFromMarketplace(): void
    {
        $member = User::factory()->create(['role' => Role::Member]);

        $response = $this->actingAs($member)
            ->post(route('admin.themes.marketplace.install', 'some-theme'));

        $response->assertStatus(403);
    }

    #[Test]
    public function installReturnsErrorWhenSlugNotInRegistry(): void
    {
        Http::fake([
            '*' => Http::response($this->sampleRegistry(), 200),
        ]);

        Cache::forget('nano_theme_marketplace_registry');

        $admin = User::factory()->create(['role' => Role::Admin]);

        $response = $this->actingAs($admin)
            ->post(route('admin.themes.marketplace.install', 'non-existent-slug'));

        $response->assertRedirect();
        $response->assertSessionHas('error');
    }

    // -----------------------------------------------------------------------
    // Cache refresh
    // -----------------------------------------------------------------------

    #[Test]
    public function guestCannotRefreshMarketplaceCache(): void
    {
        $response = $this->post(route('admin.themes.marketplace.refresh'));

        $response->assertRedirect(route('login'));
    }

    #[Test]
    public function adminCanRefreshMarketplaceCache(): void
    {
        $admin = User::factory()->create(['role' => Role::Admin]);

        Cache::put('nano_theme_marketplace_registry', []);

        $response = $this->actingAs($admin)
            ->post(route('admin.themes.marketplace.refresh'));

        $response->assertRedirect(route('admin.themes.marketplace'));
        $response->assertSessionHas('success');
        $this->assertFalse(Cache::has('nano_theme_marketplace_registry'));
    }

    // -----------------------------------------------------------------------
    // ThemeMarketplaceService unit-style
    // -----------------------------------------------------------------------

    #[Test]
    public function serviceReturnsEmptyCollectionWhenRegistryUrlIsBlank(): void
    {
        config(['platform.theme_marketplace_url' => '']);
        Cache::forget('nano_theme_marketplace_registry');

        $service   = new ThemeMarketplaceService();
        $available = $service->fetchAvailable();

        $this->assertTrue($available->isEmpty());
    }

    #[Test]
    public function serviceFiltersOutMalformedEntries(): void
    {
        $malformed = [
            ['slug' => 'valid-theme', 'name' => 'Valid', 'download_url' => 'https://example.com/theme.zip'],
            ['name' => 'Missing Slug'],   // no slug
            'not-an-array',               // wrong type
            ['slug' => 'no-download'],    // no download_url
        ];

        Http::fake([
            '*' => Http::response($malformed, 200),
        ]);

        Cache::forget('nano_theme_marketplace_registry');

        $service   = new ThemeMarketplaceService();
        $available = $service->fetchAvailable();

        $this->assertCount(1, $available);
        $this->assertSame('valid-theme', $available->first()['slug'] ?? null);
    }

    #[Test]
    public function findBySlugReturnsNullForUnknownSlug(): void
    {
        Http::fake([
            '*' => Http::response($this->sampleRegistry(), 200),
        ]);

        Cache::forget('nano_theme_marketplace_registry');

        $service = new ThemeMarketplaceService();

        $this->assertNull($service->findBySlug('does-not-exist'));
    }

    #[Test]
    public function findBySlugReturnsCorrectEntry(): void
    {
        Http::fake([
            '*' => Http::response($this->sampleRegistry(), 200),
        ]);

        Cache::forget('nano_theme_marketplace_registry');

        $service = new ThemeMarketplaceService();
        $entry   = $service->findBySlug('sample-theme-one');

        $this->assertNotNull($entry);
        $this->assertSame('Sample Theme One', $entry['name'] ?? null);
    }

    // -----------------------------------------------------------------------
    // Helpers
    // -----------------------------------------------------------------------

    /**
     * @return list<array<string, mixed>>
     */
    private function sampleRegistry(): array
    {
        return [
            [
                'slug'         => 'sample-theme-one',
                'name'         => 'Sample Theme One',
                'description'  => 'A sample marketplace theme.',
                'version'      => '1.0.0',
                'author'       => 'Test Author',
                'preview_url'  => '',
                'download_url' => 'https://example.com/sample-theme-one.zip',
                'requires_cms' => '>=1.0.0',
                'tags'         => ['blog'],
            ],
            [
                'slug'         => 'sample-theme-two',
                'name'         => 'Sample Theme Two',
                'description'  => 'Another sample theme.',
                'version'      => '2.0.0',
                'author'       => 'Another Author',
                'preview_url'  => '',
                'download_url' => 'https://example.com/sample-theme-two.zip',
                'requires_cms' => '>=1.0.0',
                'tags'         => ['minimal'],
            ],
        ];
    }
}
