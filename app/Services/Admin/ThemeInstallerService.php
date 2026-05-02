<?php

namespace App\Services\Admin;

use App\Core\Contracts\ThemeContract;
use App\Core\ThemeManager;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use RuntimeException;
use ZipArchive;

/**
 * Handles installing themes from uploaded ZIP files or remote URLs.
 *
 * Installation flow:
 *   1. Open ZIP archive and extract to a temp directory (zip-slip safe).
 *   2. Locate the Theme.php inside the extracted tree.
 *   3. Load Theme.php, validate it implements ThemeContract, derive slug.
 *   4. Derive the PascalCase destination directory from the slug.
 *   5. Move to themes/{DirName}/, upsert the themes table row.
 *   6. Reset the ThemeManager singleton cache so discover() picks it up.
 */
class ThemeInstallerService
{
    public function __construct(private readonly ThemeManager $manager)
    {
    }

    /**
     * Install a theme from a validated uploaded ZIP file.
     *
     * @throws RuntimeException When the ZIP is invalid or Theme.php is missing / malformed.
     */
    public function installFromUpload(UploadedFile $file): ThemeContract
    {
        $path = $file->getRealPath();

        if ($path === false) {
            throw new RuntimeException('Could not read the uploaded file from disk.');
        }

        return $this->installFromZipPath($path);
    }

    /**
     * Download a theme ZIP from an HTTPS URL and install it.
     *
     * @throws RuntimeException When the download fails or the ZIP is invalid.
     */
    public function installFromUrl(string $url): ThemeContract
    {
        $parsed = parse_url($url);

        if (!isset($parsed['scheme']) || $parsed['scheme'] !== 'https') {
            throw new RuntimeException('Only HTTPS URLs are supported for theme downloads.');
        }

        $tmpFile = tempnam(sys_get_temp_dir(), 'nano_theme_') . '.zip';

        $token = (string) config('platform.theme_marketplace_token', '');

        $headers = $token !== ''
            ? "Authorization: Bearer {$token}\r\n"
            : '';

        $context = stream_context_create([
            'https' => [
                'timeout' => 30,
                'header'  => $headers,
            ],
        ]);

        $bytes = @file_get_contents($url, false, $context);

        if ($bytes === false) {
            throw new RuntimeException("Failed to download theme from [{$url}].");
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
     * Core install routine: extract → validate → move to themes/ → register.
     *
     * @throws RuntimeException
     */
    private function installFromZipPath(string $zipPath): ThemeContract
    {
        $tmpDir = sys_get_temp_dir() . DIRECTORY_SEPARATOR . 'nano_theme_' . uniqid('', true);

        $zip    = new ZipArchive();
        $result = $zip->open($zipPath);

        if ($result !== true) {
            throw new RuntimeException("Cannot open ZIP archive (ZipArchive error code: {$result}).");
        }

        $this->extractZipSafely($zip, $tmpDir);
        $zip->close();

        try {
            $themeDir  = $this->locateThemeDirectory($tmpDir);
            $slug      = $this->loadAndValidate($themeDir);
            $dirName   = $this->slugToPascalCase($slug);
            $destination = base_path("themes/{$dirName}");

            if (is_dir($destination)) {
                $this->removeDirectory($destination);
            }

            rename($themeDir, $destination);
        } finally {
            // Clean up whatever remains in the tmp directory (may already be gone).
            $this->removeDirectory($tmpDir);
        }

        // Reset singleton cache so ThemeManager re-scans the themes/ directory.
        $this->manager->resetCache();

        $theme = $this->manager->discover()
            ->first(fn (ThemeContract $t): bool => $t->slug() === $slug);

        if ($theme === null) {
            throw new RuntimeException(
                "Theme was installed but could not be loaded. Ensure Theme.php uses the " .
                "namespace Themes\\{$dirName} and implements ThemeContract."
            );
        }

        DB::table('themes')->upsert(
            [
                'slug'         => $theme->slug(),
                'name'         => $theme->name(),
                'version'      => $theme->version(),
                'is_active'    => false,
                'installed_at' => now(),
                'created_at'   => now(),
                'updated_at'   => now(),
            ],
            uniqueBy: ['slug'],
            update: ['name', 'version', 'updated_at'],
        );

        return $theme;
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
                // Directory entry — create it.
                if (!is_dir($target)) {
                    mkdir($target, 0755, true);
                }
                continue;
            }

            // Ensure parent directory exists before writing the file.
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
     * Locate the directory that directly contains Theme.php.
     *
     * Supports two ZIP layouts:
     *   - Flat:  Theme.php at the root of the extracted directory.
     *   - Nested: Theme.php inside a single top-level sub-directory (the
     *             common GitHub release archive layout, e.g. minimal-blog-1.0.0/).
     *
     * @throws RuntimeException
     */
    private function locateThemeDirectory(string $extractedDir): string
    {
        if (is_file($extractedDir . DIRECTORY_SEPARATOR . 'Theme.php')) {
            return $extractedDir;
        }

        foreach (scandir($extractedDir) ?: [] as $entry) {
            if ($entry === '.' || $entry === '..') {
                continue;
            }

            $sub = $extractedDir . DIRECTORY_SEPARATOR . $entry;

            if (is_dir($sub) && is_file($sub . DIRECTORY_SEPARATOR . 'Theme.php')) {
                return $sub;
            }
        }

        throw new RuntimeException(
            'No Theme.php found in the uploaded archive. ' .
            'Ensure the ZIP contains a Theme.php at its root or inside a single top-level directory.'
        );
    }

    /**
     * Require Theme.php, instantiate the Theme class, assert it implements ThemeContract,
     * and return the theme's slug.
     *
     * @throws RuntimeException
     */
    private function loadAndValidate(string $themeDir): string
    {
        $themeFile = $themeDir . DIRECTORY_SEPARATOR . 'Theme.php';
        $source    = file_get_contents($themeFile);

        if ($source === false) {
            throw new RuntimeException("Cannot read Theme.php from [{$themeDir}].");
        }

        if (!preg_match('/namespace\s+([\w\\\\]+)\s*;/', $source, $matches)) {
            throw new RuntimeException('Theme.php is missing a PHP namespace declaration.');
        }

        $class = $matches[1] . '\\Theme';

        if (!class_exists($class)) {
            require_once $themeFile;
        }

        if (!class_exists($class)) {
            throw new RuntimeException("Class [{$class}] could not be loaded from Theme.php.");
        }

        $instance = new $class();

        if (!$instance instanceof ThemeContract) {
            throw new RuntimeException(
                "Class [{$class}] does not implement " . ThemeContract::class . '.'
            );
        }

        $slug = $instance->slug();

        if (!preg_match('/^[a-z][a-z0-9\-]*$/', $slug)) {
            throw new RuntimeException(
                "Theme slug [{$slug}] is invalid. Slugs must be lowercase kebab-case (e.g. my-theme)."
            );
        }

        return $slug;
    }

    /**
     * Convert a kebab-case slug to PascalCase for use as a directory / class name.
     * e.g. "minimal-blog" → "MinimalBlog"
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
