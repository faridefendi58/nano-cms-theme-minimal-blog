# Modular Platform Architecture

**Status:** Phase 6 Complete ✅  
**Author:** Senior Software Architect  
**Goal:** Evolve TraderMentor into a reusable, theme-and-plugin-driven Laravel platform without breaking the current running application.

---

## Table of Contents

1. [Vision](#1-vision)
2. [Design Principles](#2-design-principles)
3. [Current State vs Target State](#3-current-state-vs-target-state)
4. [Directory Structure (Target)](#4-directory-structure-target)
5. [Core Concepts](#5-core-concepts)
   - [Plugin Contract](#51-plugin-contract)
   - [Theme Contract](#52-theme-contract)
   - [Hook System (Events)](#53-hook-system-events)
   - [Plugin Manager](#54-plugin-manager)
   - [Theme Manager](#55-theme-manager)
6. [Database Design](#6-database-design)
7. [View Resolution Strategy](#7-view-resolution-strategy)
8. [Asset Strategy](#8-asset-strategy)
9. [Phased Execution Plan](#9-phased-execution-plan)
   - [Phase 1 — Core Scaffold](#phase-1--core-scaffold-no-breaking-changes)
   - [Phase 2 — Blog Plugin](#phase-2--blog-plugin)
   - [Phase 3 — Membership Plugin](#phase-3--membership-plugin)
   - [Phase 4 — Trader Mentor Theme](#phase-4--trader-mentor-theme)
   - [Phase 5 — Plugin & Theme Admin UI](#phase-5--plugin--theme-admin-ui)
   - [Phase 6 — First New Deployment](#phase-6--first-new-deployment-proof-of-concept)
10. [What Stays in Core](#10-what-stays-in-core)
11. [Migration Strategy (zero downtime)](#11-migration-strategy-zero-downtime)
12. [Risks & Trade-offs](#12-risks--trade-offs)
13. [Future Plugin Ideas](#13-future-plugin-ideas)

---

## 1. Vision

Transform this Laravel application into a **white-label platform** where:

- The **core** handles users, auth, settings, routing scaffolding, and the plugin/theme engine.
- **Plugins** add vertical features: Blog, Membership, E-commerce, Trading Signals, etc.
- **Themes** control the entire public-facing look and feel without touching plugin logic.
- Deploying a *new site* means: pick a theme, enable plugins, configure — done.

The current TraderMentor site becomes **instance 1**: `Trader Mentor Theme` + `Blog Plugin` + `Membership Plugin`.

---

## 2. Design Principles

| Principle | Rationale |
|---|---|
| **No external module package** | We use pure Laravel primitives (ServiceProviders, Events, View namespaces) — no `nwidart/laravel-modules` dependency to maintain |
| **Convention over configuration** | A plugin is discovered by existing in the `plugins/` directory with a `Plugin.php` class — no manual registration in config files |
| **Core stays dumb** | Core knows about the plugin/theme system but has zero knowledge of Blog or Membership concepts |
| **Themes are view-only** | A theme does not contain business logic — only Blade views, CSS/JS assets, and layout config |
| **Plugins own their data** | Each plugin ships with its own migrations, factories, and seeders |
| **Backward compatibility** | Every phase is a non-breaking refactor of existing code; the site stays live throughout |
| **Single entry point** | One `web.php` that auto-loads plugin routes; plugins do not need to be manually wired into routes |

---

## 3. Current State vs Target State

### Current
```
app/
├── Http/Controllers/       # Blog + Membership + Admin all mixed
├── Models/                 # Article, Membership, Payment, Plan, User all in one namespace
├── Services/               # ArticleService, MembershipService, PaymentService flat list
resources/views/
├── articles/               # Blog views
├── membership/             # Membership views
├── admin/articles/         # Admin blog views
├── admin/payments/         # Admin membership views
routes/web.php              # All routes in one file
```

### Target
```
plugins/
├── Blog/
│   ├── Plugin.php          # Manifest + boot logic
│   ├── Http/Controllers/
│   ├── Models/
│   ├── Services/
│   ├── routes/web.php
│   ├── resources/views/    # Default (theme-overrideable) views
│   └── database/
├── Membership/
│   ├── Plugin.php
│   └── ...same structure...
themes/
├── trader-mentor/
│   ├── Theme.php           # Manifest
│   ├── views/              # Overrides resources/views/ + plugin default views
│   │   ├── layouts/
│   │   ├── blog/
│   │   └── membership/
│   └── assets/             # Theme-specific CSS/JS (compiled into public/themes/)
app/                        # Core only: User, Auth, Settings, PluginManager, ThemeManager
resources/views/            # Core views: dashboard, profile, welcome
```

---

## 4. Directory Structure (Target)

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
│   ├── Http/Controllers/      # Core only (Dashboard, Profile, Sitemap)
│   ├── Models/                # Core only (User)
│   ├── Providers/
│   │   ├── AppServiceProvider.php
│   │   ├── PluginServiceProvider.php   # NEW — discovers + boots all plugins
│   │   └── ThemeServiceProvider.php    # NEW — loads active theme views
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
│       ├── Enums/            # MembershipStatus, PaymentStatus, SubscriptionStatus
│       ├── routes/web.php
│       ├── resources/views/
│       ├── database/
│       └── config/
│           └── membership.php
│
├── themes/
│   └── trader-mentor/
│       ├── Theme.php
│       ├── views/
│       │   ├── layouts/
│       │   │   ├── app.blade.php
│       │   │   └── guest.blade.php
│       │   ├── welcome.blade.php
│       │   ├── blog/                  # Overrides Blog plugin default views
│       │   │   ├── index.blade.php
│       │   │   └── show.blade.php
│       │   └── membership/            # Overrides Membership plugin default views
│       │       ├── plans.blade.php
│       │       └── show.blade.php
│       ├── assets/
│       │   ├── css/app.css
│       │   └── js/app.js
│       └── theme.json
│
├── config/
│   ├── platform.php   # active_theme, plugin settings
│   └── ...
│
└── resources/views/   # Core views only (dashboard, profile, auth partials)
```

---

## 5. Core Concepts

### 5.1 Plugin Contract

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

### 5.2 Theme Contract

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

### 5.3 Hook System (Events)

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

### 5.4 Plugin Manager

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

### 5.5 Theme Manager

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

## 6. Database Design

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

## 7. View Resolution Strategy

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
themes/trader-mentor/views/blog/index.blade.php
→ view('blog::index')  — resolves to the theme file first
```

**Layout override:**

The theme defines `themes/trader-mentor/views/layouts/app.blade.php`.
All plugin views use `@extends('layouts.app')` — the theme's layout is picked up automatically through the prepended view path.

---

## 8. Asset Strategy

**Approach:** each theme compiles its own CSS/JS bundle.

```
themes/trader-mentor/
├── assets/
│   ├── css/app.css         # Tailwind source
│   └── js/app.js           # Alpine.js source
└── public/                 # Compiled output symlinked into public/themes/trader-mentor/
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

## 9. Phased Execution Plan

Each phase is self-contained. The application runs correctly after each phase with no broken features.

---

### Phase 1 — Core Scaffold (no breaking changes)

**Goal:** Add the modular infrastructure alongside existing code. Nothing moves yet.

**Tasks:**

- [x] 1.1 Create `app/Core/Contracts/PluginContract.php`
- [x] 1.2 Create `app/Core/Contracts/ThemeContract.php`
- [x] 1.3 Create `app/Core/PluginManager.php` (discovery + boot, no DB yet)
- [x] 1.4 Create `app/Core/ThemeManager.php` (reads `config/platform.php`)
- [x] 1.5 Create `app/Core/HookDispatcher.php` (thin wrapper around Laravel Event)
- [x] 1.6 Create `app/Providers/PluginServiceProvider.php` — register + boot active plugins
- [x] 1.7 Create `app/Providers/ThemeServiceProvider.php` — prepend theme view path
- [x] 1.8 Register both providers in `bootstrap/providers.php`
- [x] 1.9 Create `config/platform.php` with `active_theme = 'trader-mentor'` and `plugins = []`
- [x] 1.10 Create migration: `create_plugins_table` + `create_themes_table`
- [x] 1.11 Add helper function `plugins_path(string $path = '')` → resolves to `base_path('plugins/' . $path)`
- [x] 1.12 Add `ThemeServiceProvider` to prepend `resources/views` (core fallback) — ensures nothing breaks before themes exist
- [x] 1.13 Write tests: `PluginManagerTest` (discovery finds nothing gracefully), `ThemeManagerTest` (active returns fallback)

**Deliverable:** App runs identically. Foundation exists. Zero visible change.

---

### Phase 2 — Blog Plugin

**Goal:** Move all Blog code (articles, categories, tags) out of `app/` and into `plugins/Blog/`.

**Tasks:**

- [x] 2.1 Create `plugins/Blog/` directory skeleton (see structure above)
- [x] 2.2 Create `plugins/Blog/Plugin.php` implementing `PluginContract`
- [x] 2.3 Move (copy first, verify, then delete) models:
  - `app/Models/Article.php` → `plugins/Blog/Models/Article.php`
  - `app/Models/Category.php` → `plugins/Blog/Models/Category.php`
  - `app/Models/Tag.php` → `plugins/Blog/Models/Tag.php`
  - Update namespace to `Plugins\Blog\Models\`
- [x] 2.4 Move enum `app/Enums/ArticleStatus.php` → `plugins/Blog/Enums/ArticleStatus.php`
- [x] 2.5 Move services: `ArticleService.php` → `plugins/Blog/Services/`
- [x] 2.6 Move controllers:
  - `ArticleController.php` → `plugins/Blog/Http/Controllers/`
  - `Admin/ArticleController.php` → `plugins/Blog/Http/Controllers/Admin/`
  - `Admin/CategoryController.php` → `plugins/Blog/Http/Controllers/Admin/`
  - `Admin/TagController.php` → `plugins/Blog/Http/Controllers/Admin/`
- [x] 2.7 Move requests: `StoreArticleRequest`, `UpdateArticleRequest` → `plugins/Blog/Http/Requests/`
- [x] 2.8 Move policy: `ArticlePolicy.php` → `plugins/Blog/Policies/`
- [x] 2.9 Create `plugins/Blog/routes/web.php` — extract article + admin article routes from `routes/web.php`
- [x] 2.10 Move views to `plugins/Blog/resources/views/` (flat view names: `index`, `show`, `admin/index`, `admin/create`, `admin/edit`, `admin/_form`)
- [x] 2.11 Move migrations into `plugins/Blog/database/migrations/` — they still run via the Blog plugin's `boot()` or via `migrate --path`
- [x] 2.12 In `Plugin::boot()` register: routes, view namespace (`blog`), policy, admin nav hook
- [x] 2.13 Update all `view('articles.xxx')` calls → `view('blog::xxx')`, update all `@extends`/`@include` accordingly
- [x] 2.14 Add `use` statements in any core file that referenced `App\Models\Article` → `Plugins\Blog\Models\Article`
- [x] 2.15 Update `User` model relationship: `articles()` either moved or replaced with a lazy-loaded dynamic relation via the Blog plugin (see note below)
- [x] 2.16 Run full test suite, fix any namespace regressions
- [x] 2.17 Add `blog` entry to `plugins` table (seeded as active)

> **Note on User ↔ Article:** The `User` model in core should not know about the `Article` model in a plugin. Two options: (a) use a dynamic relationship registered by the Blog plugin in its `boot()` via `User::resolveRelationUsing()` — this is the cleanest Laravel approach; (b) keep a thin `HasArticles` trait in core that is conditionally included. Option (a) is preferred.

**Deliverable:** `/articles` works. Admin articles work. All article code lives in `plugins/Blog/`.

---

### Phase 3 — Membership Plugin

**Goal:** Move all Membership/Payment/Plan code into `plugins/Membership/`.

**Tasks:**

- [x] 3.1 Create `plugins/Membership/` skeleton
- [x] 3.2 Create `plugins/Membership/Plugin.php`
- [x] 3.3 Move models: `Membership`, `Payment`, `Plan` → `plugins/Membership/Models/`
- [x] 3.4 Move enums: `PaymentStatus`, `SubscriptionStatus`, `PlanFeature` → `plugins/Membership/Enums/` (`MembershipStatus` stays in core — it is a `users` table column cast)
- [x] 3.5 Move services: `MembershipService`, `PaymentService` → `plugins/Membership/Services/`
- [x] 3.6 Move controllers:
  - `MembershipController` → `plugins/Membership/Http/Controllers/`
  - `Admin/PaymentController` → `plugins/Membership/Http/Controllers/Admin/`
  - `Admin/PlanController` → `plugins/Membership/Http/Controllers/Admin/`
- [x] 3.7 Move requests: `SubmitPaymentProofRequest`, `StorePlanRequest`, `UpdatePlanRequest` → `plugins/Membership/Http/Requests/`
- [x] 3.8 Create `plugins/Membership/routes/web.php` — extract `/membership/*` + admin payment + admin plan routes
- [x] 3.9 Move views to `plugins/Membership/resources/views/`
- [x] 3.10 Move migrations to `plugins/Membership/database/migrations/`
- [x] 3.11 Move seeder: `PlanSeeder` uses updated `Plugins\Membership` namespace; `MembershipPluginSeeder` created
- [x] 3.12 Content gating via `canAccessPremiumContent()` on User (uses core `membership_status` column — already decoupled)
- [x] 3.13 Register dynamic User relationships from Membership plugin: `membership()`, `memberships()`, `payments()`
- [x] 3.14 The `Role` enum and `MembershipStatus` enum stay in core `app/Enums/`
- [x] 3.15 Run full test suite — 46/46 passing, PHPStan 0 errors, PHPCS clean

**Deliverable:** `/membership/*` works. Admin payments + plans work. Membership code lives in `plugins/Membership/`.

---

### Phase 4 — Trader Mentor Theme

**Goal:** Move the current public-facing frontend into `themes/trader-mentor/` so it can be swapped.

**Tasks:**

- [x] 4.1 Create `themes/trader-mentor/` skeleton
- [x] 4.2 Create `themes/trader-mentor/Theme.php` implementing `ThemeContract`
- [x] 4.3 Create `themes/trader-mentor/theme.json`:
  ```json
  {
    "name": "Trader Mentor",
    "slug": "trader-mentor",
    "version": "1.0.0",
    "description": "Financial mentorship and trading education theme",
    "accent": "#f59e0b",
    "plugins_required": ["blog", "membership"]
  }
  ```
- [x] 4.4 Copy (not move) public-facing views into `themes/trader-mentor/views/`:
  - `resources/views/layouts/app.blade.php` → `themes/trader-mentor/views/layouts/app.blade.php`
  - `resources/views/layouts/guest.blade.php` → `themes/trader-mentor/views/layouts/guest.blade.php`
  - `resources/views/welcome.blade.php` → `themes/trader-mentor/views/welcome.blade.php`
  - `plugins/Blog/resources/views/index.blade.php` → `themes/trader-mentor/views/blog/index.blade.php`
  - `plugins/Blog/resources/views/show.blade.php` → `themes/trader-mentor/views/blog/show.blade.php`
  - `plugins/Membership/resources/views/plans.blade.php` → `themes/trader-mentor/views/membership/plans.blade.php`
  - … (all public-facing plugin views)
- [x] 4.5 Strip theme-specific styling from plugin default views (plugin defaults become plain/minimal Blade)
- [x] 4.6 Move `resources/css/app.css` + `resources/js/app.js` → `themes/trader-mentor/assets/`
- [x] 4.7 Update `vite.config.js` to dynamically resolve entry points from the active theme
- [x] 4.8 Implement `@themeVite` Blade directive in `ThemeServiceProvider`
- [x] 4.9 Update all layouts to use `@themeVite` instead of `@vite`
- [x] 4.10 Activate `ThemeManager` to prepend theme view path ahead of plugin view paths
- [x] 4.11 Verify every public page still renders identically
- [x] 4.12 Add `trader-mentor` entry to `themes` table (seeded as active)

**Deliverable:** The site looks identical. The entire frontend now lives in `themes/trader-mentor/`. Creating a new theme only requires adding a new directory under `themes/` and setting it as active.

---

### Phase 5 — Plugin & Theme Admin UI

**Goal:** Admins can enable/disable plugins and switch themes from the admin panel without touching code.

**Tasks:**

- [x] 5.1 Create `Admin/PluginController.php` in core (not in any plugin)
  - `index()` — list all discovered plugins with enabled/disabled state
  - `toggle(string $slug)` — enable or disable a plugin
- [x] 5.2 Create `Admin/ThemeController.php` in core
  - `index()` — list all discovered themes with active state
  - `activate(string $slug)` — set a theme as active (updates `config/platform.php` + cache)
- [x] 5.3 Create admin views: `resources/views/admin/plugins/index.blade.php`, `themes/index.blade.php`
- [x] 5.4 Add "Plugins" and "Themes" entries to admin sidebar navigation
- [x] 5.5 Implement route protection: these routes are `admin`-only, same as existing admin middleware
- [x] 5.6 Theme switching must trigger `php artisan view:clear` programmatically (can use `Artisan::call('view:clear')`)
- [x] 5.7 Add plugin dependency check: warn if disabling a plugin that another active plugin `requires()`

**Deliverable:** Admin can manage the platform from the UI. Toggling a plugin disables its routes, views, and listeners without a code deploy.

---

### Phase 6 — First New Deployment (Proof of Concept)

**Goal:** Deploy the *same codebase* as a completely different site (e.g. a simple blog with no membership) using only configuration.

**Tasks:**

- [x] 6.1 Create `.env.minimal-blog.example` demonstrating a Blog-only deployment config
- [x] 6.2 Create `trader_minimal_blog` database + `MinimalBlogSeeder` (Blog plugin only, minimal-blog theme)
- [x] 6.3 Create `themes/minimal-blog/` — clean, typography-focused theme (no amber/membership branding)
- [x] 6.4 `MinimalBlogSeeder` seeds only Blog as active; Membership is entirely absent from the plugins table
- [x] 6.5 `PluginIsolationTest` proves `PluginManager::active()` excludes disabled plugins (the mechanism that prevents route registration on a fresh boot)
- [x] 6.6 Admin sidebar hides Payments/Plans at runtime via `PluginManager::active()` check; verified by passing feature tests

**Deliverable:** Proof the architecture works. One codebase, two sites.

---

## 10. What Stays in Core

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

## 11. Migration Strategy (zero downtime)

The refactor is done in place — we are not creating a new repository. The strategy:

1. **Always copy first, verify, then delete.** Move code in two commits: `[copy]` and `[delete original]`.
2. **Add namespace aliases in `app/` during transition.** While Blog is being extracted, add `class_alias()` calls in `AppServiceProvider` so any code referencing `App\Models\Article` still works until all references are updated.
3. **Feature flags.** Each phase can be toggled via `config/platform.php`. If Phase 2 is unstable, set `plugins: []` and the app falls back to the original `routes/web.php`.
4. **Run `composer stan` + `composer cs` + full test suite after each phase** before merging.
5. **Database migrations never move.** Existing migration files stay where they are. Plugin migrations are only used for *new* plugin-owned tables going forward. The `plugins/Blog/database/migrations/` directory contains symlinks or references for documentation — the actual files are not re-run.

---

## 12. Risks & Trade-offs

| Risk | Mitigation |
|---|---|
| Dynamic relation registration (`resolveRelationUsing`) is less discoverable than static | Add PHPDoc `@property-read` on `User` for all plugin-registered relations |
| Theme switching in production requires view cache clear | `ThemeController::activate()` calls `Artisan::call('view:clear')` + `config:clear` automatically |
| PHPStan may struggle with plugin namespaces | Add `plugins/` to `phpstan.neon` scan paths |
| Quill/editor content is currently stored as raw HTML | No change — this is a data concern, not architecture |
| Plugin migrations in `plugins/Blog/database/migrations/` — Laravel doesn't auto-discover them | Register plugin migration paths in `Plugin::boot()` via `$this->loadMigrationsFrom(...)` |
| Two Vite configs (core + per-theme) | Use a single root `vite.config.js` that reads `VITE_THEME` env var to resolve theme entry point |

---

## 13. Future Plugin Ideas

With this foundation in place, these become simple additions:

| Plugin | Description |
|---|---|
| `TradingSignals` | Short-form signal posts (entry, target, stop-loss) |
| `VideoLibrary` | Premium video content with progress tracking |
| `Comments` | Per-article comment threads for members |
| `Bookmarks` | Save articles to a personal reading list |
| `Referrals` | Referral codes and commission tracking |
| `Notifications` | In-app notification bell (uses platform Events) |
| `Ecommerce` | Product catalogue + orders (replaces Membership for non-SaaS sites) |
| `LeadCapture` | Forms, email capture, webhook to Mailchimp/ConvertKit |

Each plugin is approximately 1–3 days of work because the infrastructure (routing, views, DB, events) is already wired.

---

## Execution Summary

| Phase | Scope | Effort | Breaking |
|---|---|---|---|
| ✅ 1 — Core Scaffold | Add PluginManager, ThemeManager, providers, config | ~4h | No |
| ✅ 2 — Blog Plugin | Extract Article/Category/Tag into plugin | ~1d | No |
| ✅ 3 — Membership Plugin | Extract Membership/Payment/Plan into plugin | ~1d | No |
| ✅ 4 — Trader Mentor Theme | Move public views + assets into theme directory | ~1d | No |
| ✅ 5 — Admin UI | Plugin/theme management in admin panel | ~4h | No |
| ✅ 6 — New Deployment PoC | Spin up a plain blog site, validate modularity | ~2h | N/A |

**Total estimated effort: ~4 days** for a fully modular, white-label platform.
