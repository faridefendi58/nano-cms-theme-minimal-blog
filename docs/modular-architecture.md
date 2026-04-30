# Nano CMS — Platform Architecture

**Author:** Senior Software Architect  
**Status:** Implemented ✅

---

## Table of Contents

1. [Vision](#1-vision)
2. [Design Principles](#2-design-principles)
3. [Directory Structure](#3-directory-structure)
4. [Core Concepts](#4-core-concepts)
   - [Plugin Contract](#41-plugin-contract)
   - [Theme Contract](#42-theme-contract)
   - [Hook System (Events)](#43-hook-system-events)
   - [Plugin Manager](#44-plugin-manager)
   - [Theme Manager](#45-theme-manager)
5. [Database Design](#5-database-design)
6. [View Resolution Strategy](#6-view-resolution-strategy)
7. [Asset Strategy](#7-asset-strategy)
8. [What Stays in Core](#8-what-stays-in-core)
9. [Risks & Trade-offs](#9-risks--trade-offs)
10. [Future Plugin Ideas](#10-future-plugin-ideas)

---

## 1. Vision

Nano CMS is a **white-label Laravel platform** where:

- The **core** handles users, auth, settings, routing scaffolding, and the plugin/theme engine.
- **Plugins** add vertical features: Blog, Membership, E-commerce, etc.
- **Themes** control the entire public-facing look and feel without touching plugin logic.
- Deploying a *new site* means: pick a theme, enable plugins, configure — done.

**Example deployments on the same codebase:**

| Site | Theme | Plugins |
|---|---|---|
| TraderMentor | `trader-mentor` | Blog, Membership |
| MinimalBlog | `minimal-blog` | Blog only |
| Any new site | Custom theme | Any combination |

---

## 2. Design Principles

| Principle | Rationale |
|---|---|
| **No external module package** | We use pure Laravel primitives (ServiceProviders, Events, View namespaces) — no `nwidart/laravel-modules` dependency to maintain |
| **Convention over configuration** | A plugin is discovered by existing in the `plugins/` directory with a `Plugin.php` class — no manual registration in config files |
| **Core stays dumb** | Core knows about the plugin/theme system but has zero knowledge of Blog or Membership concepts |
| **Themes are view-only** | A theme does not contain business logic — only Blade views, CSS/JS assets, and layout config |
| **Plugins own their data** | Each plugin ships with its own migrations, factories, and seeders |
| **Single entry point** | One `web.php` that auto-loads plugin routes; plugins do not need to be manually wired into routes |

---

## 3. Directory Structure

```
/
├── app/
│   ├── Core/
│   │   ├── Contracts/
│   │   │   ├── PluginContract.php
│   │   │   └── ThemeContract.php
│   │   ├── PluginManager.php
│   │   ├── ThemeManager.php
│   │   └── HookDispatcher.php
│   ├── Http/Controllers/      # Core only (Dashboard, Profile, Sitemap, Admin)
│   ├── Models/                # Core only (User, Setting, Page)
│   ├── Providers/
│   │   ├── AppServiceProvider.php
│   │   ├── PluginServiceProvider.php   # Discovers + boots all active plugins
│   │   └── ThemeServiceProvider.php    # Loads active theme views; @themeVite directive
│   └── ...
│
├── plugins/
│   ├── Blog/
│   │   ├── Plugin.php
│   │   ├── Http/
│   │   │   ├── Controllers/
│   │   │   │   ├── ArticleController.php
│   │   │   │   └── Admin/ArticleController.php
│   │   │   └── Requests/
│   │   ├── Models/
│   │   │   ├── Article.php
│   │   │   ├── Category.php
│   │   │   └── Tag.php
│   │   ├── Policies/
│   │   │   └── ArticlePolicy.php
│   │   ├── Services/
│   │   │   └── ArticleService.php
│   │   ├── Enums/
│   │   │   └── ArticleStatus.php
│   │   ├── Seo/
│   │   │   └── BlogSeoExtension.php
│   │   ├── routes/
│   │   │   └── web.php
│   │   ├── resources/
│   │   │   └── views/
│   │   │       ├── index.blade.php
│   │   │       └── show.blade.php
│   │   ├── database/
│   │   │   ├── migrations/
│   │   │   ├── factories/
│   │   │   └── seeders/
│   │   └── config/
│   │       └── blog.php
│   │
│   └── Membership/
│       ├── Plugin.php
│       ├── Http/Controllers/
│       ├── Models/           # Membership, Payment, Plan
│       ├── Services/         # MembershipService, PaymentService
│       ├── Enums/            # PaymentStatus, SubscriptionStatus
│       ├── routes/web.php
│       ├── resources/views/
│       ├── database/
│       └── config/
│           └── membership.php
│
├── themes/
│   ├── TraderMentor/
│   │   ├── Theme.php
│   │   ├── views/
│   │   │   ├── layouts/
│   │   │   │   ├── app.blade.php
│   │   │   │   └── guest.blade.php
│   │   │   ├── welcome.blade.php
│   │   │   ├── blog/                  # Overrides Blog plugin default views
│   │   │   │   ├── index.blade.php
│   │   │   │   └── show.blade.php
│   │   │   └── membership/            # Overrides Membership plugin default views
│   │   │       ├── plans.blade.php
│   │   │       └── show.blade.php
│   │   ├── assets/
│   │   │   ├── css/app.css
│   │   │   └── js/app.js
│   │   └── theme.json
│   │
│   └── MinimalBlog/
│       ├── Theme.php
│       ├── views/
│       ├── assets/
│       └── theme.json
│
├── config/
│   ├── platform.php   # active_theme, plugin settings
│   └── ...
│
└── resources/views/   # Core views only (dashboard, profile, auth, admin partials)
```

---

## 4. Core Concepts

### 4.1 Plugin Contract

Every plugin must implement this interface:

```php
// app/Core/Contracts/PluginContract.php

namespace App\Core\Contracts;

interface PluginContract
{
    /** Human-readable name, e.g. "Blog" */
    public function name(): string;

    /** Unique snake_case identifier, e.g. "blog" */
    public function slug(): string;

    /** Semantic version string, e.g. "1.0.0" */
    public function version(): string;

    /** Called once when the plugin is first installed (run migrations, seed defaults) */
    public function install(): void;

    /** Called when the plugin is activated (register routes, views, policies) */
    public function boot(): void;

    /** Called when the plugin is deactivated */
    public function deactivate(): void;

    /** Whether this plugin requires other plugins to be active */
    /** @return array<string> */
    public function requires(): array;
}
```

### 4.2 Theme Contract

```php
// app/Core/Contracts/ThemeContract.php

namespace App\Core\Contracts;

interface ThemeContract
{
    public function name(): string;          // "Trader Mentor"
    public function slug(): string;          // "trader-mentor"
    public function version(): string;       // "1.0.0"
    public function viewPath(): string;      // absolute path to views/
    public function assetManifest(): string; // path to compiled manifest.json
    /** @return array<string, mixed> */
    public function config(): array;         // colors, fonts, layout options
}
```

### 4.3 Hook System (Events)

Plugins communicate via Laravel Events — no direct coupling.

```php
// Example hooks plugins can fire / listen to:

platform:boot                  // Core fires after all plugins are booted
blog:article.created           // Blog fires when an article is created
blog:article.viewed            // Blog fires on article show()
membership:activated           // Membership fires when a member becomes active
membership:expired             // Membership fires on expiry check
admin:nav.items                // Core fires to collect admin nav entries from plugins
admin:dashboard.widgets        // Core fires to collect dashboard stat widgets
```

A plugin registers its own listeners inside its `Plugin::boot()` method:

```php
// plugins/Membership/Plugin.php boot()
Event::listen(
    \Plugins\Blog\Events\ArticleViewed::class,
    \Plugins\Membership\Listeners\CheckPremiumAccess::class,
);
```

This is how Membership can gate Blog content without Blog knowing about Membership.

### 4.4 Plugin Manager

```php
// app/Core/PluginManager.php

class PluginManager
{
    /** Scans plugins/ directory and returns all Plugin.php instances */
    public function discover(): Collection { ... }

    /** Returns only enabled plugins (checked against plugins table) */
    public function active(): Collection { ... }

    /** Boots all active plugins (registers routes, views, policies, listeners) */
    public function bootAll(): void { ... }

    /** Installs a plugin: runs its install(), inserts into plugins table */
    public function install(string $slug): void { ... }

    /** Enables/disables without uninstalling */
    public function toggle(string $slug, bool $active): void { ... }
}
```

### 4.5 Theme Manager

```php
// app/Core/ThemeManager.php

class ThemeManager
{
    /** Returns the active Theme instance */
    public function active(): ThemeContract { ... }

    /** Prepends the active theme's view path to Laravel's view finder */
    public function applyToViewFinder(): void { ... }

    /** Returns path to theme's compiled asset manifest */
    public function assetManifest(): string { ... }
}
```

---

## 5. Database Design

Two new core tables manage the plugin registry:

```sql
-- Tracks installed plugins
CREATE TABLE plugins (
    id          INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    slug        VARCHAR(100) NOT NULL UNIQUE,
    name        VARCHAR(150) NOT NULL,
    version     VARCHAR(20)  NOT NULL,
    is_active   TINYINT(1)   NOT NULL DEFAULT 1,
    installed_at TIMESTAMP   NOT NULL,
    settings    JSON         NULL,       -- per-plugin key-value config overrides
    created_at  TIMESTAMP,
    updated_at  TIMESTAMP
);

-- Tracks installed themes
CREATE TABLE themes (
    id          INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    slug        VARCHAR(100) NOT NULL UNIQUE,
    name        VARCHAR(150) NOT NULL,
    version     VARCHAR(20)  NOT NULL,
    is_active   TINYINT(1)   NOT NULL DEFAULT 0,
    installed_at TIMESTAMP   NOT NULL,
    settings    JSON         NULL,
    created_at  TIMESTAMP,
    updated_at  TIMESTAMP
);
```

All existing plugin-owned tables (articles, memberships, plans, payments, etc.) stay unchanged — they are simply claimed by their respective plugins.

---

## 6. View Resolution Strategy

This is the critical mechanism that makes themes work cleanly.

**Resolution order (highest priority first):**

1. `themes/{active-theme}/views/` — theme overrides everything
2. `plugins/{Plugin}/resources/views/` — plugin's own default views
3. `resources/views/` — core fallback views

**How it works:**

The `ThemeServiceProvider` prepends the active theme's view path to Laravel's `ViewFinder` on every request. Plugin views are registered under a namespace (`blog::`, `membership::`). The theme can override plugin views by placing files at the matching path.

```
# Blog plugin registers its views under the "blog" namespace:
view()->addNamespace('blog', plugins_path('Blog/resources/views'));

# Theme overrides the blog article list:
themes/TraderMentor/views/blog/index.blade.php
→ view('blog::index')  — resolves to the theme file first
```

**Layout override:**

The theme defines `themes/TraderMentor/views/layouts/app.blade.php`.
All plugin views use `@extends('layouts.app')` — the theme's layout is picked up automatically through the prepended view path.

---

## 7. Asset Strategy

**Approach:** each theme compiles its own CSS/JS bundle.

```
themes/TraderMentor/
├── assets/
│   ├── css/app.css         # Tailwind source
│   └── js/app.js           # Alpine.js source
└── public/                 # Compiled output symlinked into public/themes/TraderMentor/
```

`vite.config.js` at the root handles the currently-active theme's assets. When a new theme is added, it brings its own `vite.config.js` (or uses a shared config with different entry points).

The `ThemeManager::assetManifest()` returns the path to the compiled `manifest.json` for the active theme, which `@vite()` uses to resolve hashed asset URLs.

A helper directive:

```blade
{{-- In any blade layout --}}
@themeVite(['css/app.css', 'js/app.js'])
```

This replaces `@vite([...])` and auto-resolves assets from the active theme's manifest.

---

## 8. What Stays in Core

The following **never** move to a plugin or theme — they belong to the platform itself:

| Component | Reason |
|---|---|
| `User` model + `users` table | Every plugin needs to reference a User |
| `Role` enum | Role-based access is a platform-level concept |
| `Auth` controllers (Breeze) | Authentication is core infrastructure |
| `PluginManager`, `ThemeManager` | These are the platform engine |
| `AppServiceProvider` | Core bootstrap |
| `DashboardController` | The admin dashboard aggregates widgets from plugins via hooks |
| `SitemapController` | Collects URLs from all active plugins via a hook |
| `SeoService` | Used by both core and plugins |
| `RoleMiddleware` | Platform-level auth gate |
| Core migrations (`users`, `cache`, `jobs`) | Foundation tables |

---

## 9. Risks & Trade-offs

| Risk | Mitigation |
|---|---|
| Dynamic relation registration (`resolveRelationUsing`) is less discoverable than static | Add PHPDoc `@property-read` on `User` for all plugin-registered relations |
| Theme switching in production requires view cache clear | `ThemeController::activate()` calls `Artisan::call('view:clear')` + `config:clear` automatically |
| PHPStan may struggle with plugin namespaces | `plugins/` is included in `phpstan.neon` scan paths |
| Plugin migrations — Laravel doesn't auto-discover non-standard paths | Register plugin migration paths in `Plugin::boot()` via `$this->loadMigrationsFrom(...)` |
| Single root `vite.config.js` per theme | Root config reads `VITE_THEME` env var to resolve the active theme's entry points |

---

## 10. Future Plugin Ideas

With this foundation in place, these become simple additions:

| Plugin | Description |
|---|---|
| `Comments` | Per-post comment threads |
| `VideoLibrary` | Premium video content with progress tracking |
| `Bookmarks` | Save content to a personal reading list |
| `Referrals` | Referral codes and commission tracking |
| `Notifications` | In-app notification bell (uses platform Events) |
| `Ecommerce` | Product catalogue + orders |
| `LeadCapture` | Forms, email capture, webhook to Mailchimp/ConvertKit |
| `TradingSignals` | Short-form signal posts (entry, target, stop-loss) — domain-specific example |

Each plugin is approximately 1–3 days of work because the infrastructure (routing, views, DB, events) is already wired.
