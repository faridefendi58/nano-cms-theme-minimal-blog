<?php

namespace Tests\Feature\Admin;

use App\Core\ThemeManager;
use App\Enums\Role;
use App\Models\User;
use App\Services\Admin\ThemeInstallerService;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Illuminate\Http\UploadedFile;
use PHPUnit\Framework\Attributes\Test;
use RuntimeException;
use Tests\TestCase;
use ZipArchive;

class ThemeUploadTest extends TestCase
{
    use DatabaseTransactions;

    // -----------------------------------------------------------------------
    // Authorization guards
    // -----------------------------------------------------------------------

    #[Test]
    public function guestCannotAccessUploadEndpoint(): void
    {
        $response = $this->post(route('admin.themes.upload'), []);

        $response->assertRedirect(route('login'));
    }

    #[Test]
    public function nonAdminCannotUploadTheme(): void
    {
        $member = User::factory()->create(['role' => Role::Member]);

        $response = $this->actingAs($member)
            ->post(route('admin.themes.upload'), []);

        $response->assertStatus(403);
    }

    // -----------------------------------------------------------------------
    // Validation
    // -----------------------------------------------------------------------

    #[Test]
    public function uploadRequiresAFile(): void
    {
        $admin = User::factory()->create(['role' => Role::Admin]);

        $response = $this->actingAs($admin)
            ->post(route('admin.themes.upload'), []);

        $response->assertSessionHasErrors('theme_zip');
    }

    #[Test]
    public function uploadRejectsNonZipFiles(): void
    {
        $admin = User::factory()->create(['role' => Role::Admin]);
        $file  = UploadedFile::fake()->create('theme.tar', 1024, 'application/x-tar');

        $response = $this->actingAs($admin)
            ->post(route('admin.themes.upload'), ['theme_zip' => $file]);

        $response->assertSessionHasErrors('theme_zip');
    }

    #[Test]
    public function uploadRejectsFilesExceedingMaxSize(): void
    {
        $admin = User::factory()->create(['role' => Role::Admin]);
        // 21 MB — exceeds the 20 MB limit
        $file  = UploadedFile::fake()->create('theme.zip', 21 * 1024, 'application/zip');

        $response = $this->actingAs($admin)
            ->post(route('admin.themes.upload'), ['theme_zip' => $file]);

        $response->assertSessionHasErrors('theme_zip');
    }

    // -----------------------------------------------------------------------
    // Service-level: ThemeInstallerService
    // -----------------------------------------------------------------------

    #[Test]
    public function installerThrowsWhenZipHasNoThemeFile(): void
    {
        $this->expectException(RuntimeException::class);
        $this->expectExceptionMessageMatches('/Theme\.php/');

        $zipPath = $this->createZip(['README.md' => '# Test Theme']);
        $file    = new UploadedFile($zipPath, 'test.zip', 'application/zip', null, true);

        try {
            app(ThemeInstallerService::class)->installFromUpload($file);
        } finally {
            @unlink($zipPath);
        }
    }

    #[Test]
    public function installerThrowsWhenThemeClassDoesNotImplementContract(): void
    {
        $this->expectException(RuntimeException::class);
        $this->expectExceptionMessageMatches('/ThemeContract/');

        $themePhp = '<?php namespace Themes\FakeTheme; class Theme {}';
        $zipPath  = $this->createZip(['Theme.php' => $themePhp]);
        $file     = new UploadedFile($zipPath, 'test.zip', 'application/zip', null, true);

        try {
            app(ThemeInstallerService::class)->installFromUpload($file);
        } finally {
            @unlink($zipPath);
        }
    }

    #[Test]
    public function installerThrowsWhenZipContainsPathTraversal(): void
    {
        $this->expectException(RuntimeException::class);
        $this->expectExceptionMessageMatches('/Unsafe path/');

        /** @var ThemeInstallerService $service */
        $service = app(ThemeInstallerService::class);

        $zipPath = tempnam(sys_get_temp_dir(), 'nano_test_') . '.zip';
        $zip     = new ZipArchive();
        $zip->open($zipPath, ZipArchive::CREATE);
        $zip->addFromString('../../evil.php', '<?php echo "pwned";');
        $zip->close();

        $file = new UploadedFile($zipPath, 'evil.zip', 'application/zip', null, true);

        try {
            $service->installFromUpload($file);
        } finally {
            @unlink($zipPath);
        }
    }

    #[Test]
    public function installerInstallsValidThemeFromUpload(): void
    {
        $themeSlug = 'test-install-theme';
        $themeDir  = base_path('themes/TestInstallTheme');

        // Clean up any leftover fixture from a previous run.
        if (is_dir($themeDir)) {
            $this->removeDirectory($themeDir);
        }

        $themePhp = $this->buildValidThemeStub('TestInstallTheme', $themeSlug);
        $zipPath  = $this->createZip(['Theme.php' => $themePhp]);
        $file     = new UploadedFile($zipPath, 'test-install-theme.zip', 'application/zip', null, true);

        /** @var ThemeInstallerService $service */
        $service = app(ThemeInstallerService::class);

        try {
            $theme = $service->installFromUpload($file);

            $this->assertSame($themeSlug, $theme->slug());
            $this->assertTrue(is_dir($themeDir));
        } finally {
            @unlink($zipPath);
            $this->removeDirectory($themeDir);

            // Reset ThemeManager cache so later tests aren't affected.
            app(ThemeManager::class)->resetCache();
        }
    }

    // -----------------------------------------------------------------------
    // Admin HTTP smoke test — valid ZIP installs and redirects
    // -----------------------------------------------------------------------

    #[Test]
    public function adminCanUploadAndInstallAValidThemeZip(): void
    {
        $admin     = User::factory()->create(['role' => Role::Admin]);
        $themeSlug = 'test-http-theme';
        $themeDir  = base_path('themes/TestHttpTheme');

        if (is_dir($themeDir)) {
            $this->removeDirectory($themeDir);
        }

        $themePhp = $this->buildValidThemeStub('TestHttpTheme', $themeSlug);
        $zipPath  = $this->createZip(['Theme.php' => $themePhp]);
        $file     = new UploadedFile($zipPath, 'test-http-theme.zip', 'application/zip', null, true);

        try {
            $response = $this->actingAs($admin)
                ->post(route('admin.themes.upload'), ['theme_zip' => $file]);

            $response->assertRedirect(route('admin.themes.index'));
            $response->assertSessionHas('success');
        } finally {
            @unlink($zipPath);
            $this->removeDirectory($themeDir);
            app(ThemeManager::class)->resetCache();
        }
    }

    // -----------------------------------------------------------------------
    // Helpers
    // -----------------------------------------------------------------------

    /**
     * Build a minimal valid Theme.php stub that satisfies ThemeContract.
     */
    private function buildValidThemeStub(string $className, string $slug): string
    {
        return <<<PHP
<?php

namespace Themes\\{$className};

use App\\Core\\Contracts\\ThemeContract;

class Theme implements ThemeContract
{
    public function name(): string    { return '{$className}'; }
    public function slug(): string    { return '{$slug}'; }
    public function version(): string { return '1.0.0'; }
    public function viewPath(): string     { return __DIR__ . '/views'; }
    public function assetManifest(): string { return ''; }
    /** @return array<string, mixed> */
    public function config(): array   { return []; }
    /** @return array<int, array{slug: string, title: string, content?: string}> */
    public function pages(): array    { return []; }
    public function install(): void   {}
    public function cmsRequires(): string { return '>=1.0.0'; }
    public function upgrade(string \$fromVersion): void {}
    /** @return array<int, string> */
    public function requiredPlugins(): array { return []; }
}
PHP;
    }

    /**
     * Create a ZIP archive in the system temp directory.
     *
     * @param array<string, string> $files Filename → content map
     */
    private function createZip(array $files): string
    {
        $path = tempnam(sys_get_temp_dir(), 'nano_test_') . '.zip';
        $zip  = new ZipArchive();
        $zip->open($path, ZipArchive::CREATE);

        foreach ($files as $name => $content) {
            $zip->addFromString($name, $content);
        }

        $zip->close();

        return $path;
    }

    /**
     * Recursively remove a directory.
     */
    private function removeDirectory(string $dir): void
    {
        if (!is_dir($dir)) {
            return;
        }

        foreach (scandir($dir) ?: [] as $entry) {
            if ($entry === '.' || $entry === '..') {
                continue;
            }

            $path = $dir . DIRECTORY_SEPARATOR . $entry;
            is_dir($path) ? $this->removeDirectory($path) : unlink($path);
        }

        rmdir($dir);
    }
}
