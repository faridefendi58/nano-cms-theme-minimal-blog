<?php

namespace App\Console\Commands;

use App\Core\Contracts\PluginContract;
use App\Core\Contracts\ThemeContract;
use App\Core\PluginManager;
use App\Core\ThemeManager;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Throwable;

/**
 * Safely upgrades Nano CMS core, plugins, and themes after a code update.
 *
 * Upgrade workflow
 * ────────────────
 * 1. Pre-flight: verify all active plugins/themes satisfy their cmsRequires()
 *    constraint against the current CMS version.  Abort on any failure so
 *    migrations are never run against an incompatible codebase.
 *
 * 2. Maintenance mode ON  (skippable via --skip-maintenance).
 *
 * 3. Run all pending database migrations (core + every plugin-owned path
 *    already registered by PluginServiceProvider::boot()).
 *
 * 4. For every plugin whose code version() > DB version: call upgrade(),
 *    then stamp the new version in the plugins table.
 *
 * 5. For every theme whose code version() > DB version: call upgrade(),
 *    then stamp the new version in the themes table.
 *
 * 6. Clear all framework caches (optimize:clear).
 *
 * 7. Maintenance mode OFF  (always runs, even on failure, to restore service).
 *
 * Usage
 * ─────
 *   php artisan nano:upgrade
 *   php artisan nano:upgrade --dry-run
 *   php artisan nano:upgrade --skip-maintenance
 */
class NanoUpgradeCommand extends Command
{
    protected $signature = 'nano:upgrade
        {--dry-run : Show what would change without applying anything}
        {--skip-maintenance : Do not toggle maintenance mode (useful inside CI)}';

    protected $description = 'Safely upgrade Nano CMS, plugins, and themes after a code or dependency update.';

    public function handle(PluginManager $pluginManager, ThemeManager $themeManager): int
    {
        $dry        = (bool) $this->option('dry-run');
        $cmsVersion = (string) config('platform.version', '1.0.0');

        if ($dry) {
            $this->components->warn('Running in dry-run mode — no changes will be applied.');
            $this->newLine();
        }

        // ── Pre-flight compatibility checks ───────────────────────────────────
        if (! $this->runPreflightChecks($pluginManager, $themeManager, $cmsVersion)) {
            return self::FAILURE;
        }

        if ($dry) {
            $this->showPendingUpgrades($pluginManager, $themeManager);
            $this->newLine();
            $this->components->info('Dry-run complete. Run without --dry-run to apply changes.');
            return self::SUCCESS;
        }

        // ── Maintenance mode ──────────────────────────────────────────────────
        $skipMaintenance = (bool) $this->option('skip-maintenance');

        if (! $skipMaintenance) {
            $this->components->task('Enabling maintenance mode', function (): bool {
                $this->callSilently('down');
                return true;
            });
        }

        $exitCode = self::SUCCESS;

        try {
            // ── Database migrations ───────────────────────────────────────────
            $this->components->task('Running database migrations', function (): bool {
                $this->call('migrate', ['--force' => true]);
                return true;
            });

            // ── Plugin upgrades ───────────────────────────────────────────────
            foreach ($pluginManager->discover() as $plugin) {
                $dbRow = DB::table('plugins')->where('slug', $plugin->slug())->first();

                if ($dbRow === null) {
                    $this->components->warn("Plugin [{$plugin->slug()}] is not installed — skipping.");
                    continue;
                }

                $dbVersion = (string) $dbRow->version;

                if (version_compare($plugin->version(), $dbVersion, '>')) {
                    $this->runPluginUpgrade($plugin, $dbVersion);
                }
            }

            // ── Theme upgrades ────────────────────────────────────────────────
            foreach ($themeManager->discover() as $theme) {
                $dbRow = DB::table('themes')->where('slug', $theme->slug())->first();

                if ($dbRow === null) {
                    $this->components->warn("Theme [{$theme->slug()}] is not registered — skipping.");
                    continue;
                }

                $dbVersion = (string) $dbRow->version;

                if (version_compare($theme->version(), $dbVersion, '>')) {
                    $this->runThemeUpgrade($theme, $dbVersion);
                }
            }

            // ── Cache clear ───────────────────────────────────────────────────
            $this->components->task('Clearing application caches', function (): bool {
                $this->callSilently('optimize:clear');
                return true;
            });
        } catch (Throwable $e) {
            $this->newLine();
            $this->components->error('Upgrade failed: ' . $e->getMessage());
            $exitCode = self::FAILURE;
        } finally {
            if (! $skipMaintenance) {
                $this->components->task('Bringing application back online', function (): bool {
                    $this->callSilently('up');
                    return true;
                });
            }
        }

        $this->newLine();

        if ($exitCode === self::SUCCESS) {
            $this->components->info('Upgrade complete.');
        }

        return $exitCode;
    }

    // ── Private helpers ───────────────────────────────────────────────────────

    /**
     * Verify every discovered plugin and theme satisfies its cmsRequires()
     * constraint before any destructive operation is attempted.
     */
    private function runPreflightChecks(
        PluginManager $pluginManager,
        ThemeManager $themeManager,
        string $cmsVersion,
    ): bool {
        $this->line('  Checking compatibility constraints...');
        $passed = true;

        foreach ($pluginManager->discover() as $plugin) {
            $constraint = $plugin->cmsRequires();
            if ($constraint !== '' && ! $this->satisfiesConstraint($cmsVersion, $constraint)) {
                $this->components->error(
                    "Plugin [{$plugin->slug()}] requires CMS {$constraint}, current version is {$cmsVersion}."
                );
                $passed = false;
            }
        }

        foreach ($themeManager->discover() as $theme) {
            $constraint = $theme->cmsRequires();
            if ($constraint !== '' && ! $this->satisfiesConstraint($cmsVersion, $constraint)) {
                $this->components->error(
                    "Theme [{$theme->slug()}] requires CMS {$constraint}, current version is {$cmsVersion}."
                );
                $passed = false;
            }
        }

        if ($passed) {
            $this->components->info('All compatibility checks passed.');
        } else {
            $this->newLine();
            $this->line('  Update the affected plugins/themes before running nano:upgrade again.');
        }

        $this->newLine();

        return $passed;
    }

    /**
     * Print a summary of what would be upgraded without touching the database.
     */
    private function showPendingUpgrades(PluginManager $pluginManager, ThemeManager $themeManager): void
    {
        $this->line('  <options=bold>Pending upgrades:</>');
        $found = false;

        foreach ($pluginManager->discover() as $plugin) {
            $dbRow = DB::table('plugins')->where('slug', $plugin->slug())->first();
            if ($dbRow === null) {
                continue;
            }
            $dbVersion = (string) $dbRow->version;
            if (version_compare($plugin->version(), $dbVersion, '>')) {
                $this->line("  Plugin  [{$plugin->name()}]  {$dbVersion} → {$plugin->version()}");
                $found = true;
            }
        }

        foreach ($themeManager->discover() as $theme) {
            $dbRow = DB::table('themes')->where('slug', $theme->slug())->first();
            if ($dbRow === null) {
                continue;
            }
            $dbVersion = (string) $dbRow->version;
            if (version_compare($theme->version(), $dbVersion, '>')) {
                $this->line("  Theme   [{$theme->name()}]  {$dbVersion} → {$theme->version()}");
                $found = true;
            }
        }

        if (! $found) {
            $this->components->info('Everything is already up-to-date.');
        }
    }

    private function runPluginUpgrade(PluginContract $plugin, string $fromVersion): void
    {
        $label = "Upgrading plugin [{$plugin->name()}]  {$fromVersion} → {$plugin->version()}";

        $this->components->task($label, function () use ($plugin, $fromVersion): bool {
            $plugin->upgrade($fromVersion);

            DB::table('plugins')
                ->where('slug', $plugin->slug())
                ->update(['version' => $plugin->version(), 'updated_at' => now()]);

            return true;
        });
    }

    private function runThemeUpgrade(ThemeContract $theme, string $fromVersion): void
    {
        $label = "Upgrading theme [{$theme->name()}]  {$fromVersion} → {$theme->version()}";

        $this->components->task($label, function () use ($theme, $fromVersion): bool {
            $theme->upgrade($fromVersion);

            DB::table('themes')
                ->where('slug', $theme->slug())
                ->update(['version' => $theme->version(), 'updated_at' => now()]);

            return true;
        });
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
