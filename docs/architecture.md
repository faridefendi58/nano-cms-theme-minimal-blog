# Architecture

This document describes the system design, data models, routing, and business logic of the TraderMentor platform.

---

## Table of Contents

1. [Overview](#overview)
2. [Directory Structure](#directory-structure)
3. [Database Schema](#database-schema)
4. [Enums](#enums)
5. [Models](#models)
6. [Routes](#routes)
7. [Controllers](#controllers)
8. [Policies](#policies)
9. [Middleware](#middleware)
10. [Services](#services)
11. [Frontend Architecture](#frontend-architecture)
12. [SEO](#seo)

---

## Overview

TraderMentor is a **full-stack Laravel 13 MVC** application. There is no API layer or SPA — all rendering is server-side Blade with Alpine.js for lightweight client-side interactivity.

**Core user flows:**

```
Guest → Register → Verify Email → Upload Payment Proof → Admin Approves → Active Member
                                                                              ↓
                                                              Access premium articles
```

**Role hierarchy:**

```
guest < member < author < admin
```

---

## Directory Structure

```
app/
  Enums/              PHP 8.1 backed string enums
  Http/
    Controllers/
      Admin/          Admin panel controllers
      Auth/           Breeze auth controllers
    Requests/         Form request validation classes
    Middleware/       Custom middleware (RoleMiddleware)
  Models/             Eloquent models
  Policies/           Authorization policies
  Services/           Business logic (ArticleService, PaymentService, DashboardStatsService)
  Providers/
    AppServiceProvider.php
config/               Laravel configuration files
database/
  factories/          Model factories (UserFactory)
  migrations/         All schema migrations
  seeders/
resources/
  css/app.css         Tailwind + custom utilities
  js/app.js           Alpine.js store setup
  views/
    admin/            Admin panel Blade views
    articles/         Public article views
    auth/             Authentication views
    components/       Reusable Blade components
    layouts/          Base layout files
    membership/       Membership views
    profile/          Profile views
routes/
  web.php             All HTTP routes
  auth.php            Breeze auth routes (auto-included)
  console.php         Artisan command routes
```

---

## Database Schema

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

### articles

| Column | Type | Notes |
|---|---|---|
| id | bigint PK | |
| author_id | FK → users | cascade on delete |
| title | string | |
| slug | string unique | URL identifier |
| content | longText | raw text, HTML-escaped on render |
| excerpt | string(500) nullable | short summary |
| is_premium | boolean | default: false |
| status | enum | draft, published — default: draft |
| published_at | timestamp nullable | controls visibility |
| created_at / updated_at | timestamps | |

Indices: `(status, published_at)`, `author_id`

### memberships

| Column | Type | Notes |
|---|---|---|
| id | bigint PK | |
| user_id | FK → users | cascade on delete |
| status | enum | pending, active, expired — default: pending |
| start_date | date nullable | set on approval |
| end_date | date nullable | set on approval |
| created_at / updated_at | timestamps | |

Index: `(user_id, status)`

### payments

| Column | Type | Notes |
|---|---|---|
| id | bigint PK | |
| user_id | FK → users | cascade on delete |
| membership_id | FK → memberships nullable | null on delete |
| amount | decimal(10,2) | |
| proof | string | storage path to uploaded image/PDF |
| status | enum | pending, approved, rejected — default: pending |
| notes | text nullable | admin rejection/review notes |
| reviewed_by | FK → users nullable | null on delete |
| reviewed_at | timestamp nullable | |
| created_at / updated_at | timestamps | |

Index: `(user_id, status)`

### Supporting tables (Breeze defaults)

- **password_reset_tokens** — `(email PK, token, created_at)`
- **sessions** — `(id PK, user_id indexed, ip_address, user_agent, payload, last_activity)`
- **cache**, **cache_locks**, **jobs**, **job_batches**, **failed_jobs** — Laravel framework tables

---

## Enums

All enums are PHP 8.1 backed string enums located in `app/Enums/`.

### Role

```php
Guest  = 'guest'
Member = 'member'
Author = 'author'
Admin  = 'admin'
```

### MembershipStatus

```php
Inactive = 'inactive'
Active   = 'active'
```

Stored on the `users` table as a convenience column, updated in sync with the `memberships` table.

### ArticleStatus

```php
Draft     = 'draft'
Published = 'published'
```

### SubscriptionStatus

```php
Pending = 'pending'
Active  = 'active'
Expired = 'expired'
```

Stored on the `memberships` table.

### PaymentStatus

```php
Pending  = 'pending'
Approved = 'approved'
Rejected = 'rejected'
```

---

## Models

### User

**File:** `app/Models/User.php`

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

Relationships: `articles()` (HasMany), `membership()` (HasOne latest), `memberships()` (HasMany), `payments()` (HasMany)

Implements `MustVerifyEmail`.

---

### Article

**File:** `app/Models/Article.php`

Key scopes:

| Scope | Description |
|---|---|
| `published()` | status=Published AND published_at ≤ now() |
| `free()` | is_premium = false |

Key methods: `isPublished()`, `isDraft()`

**Important:** No `tags` or `category` columns exist. The article type (Free/Premium) is the only categorisation at this stage.

---

### Membership

**File:** `app/Models/Membership.php`

Relationships: `user()` (BelongsTo), `payments()` (HasMany)

Key methods: `isActive()`, `isPending()`

---

### Payment

**File:** `app/Models/Payment.php`

Relationships: `user()` (BelongsTo), `membership()` (BelongsTo), `reviewer()` (BelongsTo User via `reviewed_by`)

Key methods: `isPending()`, `isApproved()`

The `proof` column stores a filesystem path (relative to the configured disk). Access via `Storage::disk()->path($payment->proof)`.

---

## Routes

### Public

| Method | URI | Controller | Name |
|---|---|---|---|
| GET | `/` | Closure (welcome view) | — |
| GET | `/sitemap.xml` | `SitemapController` | — |
| GET | `/articles` | `ArticleController@index` | `articles.index` |
| GET | `/articles/{article:slug}` | `ArticleController@show` | `articles.show` |

### Authenticated (middleware: `auth`)

| Method | URI | Controller | Name |
|---|---|---|---|
| GET | `/dashboard` | Closure | `dashboard` |
| GET | `/membership` | `MembershipController@show` | `membership.show` |
| GET | `/membership/upload` | `MembershipController@create` | `membership.create` |
| POST | `/membership/upload` | `MembershipController@store` | `membership.store` |
| GET/PATCH/DELETE | `/profile` | `ProfileController` | `profile.*` |

### Author / Admin only (middleware: `auth`, `role:author,admin`)

| Method | URI | Controller | Name |
|---|---|---|---|
| GET | `/articles/create` | `ArticleController@create` | `articles.create` |
| POST | `/articles` | `ArticleController@store` | `articles.store` |
| GET | `/articles/{article:slug}/edit` | `ArticleController@edit` | `articles.edit` |
| PUT | `/articles/{article:slug}` | `ArticleController@update` | `articles.update` |
| DELETE | `/articles/{article:slug}` | `ArticleController@destroy` | `articles.destroy` |

### Admin only (prefix: `/admin`, middleware: `auth`, `role:admin`)

| Method | URI | Controller | Name |
|---|---|---|---|
| GET | `/admin` | `Admin\DashboardController` | `admin.dashboard` |
| GET | `/admin/users` | `Admin\UserController@index` | `admin.users.index` |
| GET | `/admin/users/{user}/edit` | `Admin\UserController@edit` | `admin.users.edit` |
| PATCH | `/admin/users/{user}` | `Admin\UserController@update` | `admin.users.update` |
| DELETE | `/admin/users/{user}` | `Admin\UserController@destroy` | `admin.users.destroy` |
| GET | `/admin/articles` | `Admin\ArticleController@index` | `admin.articles.index` |
| DELETE | `/admin/articles/{article}` | `Admin\ArticleController@destroy` | `admin.articles.destroy` |
| GET | `/admin/payments` | `Admin\PaymentController@index` | `admin.payments.index` |
| GET | `/admin/payments/{payment}` | `Admin\PaymentController@show` | `admin.payments.show` |
| GET | `/admin/payments/{payment}/proof` | `Admin\PaymentController@proof` | `admin.payments.proof` |
| PATCH | `/admin/payments/{payment}/approve` | `Admin\PaymentController@approve` | `admin.payments.approve` |
| PATCH | `/admin/payments/{payment}/reject` | `Admin\PaymentController@reject` | `admin.payments.reject` |

### Auth (Laravel Breeze — `routes/auth.php`)

Login, register, password reset, email verification, password confirmation.

---

## Controllers

### Public

**`ArticleController`** — lists and displays articles. The `show()` method fetches `$related` articles (same author, published, limit 3; falls back to latest 3 overall if empty) and passes them to the view.

**`SitemapController`** — invokable, returns XML sitemap of published free articles.

### Authenticated

**`MembershipController`** — shows current membership status and payment history; handles payment proof upload via `PaymentService`.

**`ProfileController`** — profile update, password change, account deletion.

### Admin

**`Admin\DashboardController`** — invokable, uses `DashboardStatsService` to aggregate counts and recent activity.

**`Admin\UserController`** — CRUD for users. Prevents admins from demoting or deleting their own account.

**`Admin\ArticleController`** — read + delete articles across all authors.

**`Admin\PaymentController`** — review payment proofs. `proof()` streams the file inline. `approve()` activates the membership and syncs `users.membership_status`. `reject()` expires the membership.

---

## Policies

### ArticlePolicy

**File:** `app/Policies/ArticlePolicy.php`

| Method | Logic |
|---|---|
| `before(User)` | Admins bypass all checks (return true) |
| `view(?User, Article)` | Published articles are public; premium articles require `canAccessPremiumContent()` |
| `create(User)` | Author or admin |
| `update(User, Article)` | Own article only (author), or admin via `before()` |
| `delete(User, Article)` | Own article only (author), or admin via `before()` |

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

## Services

**`ArticleService`** — handles article creation and update, including slug generation and `published_at` logic.

**`PaymentService`** — handles payment proof storage and membership record creation.

**`DashboardStatsService`** — aggregates statistics for the admin dashboard (user counts, payment counts by status, article counts, etc.).

---

## Frontend Architecture

### Theme system

Dark/light mode is driven by the `dark` class on `<html>`. Tailwind is configured with `darkMode: 'class'`.

**FOUC prevention** — every standalone page layout (e.g. `layouts/guest.blade.php`, `welcome.blade.php`) includes this inline script **before** the CSS `<link>`:

```html
<script>(function(){if(localStorage.getItem('theme')!=='light'){document.documentElement.classList.add('dark');}})()</script>
```

**Alpine store** — defined in `resources/js/app.js`:

```js
Alpine.store('theme', {
    dark: true,
    init()   { this.dark = localStorage.getItem('theme') !== 'light'; this.apply(); },
    toggle() { this.dark = !this.dark; localStorage.setItem('theme', this.dark ? 'dark' : 'light'); this.apply(); },
    apply()  { document.documentElement.classList.toggle('dark', this.dark); },
});
```

Toggle in templates: `@click="$store.theme.toggle()"`

### Custom CSS utilities (`resources/css/app.css`)

| Class | Purpose |
|---|---|
| `.bg-grid-light` | Subtle CSS grid overlay — light mode backgrounds |
| `.bg-grid-dark` | Subtle CSS grid overlay — dark mode backgrounds |
| `.line-clamp-3` | Truncate text to 3 lines (webkit) |
| `.nav-scrolled` | Nav backdrop-blur + theme-aware background on scroll |

Dark mode pagination overrides are also defined here.

### Layouts

| File | Used by |
|---|---|
| `layouts/app.blade.php` | All authenticated + article pages |
| `layouts/guest.blade.php` | Auth pages (login, register, etc.) |
| `components/layouts/admin.blade.php` | Admin panel pages |
| `welcome.blade.php` | Public homepage (standalone) |

### Alpine.js patterns

- Navigation scroll detection: `@scroll.window` on nav root
- Mobile menu open/close: `x-show` + `x-transition`
- Confirm dialogs: `@submit.prevent="if(confirm(...)) $el.submit()"`
- Theme toggle: `$store.theme.toggle()`

---

## SEO

- **`<x-seo-head>`** component — renders `<title>`, `<meta name="description">`, Open Graph and Twitter Card tags. Accepts `$seo` object.
- **Sitemap** — `/sitemap.xml` via `SitemapController`. Includes all published free articles.
- **Schema.org** microdata — `itemscope`/`itemprop` attributes on `<article>` in the article detail view (`articles/show.blade.php`).
