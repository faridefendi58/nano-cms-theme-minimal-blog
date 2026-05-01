<?php

namespace App\Services\Admin;

use App\Core\Contracts\PluginContract;
use App\Core\PluginManager;
use Illuminate\Http\UploadedFile;
use RuntimeException;
use ZipArchive;

/**
 * Handles installing plugins from uploaded ZIP files or remote URLs.
 *
 * Installation flow:
 *   1. Open ZIP archive and extract to a temp directory (zip-slip safe).
 *   2. Locate the Plugin.php inside the extracted tree.
 *   3. Load Plugin.php, validate it implements PluginContract, derive slug.
 *   4. Derive the PascalCase destination directory from the slug.
 *   5. Move to plugins/{DirName}/, reset the PluginManager singleton cache.
 *   6. Return the freshly-discovered PluginContract instance.
 */
class PluginInstallerService
{
    public function __construct(private readonly PluginManager $manager)
    {
    }

    /**
     * Install a plugin from a validated uploaded ZIP file.
     *
     * @throws RuntimeException When the ZIP is invalid or Plugin.php is missing / malformed.
     */
    public function installFromUpload(UploadedFile $file): PluginContract
    {
        $path = $file->getRealPath();

        if ($path === false) {
            throw new RuntimeException('Could not read the uploaded file from disk.');
        }

        return $this->installFromZipPath($path);
    }

    /**
     * Download a plugin ZIP from an HTTPS URL and install it.
     *
     * @throws RuntimeException When the download fails or the ZIP is invalid.
     */
    public function installFromUrl(string $url): PluginContract
    {
        $parsed = parse_url($url);

        if (!isset($parsed['scheme']) || $parsed['scheme'] !== 'https') {
            throw new RuntimeException('Only HTTPS URLs are supported for plugin downloads.');
        }

        $tmpFile = tempnam(sys_get_temp_dir(), 'nano_plugin_') . '.zip';

        $context = stream_context_create([
            'https' => ['timeout' => 30],
        ]);

        $bytes = @file_get_contents($url, false, $context);

        if ($bytes === false) {
            throw new RuntimeException("Failed to download plugin from [{$url}].");
        }

        file_put_contents($tmpFile, $bytes);

        try {
            return $this->installFromZipPath($tmpFile);
        } finally {
            @unlink($tmpFile);
        }
    }

    // -----------------------------------------------------------------------
    // Private helpers
    // -----------------------------------------------------------------------

    /**
     * Core install routine: extract → validate → move to plugins/ → register.
     *
     * @throws RuntimeException
     */
    private function installFromZipPath(string $zipPath): PluginContract
    {
        $tmpDir = sys_get_temp_dir() . DIRECTORY_SEPARATOR . 'nano_plugin_' . uniqid('', true);

        $zip    = new ZipArchive();
        $result = $zip->open($zipPath);

        if ($result !== true) {
            throw new RuntimeException("Cannot open ZIP archive (ZipArchive error code: {$result}).");
        }

        $this->extractZipSafely($zip, $tmpDir);
        $zip->close();

        $slug = '';

        try {
            $pluginDir   = $this->locatePluginDirectory($tmpDir);
            $slug        = $this->loadAndValidate($pluginDir);
            $dirName     = $this->slugToPascalCase($slug);
            $destination = base_path("plugins/{$dirName}");

            if (is_dir($destination)) {
                $this->removeDirectory($destination);
            }

            rename($pluginDir, $destination);
        } finally {
            $this->removeDirectory($tmpDir);
        }

        $this->manager->resetCache();

        $dirName = $this->slugToPascalCase($slug);

        $plugin = $this->manager->discover()
            ->first(fn (PluginContract $p): bool => $p->slug() === $slug);

        if ($plugin === null) {
            throw new RuntimeException(
                "Plugin was installed but could not be loaded. Ensure Plugin.php uses the " .
                "namespace Plugins\\{$dirName} and implements PluginContract."
            );
        }

        return $plugin;
    }

    /**
     * Extract all entries from a ZipArchive to $destination, preventing zip-slip.
     *
     * @throws RuntimeException
     */
    private function extractZipSafely(ZipArchive $zip, string $destination): void
    {
        if (!mkdir($destination, 0755, true) && !is_dir($destination)) {
            throw new RuntimeException("Cannot create temporary directory [{$destination}].");
        }

        for ($i = 0; $i < $zip->numFiles; $i++) {
            $name = $zip->getNameIndex($i);

            if ($name === false) {
                continue;
            }

            // Prevent zip-slip: no component may be a directory traversal.
            $normalised = str_replace('\\', '/', $name);

            foreach (explode('/', $normalised) as $segment) {
                if ($segment === '..') {
                    throw new RuntimeException("Unsafe path detected in ZIP archive: [{$name}].");
                }
            }

            $target = $destination . DIRECTORY_SEPARATOR . $normalised;

            if (str_ends_with($normalised, '/')) {
                if (!is_dir($target)) {
                    mkdir($target, 0755, true);
                }
                continue;
            }

            $parentDir = dirname($target);

            if (!is_dir($parentDir)) {
                mkdir($parentDir, 0755, true);
            }

            $bytes = $zip->getFromIndex($i);

            if ($bytes === false) {
                throw new RuntimeException("Failed to read file from ZIP archive: [{$name}].");
            }

            file_put_contents($target, $bytes);
        }
    }

    /**
     * Locate the directory that directly contains Plugin.php.
     *
     * Supports two ZIP layouts:
     *   - Flat:   Plugin.php at the root of the extracted directory.
     *   - Nested: Plugin.php inside a single top-level sub-directory (the
     *             common GitHub release archive layout, e.g. my-plugin-1.0.0/).
     *
     * @throws RuntimeException
     */
    private function locatePluginDirectory(string $extractedDir): string
    {
        if (is_file($extractedDir . DIRECTORY_SEPARATOR . 'Plugin.php')) {
            return $extractedDir;
        }

        foreach (scandir($extractedDir) ?: [] as $entry) {
            if ($entry === '.' || $entry === '..') {
                continue;
            }

            $sub = $extractedDir . DIRECTORY_SEPARATOR . $entry;

            if (is_dir($sub) && is_file($sub . DIRECTORY_SEPARATOR . 'Plugin.php')) {
                return $sub;
            }
        }

        throw new RuntimeException(
            'No Plugin.php found in the uploaded archive. ' .
            'Ensure the ZIP contains a Plugin.php at its root or inside a single top-level directory.'
        );
    }

    /**
     * Require Plugin.php, instantiate the Plugin class, assert it implements PluginContract,
     * and return the plugin's slug.
     *
     * @throws RuntimeException
     */
    private function loadAndValidate(string $pluginDir): string
    {
        $pluginFile = $pluginDir . DIRECTORY_SEPARATOR . 'Plugin.php';
        $source     = file_get_contents($pluginFile);

        if ($source === false) {
            throw new RuntimeException("Cannot read Plugin.php from [{$pluginDir}].");
        }

        if (!preg_match('/namespace\s+([\w\\\\]+)\s*;/', $source, $matches)) {
            throw new RuntimeException('Plugin.php is missing a PHP namespace declaration.');
        }

        $class = $matches[1] . '\\Plugin';

        if (!class_exists($class)) {
            require_once $pluginFile;
        }

        if (!class_exists($class)) {
            throw new RuntimeException("Class [{$class}] could not be loaded from Plugin.php.");
        }

        $instance = new $class();

        if (!$instance instanceof PluginContract) {
            throw new RuntimeException(
                "Class [{$class}] does not implement " . PluginContract::class . '.'
            );
        }

        $slug = $instance->slug();

        if (!preg_match('/^[a-z][a-z0-9\-]*$/', $slug)) {
            throw new RuntimeException(
                "Plugin slug [{$slug}] is invalid. Slugs must be lowercase kebab-case (e.g. my-plugin)."
            );
        }

        return $slug;
    }

    /**
     * Convert a kebab-case slug to PascalCase for use as a directory / class name.
     * e.g. "my-plugin" → "MyPlugin"
     */
    private function slugToPascalCase(string $slug): string
    {
        return str_replace(' ', '', ucwords(str_replace('-', ' ', $slug)));
    }

    /**
     * Recursively delete a directory and all its contents.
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
