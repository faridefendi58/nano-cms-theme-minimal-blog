<?php

namespace App\Services;

use App\Models\Setting;
use Illuminate\Support\Collection;

class SettingsService
{
    /** @var array<string, string|null> */
    private array $cache = [];

    private bool $loaded = false;

    /**
     * Get a setting value, with an optional default.
     */
    public function get(string $key, mixed $default = null): mixed
    {
        $this->load();

        if (array_key_exists($key, $this->cache)) {
            return $this->cache[$key] ?? $default;
        }

        return $default;
    }

    /**
     * Set a single setting.
     */
    public function set(string $key, mixed $value): void
    {
        $strValue = $value === null ? null : (string) $value;

        Setting::updateOrCreate(['key' => $key], ['value' => $strValue]);

        $this->cache[$key] = $strValue;
    }

    /**
     * Set multiple settings at once.
     *
     * @param array<string, mixed> $data
     */
    public function setMany(array $data): void
    {
        foreach ($data as $key => $value) {
            $this->set($key, $value);
        }
    }

    /**
     * Return all settings as a key => value collection.
     *
     * @phpstan-return \Illuminate\Support\Collection<string, string|null>
     */
    public function all(): Collection
    {
        $this->load();

        return collect($this->cache); // @phpstan-ignore return.type
    }

    /**
     * Flush the in-memory cache (useful in tests).
     */
    public function flush(): void
    {
        $this->cache  = [];
        $this->loaded = false;
    }

    // -------------------------------------------------------------------------

    private function load(): void
    {
        if ($this->loaded) {
            return;
        }

        $this->cache  = Setting::pluck('value', 'key')->all();
        $this->loaded = true;
    }
}
