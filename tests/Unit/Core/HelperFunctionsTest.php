<?php

namespace Tests\Unit\Core;

use Illuminate\Foundation\Testing\DatabaseTransactions;
use PHPUnit\Framework\Attributes\Test;
use Tests\TestCase;

class HelperFunctionsTest extends TestCase
{
    use DatabaseTransactions;

    #[Test]
    public function pluginsPathReturnsPluginsBaseDirectoryWithNoArgument(): void
    {
        $this->assertSame(base_path('plugins'), plugins_path());
    }

    #[Test]
    public function pluginsPathAppendsSubPathToPluginsBase(): void
    {
        $this->assertSame(base_path('plugins/Blog'), plugins_path('Blog'));
        $this->assertSame(base_path('plugins/Blog/routes'), plugins_path('Blog/routes'));
    }

    #[Test]
    public function pluginsPathStripsLeadingSlashFromSubPath(): void
    {
        $this->assertSame(base_path('plugins/Blog'), plugins_path('/Blog'));
    }

    #[Test]
    public function themesPathReturnsThemesBaseDirectoryWithNoArgument(): void
    {
        $this->assertSame(base_path('themes'), themes_path());
    }

    #[Test]
    public function themesPathAppendsSubPathToThemesBase(): void
    {
        $this->assertSame(base_path('themes/TraderMentor'), themes_path('TraderMentor'));
        $this->assertSame(
            base_path('themes/TraderMentor/views'),
            themes_path('TraderMentor/views')
        );
    }

    #[Test]
    public function themesPathStripsLeadingSlashFromSubPath(): void
    {
        $this->assertSame(base_path('themes/TraderMentor'), themes_path('TraderMentor'));
    }
}
