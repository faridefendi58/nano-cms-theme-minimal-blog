<?php

namespace App\Core;

use App\Core\Contracts\PluginContract;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class PluginManager
{
    /** @var Collection<int, PluginContract>|null */
    private ?Collection $discovered = null;

    /**
     * Scan the plugins/ directory and return every Plugin.php instance found.
     *
     * @return Collection<int, PluginContract>
     */
    public function discover(): Collection
    {
        if ($this->discovered !== null) {
            return $this->discovered;
        }

        $plugins = collect();
        $pluginsBase = base_path('plugins');

        if (! is_dir($pluginsBase)) {
            $this->discovered = $plugins;
            return $plugins;
        }

        foreach (scandir($pluginsBase) ?: [] as $entry) {
            if ($entry === '.' || $entry === '..') {
                continue;
            }

            $pluginFile = $pluginsBase . '/' . $entry . '/Plugin.php';

            if (! is_file($pluginFile)) {
                continue;
            }

            $class = "Plugins\\{$entry}\\Plugin";

            if (! class_exists($class)) {
                require_once $pluginFile;
            }

            if (class_exists($class)) {
                /** @var PluginContract $instance */
                $instance = app($class);
                $plugins->push($instance);
            }
        }

        $this->discovered = $plugins;

        return $plugins;
    }

    /**
     * Return only the plugins that are currently active.
     * Falls back to all discovered plugins when the plugins table does not exist yet.
     *
     * @return Collection<int, PluginContract>
     */
    public function active(): Collection
    {
        $all = $this->discover();

        if ($all->isEmpty()) {
            return $all;
        }

        // Before migrations have run the plugins table won't exist,
        // or the database itself may not exist yet.
        try {
            if (! Schema::hasTable('plugins')) {
                return collect();
            }
        } catch (\Exception $e) {
            return collect();
        }

        $activeSlugs = DB::table('plugins')
            ->where('is_active', true)
            ->pluck('slug');

        return $all->filter(
            fn (PluginContract $p) => $activeSlugs->contains($p->slug())
        )->values();
    }

    /**
     * Boot all active plugins (registers routes, views, policies, listeners).
     */
    public function bootAll(): void
    {
        foreach ($this->active() as $plugin) {
            $plugin->boot();
        }
    }

    /**
     * Install a plugin: run its install() callback and upsert into the plugins table.
     */
    public function install(string $slug): void
    {
        $plugin = $this->discover()->first(fn (PluginContract $p) => $p->slug() === $slug);

        if ($plugin === null) {
            throw new \RuntimeException("Plugin [{$slug}] not found.");
        }

        $plugin->install();

        DB::table('plugins')->upsert(
            [
                'slug'         => $plugin->slug(),
                'name'         => $plugin->name(),
                'version'      => $plugin->version(),
                'is_active'    => true,
                'installed_at' => now(),
                'created_at'   => now(),
                'updated_at'   => now(),
            ],
            uniqueBy: ['slug'],
            update: ['name', 'version', 'updated_at'],
        );
    }

    /**
     * Enable or disable a plugin without uninstalling it.
     * On first enable the plugin row is created and install() is called.
     */
    public function toggle(string $slug, bool $active): void
    {
        $plugin = $this->discover()->first(fn (PluginContract $p) => $p->slug() === $slug);

        if ($plugin === null) {
            return;
        }

        $exists = DB::table('plugins')->where('slug', $slug)->exists();

        if (! $exists && $active) {
            // First-time activation: run install callback and insert the row.
            $plugin->install();

            DB::table('plugins')->insert([
                'slug'         => $slug,
                'name'         => $plugin->name(),
                'version'      => $plugin->version(),
                'is_active'    => true,
                'installed_at' => now(),
                'created_at'   => now(),
                'updated_at'   => now(),
            ]);
        } else {
            DB::table('plugins')
                ->where('slug', $slug)
                ->update(['is_active' => $active, 'updated_at' => now()]);
        }

        // Reset cache so next call to active() re-queries.
        $this->discovered = null;
    }

    /**
     * Reset the discovery cache so the next discover() call re-scans the plugins/ directory.
     * Call this after installing or removing a plugin on disk.
     */
    public function resetCache(): void
    {
        $this->discovered = null;
    }
}
