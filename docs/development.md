# Development Guide

Standards, workflow, and rules for contributing to **Nano CMS**.

---

## Table of Contents

1. [Prerequisites](#prerequisites)
2. [Local Setup](#local-setup)
3. [Development Workflow](#development-workflow)
4. [Code Standards](#code-standards)
5. [PHP Conventions](#php-conventions)
6. [Blade Conventions](#blade-conventions)
7. [Frontend Conventions](#frontend-conventions)
8. [Database Conventions](#database-conventions)
9. [Testing](#testing)
10. [Git Workflow](#git-workflow)
11. [Common Pitfalls](#common-pitfalls)

---

## Prerequisites

- PHP 8.3+ (`php -v`)
- Composer 2 (`composer -V`)
- Node.js 20+ and npm (`node -v`, `npm -v`)
- MySQL 8+ or MariaDB 10.6+
- Git

---

## Local Setup

```bash
git clone <repo-url> nano && cd nano
composer setup        # installs deps, sets up .env, migrates, builds assets
```

Edit `.env`:

```
APP_NAME=Nano CMS
APP_URL=http://localhost:8000
DB_DATABASE=nano
DB_USERNAME=root
DB_PASSWORD=your_password
```

Start dev:

```bash
composer dev
# Runs: artisan serve + queue:listen + pail + npm run dev (concurrently)
```

---

## Development Workflow

### Before starting any feature

```bash
git pull origin main
composer install
npm install
php artisan migrate
```

### After making changes

```bash
# 1. Static analysis
composer stan

# 2. Code style check
composer cs

# 3. Auto-fix style issues
composer cs-fix

# 4. Run tests
composer test

# 5. Rebuild assets (after Blade/CSS/JS changes)
npm run build

# 6. Clear view cache (after Blade changes)
php artisan view:clear
```

**All four gates must pass before committing:** PHPStan (0 errors), PHPCS (0 violations), all tests green, clean build.

---

## Code Standards

### PHP — PHPStan Level 6

- All code in `app/` and `plugins/` is analysed at PHPStan level 6 with Larastan
- Run: `composer stan`
- Config: `phpstan.neon` — `treatPhpDocTypesAsCertain: false`
- No suppression of errors with `@phpstan-ignore` unless absolutely unavoidable; document why

### PHP — PHPCS Squiz 120 chars

- Ruleset: Squiz, 120-character line limit
- Run check: `composer cs`
- Auto-fix: `composer cs-fix` (uses PHP_CodeSniffer's `phpcbf`)
- Configured via `phpcs.xml` (or inline in `composer.json`)

### PHP version target

PHP 8.3. Use modern syntax:
- Named arguments where they aid readability
- Match expressions over switch where appropriate
- Readonly properties for value objects
- Backed enums (already in use — follow existing patterns)
- Constructor property promotion

---

## PHP Conventions

### Controllers

- Keep controllers thin. Move business logic to a **Service class** in `app/Services/`.
- Use **Form Requests** (`app/Http/Requests/`) for all validation — never validate in the controller body.
- Use **Policies** for authorization — call `$this->authorize(...)` or `Gate::authorize(...)`.
- Return types must be declared (`Response`, `RedirectResponse`, `View`, etc.)

```php
// Good
public function store(StoreArticleRequest $request): RedirectResponse
{
    $article = $this->articleService->create($request->validated(), $request->user());
    return redirect()->route('articles.show', $article)->with('success', 'Article created.');
}

// Bad — validation in controller, no return type
public function store(Request $request)
{
    $request->validate([...]);
    Article::create([...]);
    return redirect()->back();
}
```

### Models

- Explicitly define `$fillable` — never use `$guarded = []`.
- Declare `$casts` for all enum, boolean, datetime, and decimal columns.
- Keep model methods/scopes focused. Heavy query logic belongs in a Repository or Service.
- Relationships must declare generic types in PHPDoc:

```php
/** @return HasMany<Article> */
public function articles(): HasMany
{
    return $this->hasMany(Article::class, 'author_id');
}
```

### Enums

Core enums live in `app/Enums/`. Plugin-specific enums live in `plugins/{Name}/Enums/`. All are backed string enums:

```php
enum ArticleStatus: string
{
    case Draft     = 'draft';
    case Published = 'published';
}
```

Always cast enum columns in the model. Never compare against raw strings — use enum cases:

```php
// Good
if ($article->status === ArticleStatus::Published) { ... }

// Bad
if ($article->status === 'published') { ... }
```

### Services

- Services are plain PHP classes with typed constructor dependencies.
- Register them in `AppServiceProvider` if they need interface binding, otherwise let the container auto-resolve.
- Services should not know about HTTP (no `Request`, no `redirect()`). Return data/models/exceptions.

### Middleware

Custom middleware lives in `app/Http/Middleware/`. Register aliases in `bootstrap/app.php` or `AppServiceProvider`.

Current alias: `role` → `RoleMiddleware`

---

## Blade Conventions

### Auth guards

**Always** wrap `Auth::user()` calls in `@auth` / `@can` guards in Blade:

```blade
{{-- Good --}}
@auth
    <span>{{ auth()->user()->name }}</span>
@endauth

{{-- Bad — throws on guest pages --}}
<span>{{ Auth::user()->name }}</span>
```

### Dark mode

Use **explicit dark color values** — never opacity hacks:

```blade
{{-- Good --}}
<div class="bg-white dark:bg-gray-900">

{{-- Bad — barely visible, inconsistent --}}
<div class="bg-white dark:bg-white/2">
```

Standard dark background scale used in this project:

| Layer | Light | Dark |
|---|---|---|
| Page background | `bg-gray-50` / `bg-white` | `dark:bg-gray-950` |
| Card / panel | `bg-white` | `dark:bg-gray-900` |
| Hover / elevated card | `bg-gray-50` | `dark:bg-gray-800` |
| Border | `border-gray-100` / `border-gray-200` | `dark:border-white/5` / `dark:border-white/10` |

### FOUC prevention

Any **standalone layout** (not using `x-app-layout`) must include the FOUC script before `@vite`:

```html
<script>(function(){if(localStorage.getItem('theme')!=='light'){document.documentElement.classList.add('dark');}})()</script>
@vite(['resources/css/app.css', 'resources/js/app.js'])
```

### After any Blade change

```bash
php artisan view:clear
```

### Component naming

Blade components in `resources/views/components/`:
- Root-level components: `<x-component-name>`
- Namespaced (e.g. admin): `<x-admin.badge>`

---

## Frontend Conventions

### Tailwind

- Tailwind v3, `darkMode: 'class'` (configured in `tailwind.config.js`)
- Plugin: `@tailwindcss/forms`
- After adding new Tailwind classes to Blade: run `npm run build` to regenerate CSS
- Custom utilities defined in `resources/css/app.css` under `@layer utilities` or `@layer components`

### Alpine.js

- Alpine v3 — imported globally in `resources/js/app.js`
- Use `x-data`, `x-show`, `x-transition`, `@click`, `:class` etc.
- Global state via `Alpine.store('name', {...})` — only for truly global state (e.g. theme)
- Prefer local `x-data` for component state

### Accent color

The accent palette is **theme-defined**. Each theme declares its own primary color in `theme.json` and implements it in its CSS. The active theme's stylesheet overrides any framework defaults.

When building a new theme, avoid Breeze's default indigo/blue unless it fits the design. Define custom utilities in the theme's `assets/css/app.css` under `@layer utilities`.

### Build

```bash
npm run dev    # development with HMR
npm run build  # production build (required before deploy)
```

Build output goes to `public/build/`. The manifest is at `public/build/manifest.json`.

---

## Database Conventions

### Migrations

- One migration = one logical change.
- Migration file names: `YYYY_MM_DD_HHMMSS_description.php`
- Always write a `down()` method that fully reverses `up()`.
- Add indices for any column used in `WHERE`, `ORDER BY`, or as a foreign key.
- Enum columns must mirror their PHP enum cases exactly.

### Queries

- Use Eloquent scopes for reusable query conditions.
- Eager-load relationships to avoid N+1 — use `with('author')`, `with('payments')` etc.
- For paginated admin lists: `.paginate(20)` with `->withQueryString()`.
- Never load all records of unbounded tables without pagination or limit.

### Seeders

- `DatabaseSeeder` is the entry point.
- Use factories (`UserFactory`, etc.) — do not hardcode data in seeders.
- Production-safe seeders should use `firstOrCreate`.

---

## Testing

### Core application tests

```bash
composer test
# Equivalent to: php artisan config:clear && vendor/bin/phpunit
```

**Test files:**
- `tests/Unit/` — unit tests for services, models, helpers
- `tests/Feature/` — HTTP tests (controller, policy, middleware behaviour)

**Framework:** PHPUnit 12 (`vendor/bin/phpunit`)

**Conventions:**
- Use `RefreshDatabase` trait in Feature tests.
- Use model factories — never raw `DB::insert()` in tests.
- Test the policy logic, not just happy paths.

### Plugin tests

Each plugin owns its test suite entirely — nothing is hardcoded in the root
`phpunit.xml` or `composer.json`. To run a plugin's tests:

```bash
# Run all Shop plugin tests
vendor/bin/phpunit -c plugins/Shop/phpunit.xml

# Run only unit tests
vendor/bin/phpunit -c plugins/Shop/phpunit.xml --testsuite "Shop Unit"

# Run only feature tests
vendor/bin/phpunit -c plugins/Shop/phpunit.xml --testsuite "Shop Feature"

# Run a specific test class or method
vendor/bin/phpunit -c plugins/Shop/phpunit.xml --filter CartServiceTest
vendor/bin/phpunit -c plugins/Shop/phpunit.xml --filter adminCanCreateProduct
```

The pattern for every plugin is the same — replace `Shop` with the plugin name:

```bash
vendor/bin/phpunit -c plugins/{PluginName}/phpunit.xml
```

### Plugin test structure

A plugin's test suite lives entirely inside its own directory:

```
plugins/Shop/
├── phpunit.xml          ← PHPUnit config (points to Tests/bootstrap.php)
└── Tests/
    ├── bootstrap.php    ← loads app autoloader, registers test namespaces,
    │                       activates the plugin in the test DB before boot
    ├── ShopTestCase.php ← abstract base (runs migrations, DatabaseTransactions)
    ├── Unit/            ← pure unit tests (no HTTP, no DB required)
    └── Feature/         ← HTTP feature tests (routes, policies, controllers)
```

The `bootstrap.php` file activates the plugin row in the test database **before**
the Laravel application boots. This means routes, policies, and service bindings
are registered through the normal `Plugin::boot()` path — no manual wiring needed
in test setup code.

### Writing tests for a new plugin

1. Create `plugins/{Name}/phpunit.xml` — copy from `plugins/Shop/phpunit.xml`,
   replacing `Shop` with the plugin name.
2. Create `plugins/{Name}/Tests/bootstrap.php` — copy from
   `plugins/Shop/Tests/bootstrap.php`, updating the plugin `slug`, `name`, and
   version to match.
3. Create `plugins/{Name}/Tests/{Name}TestCase.php` extending `Tests\TestCase`,
   using `DatabaseTransactions`, running the plugin's migrations in `setUp()`.
4. Do **not** add entries to the root `phpunit.xml` or `composer.json`.

---

## Git Workflow

### Branch naming

```
feature/short-description
fix/short-description
chore/short-description
```

### Commit message format

```
type: short imperative description

feat:     new feature
fix:      bug fix
refactor: code change without behaviour change
style:    formatting only
chore:    dependency update, config, tooling
docs:     documentation only
test:     tests only
```

Examples:
```
feat: add payment proof upload endpoint
fix: prevent null dereference on guest nav
chore: update larastan to 3.9
```

### Before every commit

```bash
composer stan && composer cs && composer test && npm run build
```

---

## Common Pitfalls

### 1. Blade view cache stale

**Symptom:** Changes to Blade not reflected, or old layout still rendered.

**Fix:** `php artisan view:clear`

---

### 2. `Auth::user()` null on guest pages

**Symptom:** `Attempt to read property 'name' on null`

**Fix:** Wrap in `@auth` guard:

```blade
@auth
    {{ auth()->user()->name }}
@endauth
```

---

### 3. Dark mode background not applying

**Symptom:** Section looks white in dark mode despite `dark:` classes.

**Cause:** Using opacity shorthand like `dark:bg-white/2` (2% opacity white = nearly invisible).

**Fix:** Use explicit named colors: `dark:bg-gray-900`.

---

### 4. New Tailwind classes not in CSS

**Symptom:** Classes added in Blade but not styled in browser.

**Fix:** `npm run build` — Vite/Tailwind scans content files and regenerates the CSS bundle.

---

### 5. PHPStan failing on enum comparisons

**Symptom:** PHPStan complains about comparing enum-cast model property.

**Fix:** Ensure model `$casts` declares the enum class. Use `$model->status === MyEnum::Value` (strict comparison).

---

### 6. FOUC (flash of white) on page load in dark mode

**Symptom:** Page briefly shows white background before going dark.

**Fix:** Add the FOUC prevention inline `<script>` in the `<head>` **before** the `@vite` tag. See [Blade Conventions](#blade-conventions).

---

### 7. Plugin file storage paths

Plugins that store uploaded files (e.g. the Membership plugin's payment proofs) store storage-relative paths. To stream files:

```php
$path = storage_path('app/' . $model->file_column);
// Or: Storage::disk('local')->path($model->file_column)
```

Always stream private files via a controller action with detected MIME type — do not serve raw public URLs.
