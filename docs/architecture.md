# Architecture

This document describes the system design, core data models, routing, and business logic of the **Nano CMS** platform.

For the plugin/theme engine, contracts, and hook system see [modular-architecture.md](modular-architecture.md).

---

## Table of Contents

1. [Overview](#overview)
2. [Directory Structure](#directory-structure)
3. [Core Database Schema](#core-database-schema)
4. [Core Enums](#core-enums)
5. [Core Models](#core-models)
6. [Core Routes](#core-routes)
7. [Controllers](#controllers)
8. [Policies](#policies)
9. [Middleware](#middleware)
10. [Core Services](#core-services)
11. [Frontend Architecture](#frontend-architecture)
12. [SEO](#seo)

---

## Overview

Nano CMS is a **modular, white-label Laravel 13 platform**. There is no API layer or SPA — all rendering is server-side Blade with Alpine.js for lightweight client-side interactivity.

The platform is split into three layers:

| Layer | Location | Responsibility |
|---|---|---|
| **Core** | `app/` | Users, auth, settings, plugin/theme engine |
| **Plugins** | `plugins/` | Vertical features: Blog, Membership, etc. |
| **Themes** | `themes/` | Public-facing look and feel |

**Role hierarchy:**

```
guest < member < author < admin
```

**Plugin boot flow:**

```
Request → AppServiceProvider → PluginServiceProvider (discovers + boots active plugins)
                             → ThemeServiceProvider (prepends active theme view path)
        → Plugin::boot() registers its own routes, views, policies, and event listeners
```

---

## Directory Structure

```
app/
  Core/
    Contracts/
      PluginContract.php    Interface every plugin must implement
      ThemeContract.php     Interface every theme must implement
    PluginManager.php       Discovers, activates, and boots plugins
    ThemeManager.php        Resolves and applies the active theme
    HookDispatcher.php      Thin wrapper around Laravel Event for plugin hooks
  Enums/                    Core platform enums (Role, MembershipStatus)
  Http/
    Controllers/            Core controllers only (Dashboard, Profile, Sitemap, Admin)
    Middleware/             RoleMiddleware
    Requests/               Core form requests
  Models/                   Core models (User, Setting, Page)
  Policies/                 Core authorization policies
  Providers/
    AppServiceProvider.php
    PluginServiceProvider.php   Discovers and boots all active plugins
    ThemeServiceProvider.php    Prepends active theme view path; registers @themeVite directive
  Seo/
    SeoData.php
    SeoService.php
  Services/
    SettingsService.php
    Admin/                  Admin-specific services (e.g. DashboardStatsService)
  View/Components/          Core Blade components (x-seo-head, x-app-layout, etc.)

plugins/
  Blog/                     Blog feature plugin (articles, categories, tags)
  Membership/               Membership/subscription plugin (plans, payments, access gating)

themes/
  TraderMentor/             Financial mentorship theme (requires Blog + Membership plugins)
  MinimalBlog/              Clean typography-focused blog-only theme

config/
  platform.php              active_theme slug; per-plugin overrides
  app.php / auth.php / ...  Standard Laravel config

database/
  migrations/               Core migrations (users, plugins, themes, settings, pages, cache, jobs)
  seeders/

resources/views/            Core views only (auth, dashboard, profile, admin/plugins, admin/themes)
routes/
  web.php                   Core routes; plugin routes are loaded by each Plugin::boot()
  auth.php                  Breeze auth routes
```

---

## Core Database Schema

### users

| Column | Type | Notes |
|---|---|---|
| id | bigint PK | |
| name | string | |
| email | string unique | |
| email_verified_at | timestamp nullable | |
| password | string | bcrypt hashed |
| role | enum | guest, member, author, admin — default: guest |
| membership_status | enum | inactive, active — default: inactive |
| remember_token | string nullable | |
| created_at / updated_at | timestamps | |

### plugins

| Column | Type | Notes |
|---|---|---|
| id | int PK | |
| slug | varchar(100) unique | snake_case identifier, e.g. `blog` |
| name | varchar(150) | Human-readable name |
| version | varchar(20) | Semantic version |
| is_active | tinyint(1) | Whether the plugin is enabled |
| installed_at | timestamp | |
| settings | JSON nullable | Per-plugin config overrides |
| created_at / updated_at | timestamps | |

### themes

| Column | Type | Notes |
|---|---|---|
| id | int PK | |
| slug | varchar(100) unique | e.g. `trader-mentor` |
| name | varchar(150) | |
| version | varchar(20) | |
| is_active | tinyint(1) | Only one theme should be active at a time |
| installed_at | timestamp | |
| settings | JSON nullable | |
| created_at / updated_at | timestamps | |

### settings

A flat key/value store for platform-wide configuration managed via the admin panel.

| Column | Type | Notes |
|---|---|---|
| id | int PK | |
| key | string unique | Dot-notation key, e.g. `site.name` |
| value | text nullable | |
| created_at / updated_at | timestamps | |

### pages

Static CMS pages managed via the admin panel.

| Column | Type | Notes |
|---|---|---|
| id | bigint PK | |
| title | string | |
| slug | string unique | |
| content | longText | |
| is_published | boolean | default: false |
| created_at / updated_at | timestamps | |

### Supporting tables (framework defaults)

- **password_reset_tokens**, **sessions**
- **cache**, **cache_locks**, **jobs**, **job_batches**, **failed_jobs**

### Plugin-owned tables

Plugin-specific tables (e.g. `articles`, `memberships`, `payments`, `plans`) are managed by their respective plugin's migrations under `plugins/{Name}/database/migrations/`. See each plugin's own documentation or migration files.

---

## Core Enums

All core enums are PHP 8.1 backed string enums in `app/Enums/`.

### Role

```php
Guest  = 'guest'
Member = 'member'
Author = 'author'
Admin  = 'admin'
```

Used on the `users` table. Controls access to the admin panel, content creation, and plugin-gated features.

### MembershipStatus

```php
Inactive = 'inactive'
Active   = 'active'
```

Stored on `users.membership_status` as a convenience column, kept in sync by the Membership plugin.

> Plugin-specific enums (e.g. `ArticleStatus`, `PaymentStatus`, `SubscriptionStatus`) live in their respective plugin's `Enums/` directory.

---

## Core Models

### User

**File:** `app/Models/User.php`

The only model that lives in core. Every plugin references `App\Models\User`.

Key helper methods:

| Method | Returns | Description |
|---|---|---|
| `isAdmin()` | bool | role === Admin |
| `isAuthor()` | bool | role === Author |
| `isMember()` | bool | role === Member |
| `hasRole(Role)` | bool | exact role match |
| `hasAnyRole(Role...)` | bool | any of the given roles |
| `hasActiveMembership()` | bool | membership_status === Active |
| `canAccessPremiumContent()` | bool | active membership AND role is Member/Author/Admin |

**Dynamic plugin relationships** — plugins register additional relationships on `User` at boot time via `User::resolveRelationUsing()` rather than adding them to the core model directly:

```php
// Registered by Blog plugin in Plugin::boot()
User::resolveRelationUsing('articles', fn($user) => $user->hasMany(Article::class, 'author_id'));

// Registered by Membership plugin in Plugin::boot()
User::resolveRelationUsing('membership', fn($user) => $user->hasOne(Membership::class)->latestOfMany());
User::resolveRelationUsing('memberships', fn($user) => $user->hasMany(Membership::class));
User::resolveRelationUsing('payments', fn($user) => $user->hasMany(Payment::class));
```

Implements `MustVerifyEmail`.

### Setting

**File:** `app/Models/Setting.php`

Simple key/value model. Use `SettingsService` to read/write settings rather than querying this model directly.

### Page

**File:** `app/Models/Page.php`

Static CMS pages. Scopes: `published()`.

---

## Core Routes

### Public

| Method | URI | Controller | Name |
|---|---|---|---|
| GET | `/` | Closure (welcome view) | — |
| GET | `/sitemap.xml` | `SitemapController` | — |

> Plugin routes (e.g. `/articles`, `/membership`) are registered by each plugin's `Plugin::boot()` and are only active when the plugin is enabled.

### Authenticated (middleware: `auth`, `verified`)

| Method | URI | Controller | Name |
|---|---|---|---|
| GET | `/dashboard` | Closure | `dashboard` |
| GET/PATCH/DELETE | `/profile` | `ProfileController` | `profile.*` |

### Admin only (prefix: `/admin`, middleware: `auth`, `role:admin`)

| Method | URI | Controller | Name |
|---|---|---|---|
| GET | `/admin` | `Admin\DashboardController` | `admin.dashboard` |
| GET | `/admin/users` | `Admin\UserController@index` | `admin.users.index` |
| GET | `/admin/users/{user}/edit` | `Admin\UserController@edit` | `admin.users.edit` |
| PATCH | `/admin/users/{user}` | `Admin\UserController@update` | `admin.users.update` |
| DELETE | `/admin/users/{user}` | `Admin\UserController@destroy` | `admin.users.destroy` |
| GET/POST | `/admin/settings` | `Admin\SettingsController` | `admin.settings.*` |
| GET/POST/DELETE | `/admin/pages` | `Admin\PageController` | `admin.pages.*` |
| GET | `/admin/plugins` | `Admin\PluginController@index` | `admin.plugins.index` |
| POST | `/admin/plugins/{slug}/toggle` | `Admin\PluginController@toggle` | `admin.plugins.toggle` |
| GET | `/admin/themes` | `Admin\ThemeController@index` | `admin.themes.index` |
| POST | `/admin/themes/{slug}/activate` | `Admin\ThemeController@activate` | `admin.themes.activate` |

### Auth (Laravel Breeze — `routes/auth.php`)

Login, register, password reset, email verification, password confirmation.

---

## Controllers

### Public

**`SitemapController`** — invokable, returns XML sitemap. Collects URLs from core and from active plugins via the `sitemap:urls` hook event.

### Authenticated

**`ProfileController`** — profile update, password change, account deletion.

### Admin

**`Admin\DashboardController`** — invokable, uses `DashboardStatsService` to aggregate counts and widget data. Plugins contribute widgets via the `admin:dashboard.widgets` hook.

**`Admin\UserController`** — CRUD for users. Prevents admins from demoting or deleting their own account.

**`Admin\SettingsController`** — reads and writes platform settings via `SettingsService`.

**`Admin\PageController`** — CRUD for static CMS pages.

**`Admin\PluginController`** — lists all discovered plugins with their active state. `toggle()` enables or disables a plugin (checks for dependency conflicts before disabling).

**`Admin\ThemeController`** — lists all discovered themes. `activate()` switches the active theme, clears the view cache (`Artisan::call('view:clear')`), and updates `config/platform.php`.

---

## Policies

Core authorization policies live in `app/Policies/`. Plugins register their own policies inside `Plugin::boot()`.

### PagePolicy

| Method | Logic |
|---|---|
| `view(?User, Page)` | Published pages are public |
| `create(User)` | Admin only |
| `update(User, Page)` | Admin only |
| `delete(User, Page)` | Admin only |

---

## Middleware

**`RoleMiddleware`** — checks `auth()->user()->hasAnyRole(...)` against comma-separated roles passed as parameter.

Usage in routes:

```php
->middleware('role:admin')
->middleware('role:author,admin')
```

Registered as `role` alias in `AppServiceProvider` (or bootstrap).

---

## Core Services

**`SettingsService`** — reads/writes platform settings from the `settings` table with a cache layer.

**`DashboardStatsService`** — aggregates admin dashboard statistics (user counts, active plugin list, theme info). Plugins add their own widget data via the `admin:dashboard.widgets` hook.

**`SeoService`** — shared SEO utility used by core and plugins to build `SeoData` objects for the `<x-seo-head>` component.

---

## Frontend Architecture

### Theme-driven rendering

All public-facing views are owned by the active theme. The `ThemeServiceProvider` prepends the active theme's view path ahead of plugin view paths:

1. `themes/{active-theme}/views/` — overrides everything
2. `plugins/{Plugin}/resources/views/` — plugin default views
3. `resources/views/` — core fallback views

### Dark/light mode

Dark mode is driven by the `dark` class on `<html>`. Tailwind is configured with `darkMode: 'class'`.

**FOUC prevention** — every standalone page layout includes this inline script **before** the CSS `<link>`:

```html
<script>(function(){if(localStorage.getItem('theme')!=='light'){document.documentElement.classList.add('dark');}})()</script>
```

**Alpine store** — defined in the active theme's `app.js`:

```js
Alpine.store('theme', {
    dark: true,
    init()   { this.dark = localStorage.getItem('theme') !== 'light'; this.apply(); },
    toggle() { this.dark = !this.dark; localStorage.setItem('theme', this.dark ? 'dark' : 'light'); this.apply(); },
    apply()  { document.documentElement.classList.toggle('dark', this.dark); },
});
```

Toggle in templates: `@click="$store.theme.toggle()"`

### Theme assets

Each theme compiles its own CSS/JS bundle. `vite.config.js` reads the `VITE_THEME` environment variable to resolve the active theme's entry points.

The `@themeVite` Blade directive replaces `@vite` and auto-resolves assets from the active theme's manifest:

```blade
@themeVite(['css/app.css', 'js/app.js'])
```

### Layouts

| File | Used by |
|---|---|
| `themes/{theme}/views/layouts/app.blade.php` | All authenticated + plugin public pages |
| `themes/{theme}/views/layouts/guest.blade.php` | Auth pages |
| `resources/views/components/layouts/admin.blade.php` | Admin panel (core-owned, not theme-overrideable) |

### Alpine.js patterns

- Navigation scroll detection: `@scroll.window` on nav root
- Mobile menu open/close: `x-show` + `x-transition`
- Confirm dialogs: `@submit.prevent="if(confirm(...)) $el.submit()"`
- Theme toggle: `$store.theme.toggle()`

---

## SEO

- **`<x-seo-head>`** component — renders `<title>`, `<meta name="description">`, Open Graph, and Twitter Card tags. Accepts a `$seo` (`SeoData`) object.
- **Sitemap** — `/sitemap.xml` via `SitemapController`. Collects URLs from active plugins via the `sitemap:urls` hook.
- **Schema.org** microdata — applied by plugin views (e.g. Blog's `show.blade.php`) using `itemscope`/`itemprop` attributes.
