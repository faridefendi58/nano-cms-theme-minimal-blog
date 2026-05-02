<?php

namespace App\Services\Admin;

use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;

/**
 * Fetches the theme registry from a remote GitHub-hosted JSON file and
 * provides lookup helpers used by the admin marketplace UI.
 *
 * Registry JSON schema (per item):
 * {
 *   "slug":         "minimal-blog",
 *   "name":         "Minimal Blog",
 *   "description":  "A clean typography-focused blog theme.",
 *   "version":      "1.0.0",
 *   "author":       "Nano CMS Team",
 *   "preview_url":  "https://example.com/preview.png",
 *   "download_url": "https://github.com/.../archive/refs/tags/v1.0.0.zip",
 *   "requires_cms": ">=1.0.0",
 *   "tags":         ["blog", "minimal"]
 * }
 */
class ThemeMarketplaceService
{
    private const CACHE_KEY = 'nano_theme_marketplace_registry';
    private const CACHE_TTL = 3600; // 1 hour

    /**
     * Fetch and cache all available themes from the remote registry.
     *
     * Returns an empty collection when the registry URL is not configured,
     * the remote request fails, or the response is not valid JSON.
     *
     * @return Collection<int, array<string, mixed>>
     */
    public function fetchAvailable(): Collection
    {
        /** @var list<array<string, mixed>> $data */
        $data = Cache::remember(self::CACHE_KEY, self::CACHE_TTL, fn (): array => $this->fetchFromRemote());

        return collect($data);
    }

    /**
     * Find a single theme entry by its slug.
     *
     * @return array<string, mixed>|null
     */
    public function findBySlug(string $slug): ?array
    {
        /** @var array<string, mixed>|null $theme */
        $theme = $this->fetchAvailable()
            ->first(fn (array $item): bool => ($item['slug'] ?? '') === $slug);

        return $theme;
    }

    /**
     * Bust the cached registry (e.g., to force a refresh after installing a theme).
     */
    public function clearCache(): void
    {
        Cache::forget(self::CACHE_KEY);
    }

    // -----------------------------------------------------------------------
    // Private helpers
    // -----------------------------------------------------------------------

    /**
     * Perform the HTTP request to fetch the remote registry.
     *
     * @return list<array<string, mixed>>
     */
    private function fetchFromRemote(): array
    {
        $url = (string) config('platform.theme_marketplace_url', '');

        if ($url === '') {
            return [];
        }

        try {
            $token = (string) config('platform.theme_marketplace_token', '');

            $request = Http::timeout(10)->acceptJson();

            if ($token !== '') {
                $request = $request->withToken($token);
            }

            $response = $request->get($url);

            if (!$response->successful()) {
                return [];
            }

            $json = $response->json();

            if (!is_array($json)) {
                return [];
            }

            return $this->filterValidEntries($json);
        } catch (\Throwable) {
            return [];
        }
    }

    /**
     * Filter a raw JSON array to only include well-formed theme entries.
     *
     * @param  array<mixed, mixed> $raw
     * @return list<array<string, mixed>>
     */
    private function filterValidEntries(array $raw): array
    {
        $result = [];

        foreach ($raw as $item) {
            if (
                is_array($item) &&
                isset($item['slug'], $item['name'], $item['download_url']) &&
                is_string($item['slug']) &&
                is_string($item['name']) &&
                is_string($item['download_url'])
            ) {
                /** @var array<string, mixed> $item */
                $result[] = $item;
            }
        }

        return $result;
    }
}
