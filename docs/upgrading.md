# Upgrading Nano CMS

How to safely apply core updates, Laravel version bumps, dependency changes, plugin updates, and theme updates without corrupting the database or taking the site down longer than necessary.

---

## Table of Contents

1. [Key Concepts](#key-concepts)
2. [The Two Commands](#the-two-commands)
3. [Standard Upgrade Workflow](#standard-upgrade-workflow)
4. [Upgrading Core Dependencies](#upgrading-core-dependencies)
5. [Upgrading a Plugin](#upgrading-a-plugin)
6. [Upgrading a Theme](#upgrading-a-theme)
7. [CI/CD Pipeline Integration](#cicd-pipeline-integration)
8. [Version Constraints](#version-constraints)
9. [Rolling Back](#rolling-back)
10. [Common Pitfalls](#common-pitfalls)

---

## Key Concepts

### Version tracking

Every plugin and theme declares its own version via `version(): string` in its `Plugin.php` / `Theme.php` manifest. Nano CMS stores this version in the `plugins` / `themes` database tables when the extension is installed.

After a code update (e.g. `git pull`, `composer update`, or copying in a new plugin directory), the **code version** can be newer than the **DB version**. The upgrade command detects that gap and calls `upgrade($fromVersion)` to handle any necessary data migrations or transformations — without re-running Eloquent migrations.

The CMS itself also has a version, declared in `config/platform.php`:

```php
'version' => '1.0.0',
```

### Compatibility constraints

Each plugin and theme declares a CMS version requirement:

```php
public function cmsRequires(): string
{
    return '>=1.0.0';
}
```

The upgrade command validates all constraints **before** touching the database. If any extension requires a newer CMS version than is currently installed, the process aborts with a clear message rather than running incompatible migrations.

Supported operators: `>=`, `<=`, `>`, `<`, `!=`, `=`. A value of `''` (empty string) means "any version".

---

## The Two Commands

### `nano:status` — health check

```bash
php artisan nano:status
# or
composer run nano:status
```

Read-only. Shows the current state of every component:

```
  Nano CMS .... 1.0.0   PHP .... 8.3.6   Laravel .... 13.7.0

  Plugins
  ┌────────────┬──────┬────────┬──────────────────┬──────────┬────────┬────────┐
  │ blog       │ 1.2.0│  1.0.0 │ ⬆ upgrade pending│ >=1.0.0  │   ✔   │ active │
  │ membership │ 1.0.0│  1.0.0 │ ✔ up-to-date     │ >=1.0.0  │   ✔   │ active │
  └────────────┴──────┴────────┴──────────────────┴──────────┴────────┴────────┘

  Themes
  ┌───────────────┬──────┬────────┬──────────────────┬──────────┬────────┬──────────┐
  │ minimal-blog  │ 1.0.0│  1.0.0 │ ✔ up-to-date     │ >=1.0.0  │   ✔   │  active  │
  │ trader-mentor │ 1.0.0│  1.0.0 │ ✔ up-to-date     │ >=1.0.0  │   ✔   │ inactive │
  └───────────────┴──────┴────────┴──────────────────┴──────────┴────────┴──────────┘
```

Column meanings:

| Column | Meaning |
|---|---|
| Code | Version declared in `Plugin.php` / `Theme.php` source code |
| DB | Version last stored in the database at install/upgrade time |
| Status | `✔ up-to-date`, `⬆ upgrade pending`, or `↓ downgrade detected` |
| Req. CMS | The `cmsRequires()` constraint declared by the extension |
| Compat | Whether the running CMS version satisfies that constraint |
| State | Whether the extension is currently active |

Run this before and after every upgrade to verify the result.

---

### `nano:upgrade` — apply upgrade

```bash
php artisan nano:upgrade
# or
composer run nano:upgrade
```

**Options:**

| Option | Effect |
|---|---|
| `--dry-run` | Print what would change, touch nothing |
| `--skip-maintenance` | Skip `artisan down` / `up` (use in CI/CD) |

**Step-by-step execution:**

1. **Pre-flight** — evaluates every `cmsRequires()` constraint. Aborts on the first failure before the database is touched.
2. **Maintenance mode on** — puts the site into Laravel's maintenance mode (`artisan down`). Always runs unless `--skip-maintenance`.
3. **Database migrations** — runs `artisan migrate --force`, picking up all pending core and plugin-owned migrations.
4. **Plugin upgrades** — for each plugin where `code version > DB version`, calls `upgrade($fromVersion)` then stamps the new version.
5. **Theme upgrades** — same for themes.
6. **Cache clear** — runs `artisan optimize:clear` so stale config/view/route caches are removed.
7. **Maintenance mode off** — always runs, even when a previous step failed, so the site is restored automatically.

---

## Standard Upgrade Workflow

### 1. Pull new code

```bash
git pull origin main
```

### 2. Preview the upgrade (optional but recommended)

```bash
php artisan nano:status          # see current state
php artisan nano:upgrade --dry-run  # see what will change
```

### 3. Run the upgrade

```bash
php artisan nano:upgrade
```

### 4. Rebuild frontend assets if needed

```bash
npm install        # if package.json changed
npm run build
```

> **When to rebuild:** any time `package.json`, `tailwind.config.js`, or theme CSS/JS files changed.

### 5. Verify

```bash
php artisan nano:status   # all components should show ✔ up-to-date
composer test             # confirm all tests still pass
```

---

## Upgrading Core Dependencies

### Upgrading Laravel

1. Update `composer.json`:

   ```json
   "laravel/framework": "^14.0"
   ```

2. Install:

   ```bash
   composer update
   ```

3. Review the [Laravel upgrade guide](https://laravel.com/docs/upgrade) for breaking changes.

4. Update `config/platform.php` if the CMS version itself changes:

   ```php
   'version' => '2.0.0',
   ```

   Any plugin/theme with `cmsRequires(): string { return '>=2.0.0'; }` will now pass; those still on `>=1.0.0` also pass. Tighten constraints in extensions that rely on Laravel 14+ features.

5. Run tests + static analysis:

   ```bash
   composer test && composer stan
   ```

6. Deploy:

   ```bash
   php artisan nano:upgrade
   npm run build
   ```

### Upgrading a Composer library

```bash
composer update vendor/package-name
composer test && composer stan
```

No artisan command needed unless the library wraps database schema changes. If it does, run `php artisan migrate` manually or let `nano:upgrade` handle it.

### Checking for outdated packages

```bash
composer outdated
```

---

## Upgrading a Plugin

When you ship a new version of a plugin (e.g. Blog `1.1.0`):

### 1. Bump the version in `Plugin.php`

```php
public function version(): string
{
    return '1.1.0';
}
```

### 2. Add any new database migrations

Place new migrations inside `plugins/Blog/Database/Migrations/`. They are automatically registered by `PluginServiceProvider` and will run during `nano:upgrade`.

### 3. Implement data transforms in `upgrade()`

Use `upgrade()` for data changes that cannot be expressed as a plain migration — for example, backfilling a new computed column, re-encrypting a field, or changing an enum value:

```php
public function upgrade(string $fromVersion): void
{
    if (version_compare($fromVersion, '1.1.0', '<')) {
        // Backfill the new `reading_time` column from existing content.
        DB::table('articles')
            ->whereNull('reading_time')
            ->lazyById()
            ->each(function (object $row): void {
                $words = str_word_count(strip_tags($row->content));
                DB::table('articles')
                    ->where('id', $row->id)
                    ->update(['reading_time' => (int) ceil($words / 200)]);
            });
    }
}
```

> **Rule:** Keep `upgrade()` idempotent where possible. Guard each block behind a `version_compare` check so re-running the method after a failure is safe.

### 4. Deploy

```bash
php artisan nano:upgrade
```

The command detects `1.1.0 > 1.0.0`, runs `upgrade('1.0.0')`, and stamps `1.1.0` into the database.

---

## Upgrading a Theme

The flow mirrors plugins. Bump `version()` in `Theme.php`, add data transforms in `upgrade()`, and run `nano:upgrade`.

Themes also have an `install()` hook (called when the theme is first registered) and `syncPages()` which automatically adds any new pages declared in `pages()` without overwriting existing admin-edited content.

---

## CI/CD Pipeline Integration

Use `--skip-maintenance` when deploying to an environment where maintenance mode is handled externally (e.g. a load balancer health-check gate, a blue-green switch, or a Kubernetes rolling deploy):

```yaml
# Example GitHub Actions step
- name: Upgrade Nano CMS
  run: |
    php artisan nano:upgrade --skip-maintenance
    npm run build
```

Dry-run is useful as a pre-deploy gate in pull-request pipelines:

```yaml
- name: Pre-flight compatibility check
  run: php artisan nano:upgrade --dry-run
```

This will fail the build if any extension's `cmsRequires()` constraint is unsatisfied before the code even reaches production.

---

## Version Constraints

Plugins and themes declare their CMS requirement in `cmsRequires()`. Keep these constraints as loose as correct to avoid false failures:

```php
// Prefer: "works with any 1.x"
public function cmsRequires(): string { return '>=1.0.0'; }

// Use only when a specific feature introduced in a patch is required
public function cmsRequires(): string { return '>=1.2.3'; }

// Avoid hard upper bounds unless you have confirmed breakage
public function cmsRequires(): string { return '>=1.0.0 <2.0.0'; }  // not supported — single constraint only
```

> **Note:** Only a single `{operator}{version}` constraint is supported (e.g. `>=1.0.0`). Compound constraints like `>=1.0.0 <2.0.0` are not parsed — if you need that range, gate it in `upgrade()` with `version_compare`.

---

## Rolling Back

Nano CMS does not implement automatic rollback because database migrations are irreversible by design. The safe recovery path is:

### Option A — Restore from backup (recommended for major upgrades)

```bash
# Before upgrading, snapshot the database
mysqldump -u root -p nano > nano_backup_$(date +%Y%m%d_%H%M%S).sql

# If upgrade fails and must be reverted
mysql -u root -p nano < nano_backup_20260430_120000.sql
git checkout <previous-commit>
composer install
php artisan nano:upgrade   # re-stamps old versions
```

### Option B — Reverse only migration changes

```bash
php artisan migrate:rollback --step=N
```

This only reverses the last N migrations. It does **not** reverse `upgrade()` callbacks — those must be manually undone or re-run with corrected logic.

### Option C — Downgrade a single extension

If only one plugin/theme caused the issue:

1. Restore its directory to the previous version.
2. Manually update the DB version stamp:

   ```bash
   php artisan tinker
   >>> DB::table('plugins')->where('slug', 'blog')->update(['version' => '1.0.0'])
   ```

3. Roll back its migrations if it added any.

> **Always run `php artisan nano:status` after any recovery action** to confirm the DB and code versions are back in sync.

---

## Common Pitfalls

### 1. `nano:upgrade` aborts with "requires CMS X.Y.Z"

A plugin or theme declares a `cmsRequires()` constraint that the current CMS version does not satisfy.

**Fix:** Either update `config/platform.php` version (if the CMS was actually updated) or update the extension to relax its constraint.

---

### 2. Migrations ran but `nano:status` still shows "upgrade pending"

`upgrade()` or the DB version stamp failed silently.

**Fix:** Check `storage/logs/laravel.log`. Re-run:

```bash
php artisan nano:upgrade
```

The command is designed to be safe to re-run — it skips already-stamped versions.

---

### 3. New plugin migrations not running

Plugin migrations are only picked up if the plugin directory exists and `Plugin.php` is parseable at boot time. If a migration is missing:

```bash
php artisan migrate:status   # lists all known migrations and their status
```

Ensure the migration file is inside `plugins/{Name}/Database/Migrations/`.

---

### 4. `artisan down` left on after a failed upgrade

If the process was killed before the `finally` block ran:

```bash
php artisan up
```

---

### 5. `composer update` changed a transitive dependency and broke something

Run the full quality gate immediately after `composer update`:

```bash
composer test && composer stan && composer cs
```

If any gate fails, use `composer why` to trace the dependency chain and pin the problematic package:

```json
"conflict": {
    "vendor/package": "2.0.0"
}
```
