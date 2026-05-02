<?php

/**
 * PHPUnit bootstrap for the Shop plugin test suite.
 *
 * Responsibilities:
 *  1. Load the host application's Composer autoloader (provides all
 *     App\, Plugins\, Themes\, and vendor namespaces).
 *  2. Register PSR-4 prefixes for the test-only namespaces that live
 *     outside the root autoload-dev (Tests\ and Plugins\Shop\Tests\).
 *  3. Ensure the Shop plugin row exists and is active in the *test*
 *     database BEFORE the first test boots the application, so that
 *     PluginServiceProvider → PluginManager → Plugin::boot() runs
 *     through its normal path and registers routes, policies, and
 *     service bindings during the standard Laravel boot sequence.
 *
 * This file is self-contained: adding or removing the Shop plugin
 * never touches the root phpunit.xml or composer.json.
 */

// ── 1. Host-app Composer autoloader ─────────────────────────────────────────
$rootAutoload = __DIR__ . '/../../../vendor/autoload.php';

if (! file_exists($rootAutoload)) {
    fwrite(STDERR, "vendor/autoload.php not found. Run `composer install` first.\n");
    exit(1);
}

/** @var \Composer\Autoload\ClassLoader $loader */
$loader = require $rootAutoload;

// ── 2. Register test-only PSR-4 prefixes ─────────────────────────────────────
// Tests\  →  tests/           (host-app base TestCase + helpers)
$loader->addPsr4('Tests\\', __DIR__ . '/../../../tests/');

// Plugins\Shop\Tests\  →  plugins/Shop/Tests/
$loader->addPsr4('Plugins\\Shop\\Tests\\', __DIR__ . '/');

// ── 3. Activate the Shop plugin in the test database ─────────────────────────
// We use a raw PDO connection here — the Laravel application has not been
// instantiated yet, so no facades or service container are available.
// The shop plugin row must be present (is_active = 1) before the first
// TestCase::setUp() call, so PluginManager picks it up during app boot.
(static function (): void {
    // Resolve the testing .env so we target the right database.
    $envFile = __DIR__ . '/../../../.env.testing';
    $envFallback = __DIR__ . '/../../../.env';
    $env = file_exists($envFile) ? $envFile : $envFallback;

    $vars = [];
    foreach (file($env, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES) as $line) {
        if (str_starts_with(trim($line), '#') || ! str_contains($line, '=')) {
            continue;
        }
        [$k, $v] = explode('=', $line, 2);
        $vars[trim($k)] = trim($v, " \t\n\r\0\x0B\"'");
    }

    $get = static fn (string $key, string $default = '') => $vars[$key] ?? $_ENV[$key] ?? getenv($key) ?: $default;

    $driver = strtolower($get('DB_CONNECTION', 'mysql'));

    if ($driver === 'sqlite') {
        $path = $get('DB_DATABASE', ':memory:');
        $dsn  = $path === ':memory:' ? 'sqlite::memory:' : "sqlite:{$path}";
        $pdo  = new PDO($dsn);
    } else {
        $host   = $get('DB_HOST', '127.0.0.1');
        $port   = $get('DB_PORT', '3306');
        $dbname = $get('DB_DATABASE', 'laravel');
        $user   = $get('DB_USERNAME', 'root');
        $pass   = $get('DB_PASSWORD', '');
        $dsn    = "{$driver}:host={$host};port={$port};dbname={$dbname};charset=utf8mb4";
        $pdo    = new PDO($dsn, $user, $pass);
    }

    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    // Ensure the plugins table exists before we try to upsert into it.
    $tables = $pdo->query("SHOW TABLES LIKE 'plugins'")->fetchAll();
    if (empty($tables)) {
        // Migrations haven't run yet on this test DB; Laravel's own
        // RefreshDatabase / test setUp will handle it.
        return;
    }

    // Upsert: insert if absent, mark active if already present.
    $now = date('Y-m-d H:i:s');
    $pdo->prepare(
        "INSERT INTO plugins (slug, name, version, is_active, installed_at, created_at, updated_at)
         VALUES (:slug, :name, :version, 1, :installed_at, :created_at, :updated_at)
         ON DUPLICATE KEY UPDATE is_active = 1, updated_at = :updated_at2"
    )->execute([
        ':slug'         => 'shop',
        ':name'         => 'Shop',
        ':version'      => '1.0.0',
        ':installed_at' => $now,
        ':created_at'   => $now,
        ':updated_at'   => $now,
        ':updated_at2'  => $now,
    ]);
})();
