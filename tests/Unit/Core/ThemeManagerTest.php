<?php

namespace Tests\Unit\Core;

use App\Core\NullTheme;
use App\Core\ThemeManager;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Illuminate\Support\Facades\DB;
use PHPUnit\Framework\Attributes\Test;
use Tests\TestCase;

class ThemeManagerTest extends TestCase
{
    use DatabaseTransactions;

    #[Test]
    public function activeReturnsNullThemeWhenActiveThemeConfigIsEmpty(): void
    {
        DB::table('themes')->update(['is_active' => false]);
        DB::table('settings')->where('key', 'active_theme')->delete();
        config(['platform.active_theme' => '']);

        $manager = new ThemeManager();

        $this->assertInstanceOf(NullTheme::class, $manager->active());
    }

    #[Test]
    public function activeReturnsNullThemeWhenConfiguredThemeClassDoesNotExist(): void
    {
        DB::table('themes')->update(['is_active' => false]);
        DB::table('settings')->where('key', 'active_theme')->delete();
        config(['platform.active_theme' => 'nonexistent-theme']);

        $manager = new ThemeManager();

        $this->assertInstanceOf(NullTheme::class, $manager->active());
    }

    #[Test]
    public function activeResultsAreCachedOnSubsequentCalls(): void
    {
        config(['platform.active_theme' => '']);

        $manager = new ThemeManager();

        $first  = $manager->active();
        $second = $manager->active();

        $this->assertSame($first, $second);
    }

    #[Test]
    public function nullThemeReturnsSafeEmptyDefaults(): void
    {
        $theme = new NullTheme();

        $this->assertSame('Core (no theme)', $theme->name());
        $this->assertSame('', $theme->slug());
        $this->assertSame('0.0.0', $theme->version());
        $this->assertSame('', $theme->viewPath());
        $this->assertSame('', $theme->assetManifest());
        $this->assertSame([], $theme->config());
    }

    #[Test]
    public function assetManifestFallsBackToCorePublicBuildManifest(): void
    {
        config(['platform.active_theme' => '']);

        $manager = new ThemeManager();

        $this->assertSame(public_path('build/manifest.json'), $manager->assetManifest());
    }

    #[Test]
    public function applyToViewFinderDoesNotThrowWhenThemeHasEmptyViewPath(): void
    {
        $this->expectNotToPerformAssertions();

        config(['platform.active_theme' => '']);

        (new ThemeManager())->applyToViewFinder();
    }
}
