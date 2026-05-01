<?php

namespace App\Http\Controllers\Admin;

use App\Core\Contracts\PluginContract;
use App\Core\PluginManager;
use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\UploadPluginRequest;
use App\Services\Admin\PluginInstallerService;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;
use RuntimeException;

class PluginController extends Controller
{
    public function __construct(
        private readonly PluginManager $manager,
        private readonly PluginInstallerService $installer,
    ) {
    }

    public function index(): View
    {
        $discovered = $this->manager->discover();
        $active     = $this->manager->active();

        $activeSlugs = $active->map(fn (PluginContract $p) => $p->slug())->all();

        // Build dependency warning map: slug → list of active plugins that require it.
        $dependents = [];
        foreach ($active as $plugin) {
            foreach ($plugin->requires() as $requiredSlug) {
                $dependents[$requiredSlug][] = $plugin->name();
            }
        }

        return view('admin.plugins.index', compact('discovered', 'activeSlugs', 'dependents'));
    }

    public function toggle(string $slug): RedirectResponse
    {
        $plugin = $this->manager->discover()
            ->first(fn (PluginContract $p) => $p->slug() === $slug);

        if ($plugin === null) {
            return back()->with('error', "Plugin [{$slug}] not found.");
        }

        $isCurrentlyActive = $this->manager->active()
            ->contains(fn (PluginContract $p) => $p->slug() === $slug);

        if ($isCurrentlyActive) {
            // Dependency check: warn if another active plugin requires this one.
            $blockers = $this->manager->active()
                ->filter(fn (PluginContract $p) => in_array($slug, $p->requires(), true))
                ->map(fn (PluginContract $p) => $p->name())
                ->values()
                ->all();

            if ($blockers !== []) {
                $names = implode(', ', $blockers);
                return back()->with(
                    'error',
                    "Cannot disable \"{$plugin->name()}\": it is required by {$names}."
                );
            }

            $this->manager->toggle($slug, false);

            return back()->with('success', "\"{$plugin->name()}\" has been disabled.");
        }

        $this->manager->toggle($slug, true);

        return back()->with('success', "\"{$plugin->name()}\" has been enabled.");
    }

    // -----------------------------------------------------------------------
    // Upload
    // -----------------------------------------------------------------------

    public function upload(UploadPluginRequest $request): RedirectResponse
    {
        $file = $request->file('plugin_zip');

        if ($file === null) {
            return back()->with('error', 'No file was received.');
        }

        try {
            $plugin = $this->installer->installFromUpload($file);
        } catch (RuntimeException $e) {
            return back()->with('error', "Installation failed: {$e->getMessage()}");
        }

        return redirect()
            ->route('admin.plugins.index')
            ->with('success', "\"{$plugin->name()}\" has been installed successfully.");
    }
}
