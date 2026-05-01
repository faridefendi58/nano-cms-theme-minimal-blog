<?php

namespace App\Services\Admin;

use App\Core\Contracts\ThemeContract;
use App\Core\PluginManager;

/**
 * Resolves plugin dependency requirements for a theme and optionally
 * auto-enables plugins that are installed but inactive.
 *
 * Dependency states per required plugin slug:
 *
 *   active      — Plugin is installed and currently active. No action needed.
 *   will_enable — Plugin is installed but inactive. It will be auto-enabled
 *                 during activation.
 *   missing     — Plugin directory / Plugin.php not found. Activation is
 *                 blocked until the plugin is installed.
 */
class ThemePluginDependencyService
{
    public function __construct(private readonly PluginManager $pluginManager)
    {
    }

    /**
     * Analyse a theme's required plugins and return a status map.
     *
     * @return array<string, 'active'|'will_enable'|'missing'>
     *   Keys are plugin slugs; values are the status constants above.
     */
    public function analyse(ThemeContract $theme): array
    {
        $required = $theme->requiredPlugins();

        if ($required === []) {
            return [];
        }

        $discoveredSlugs = $this->pluginManager->discover()
            ->map(fn ($p) => $p->slug())
            ->all();

        $activeSlugs = $this->pluginManager->active()
            ->map(fn ($p) => $p->slug())
            ->all();

        $status = [];

        foreach ($required as $slug) {
            if (in_array($slug, $activeSlugs, true)) {
                $status[$slug] = 'active';
            } elseif (in_array($slug, $discoveredSlugs, true)) {
                $status[$slug] = 'will_enable';
            } else {
                $status[$slug] = 'missing';
            }
        }

        return $status;
    }

    /**
     * Return true only when every required plugin is either active or can be
     * auto-enabled (i.e. none are 'missing').
     */
    public function isSatisfied(ThemeContract $theme): bool
    {
        return !in_array('missing', $this->analyse($theme), true);
    }

    /**
     * Return the slugs of plugins that are 'missing' (not installed at all).
     *
     * @return list<string>
     */
    public function missing(ThemeContract $theme): array
    {
        return array_keys(
            array_filter($this->analyse($theme), fn (string $s): bool => $s === 'missing')
        );
    }

    /**
     * Auto-enable every required plugin that is installed but currently
     * inactive. Skips plugins that are already active or missing.
     *
     * Returns the names of the plugins that were just enabled so the caller
     * can include them in a flash message.
     *
     * @return list<string>  Human-readable plugin names that were enabled.
     */
    public function enableMissing(ThemeContract $theme): array
    {
        $enabled = [];

        foreach ($this->analyse($theme) as $slug => $status) {
            if ($status !== 'will_enable') {
                continue;
            }

            $this->pluginManager->toggle($slug, true);

            $plugin = $this->pluginManager->discover()
                ->first(fn ($p) => $p->slug() === $slug);

            $enabled[] = $plugin !== null ? $plugin->name() : $slug;
        }

        return $enabled;
    }
}
