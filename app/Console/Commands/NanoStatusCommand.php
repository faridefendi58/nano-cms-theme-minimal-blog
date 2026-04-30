<?php

namespace App\Console\Commands;

use App\Core\PluginManager;
use App\Core\ThemeManager;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;

/**
 * Displays the current health/version state of all Nano CMS components.
 *
 * Usage:
 *   php artisan nano:status
 */
class NanoStatusCommand extends Command
{
    protected $signature = 'nano:status';

    protected $description = 'Show the version and upgrade status of Nano CMS core, plugins, and themes.';

    public function handle(PluginManager $pluginManager, ThemeManager $themeManager): int
    {
        $cmsVersion     = (string) config('platform.version', '1.0.0');
        $phpVersion     = PHP_VERSION;
        $laravelVersion = app()->version();

        $this->newLine();
        $this->components->twoColumnDetail('<options=bold>Nano CMS</>', $cmsVersion);
        $this->components->twoColumnDetail('PHP', $phpVersion);
        $this->components->twoColumnDetail('Laravel', $laravelVersion);
        $this->newLine();

        // ── Plugins ───────────────────────────────────────────────────────────
        $this->line('  <options=bold>Plugins</>');
        $pluginRows = [];

        foreach ($pluginManager->discover() as $plugin) {
            $dbRow     = DB::table('plugins')->where('slug', $plugin->slug())->first();
            $dbVersion = $dbRow !== null ? (string) $dbRow->version : '—';
            $isActive  = $dbRow !== null && (bool) $dbRow->is_active;
            $constraint = $plugin->cmsRequires();

            $pluginRows[] = [
                $plugin->slug(),
                $plugin->name(),
                $plugin->version(),
                $dbVersion,
                $this->renderVersionStatus($plugin->version(), $dbVersion),
                $constraint !== '' ? $constraint : '<fg=gray>any</>',
                $this->renderCompatibility($cmsVersion, $constraint),
                $isActive ? '<fg=green>active</>' : '<fg=yellow>inactive</>',
            ];
        }

        $this->table(
            ['Slug', 'Name', 'Code', 'DB', 'Status', 'Req. CMS', 'Compat', 'State'],
            $pluginRows,
        );

        // ── Themes ────────────────────────────────────────────────────────────
        $this->newLine();
        $this->line('  <options=bold>Themes</>');
        $themeRows = [];

        foreach ($themeManager->discover() as $theme) {
            $dbRow     = DB::table('themes')->where('slug', $theme->slug())->first();
            $dbVersion = $dbRow !== null ? (string) $dbRow->version : '—';
            $isActive  = $dbRow !== null && (bool) $dbRow->is_active;
            $constraint = $theme->cmsRequires();

            $themeRows[] = [
                $theme->slug(),
                $theme->name(),
                $theme->version(),
                $dbVersion,
                $this->renderVersionStatus($theme->version(), $dbVersion),
                $constraint !== '' ? $constraint : '<fg=gray>any</>',
                $this->renderCompatibility($cmsVersion, $constraint),
                $isActive ? '<fg=green>active</>' : '<fg=yellow>inactive</>',
            ];
        }

        $this->table(
            ['Slug', 'Name', 'Code', 'DB', 'Status', 'Req. CMS', 'Compat', 'State'],
            $themeRows,
        );

        $this->newLine();

        return self::SUCCESS;
    }

    private function renderVersionStatus(string $codeVersion, string $dbVersion): string
    {
        if ($dbVersion === '—') {
            return '<fg=yellow>not installed</>';
        }

        return match (version_compare($codeVersion, $dbVersion)) {
            0  => '<fg=green>✔ up-to-date</>',
            1  => '<fg=yellow>⬆ upgrade pending</>',
            default => '<fg=red>↓ downgrade detected</>',
        };
    }

    private function renderCompatibility(string $cmsVersion, string $constraint): string
    {
        if ($constraint === '') {
            return '<fg=green>✔</>';
        }

        return $this->satisfiesConstraint($cmsVersion, $constraint)
            ? '<fg=green>✔</>'
            : '<fg=red>✘</>';
    }

    /**
     * Evaluate a simple version constraint of the form "{op}{version}".
     * Supported operators: >=, <=, >, <, !=, =
     * Falls back to >= when no operator prefix is present.
     */
    private function satisfiesConstraint(string $version, string $constraint): bool
    {
        if (preg_match('/^(>=|<=|!=|>|<|=)(.+)$/', trim($constraint), $m) === 1) {
            return (bool) version_compare($version, trim($m[2]), $m[1]);
        }

        return version_compare($version, trim($constraint), '>=');
    }
}
