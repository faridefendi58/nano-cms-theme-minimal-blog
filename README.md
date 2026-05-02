# Nano CMS

A modular, white-label CMS built on Laravel 13. Deploy as a trading mentor platform, a minimal blog, or any content-driven site by enabling plugins and selecting a theme — no code changes required.

## Documentation

| Document | Description |
|---|---|
| [docs/architecture.md](docs/architecture.md) | System design, core models, routes, enums, policies |
| [docs/modular-architecture.md](docs/modular-architecture.md) | Plugin/theme engine, contracts, hook system, directory structure |
| [docs/development.md](docs/development.md) | Coding standards, workflow, tooling |
| [docs/upgrading.md](docs/upgrading.md) | Upgrade workflow for core, plugins, themes, and dependencies |

---

## Tech Stack

| Layer | Technology |
|---|---|
| Framework | Laravel 13 (PHP 8.3) |
| Frontend | Blade + Alpine.js v3 + Tailwind CSS v3 |
| Build tool | Vite 8 |
| Auth | Laravel Breeze |
| Static analysis | PHPStan level 6 + Larastan |
| Code style | PHP_CodeSniffer (Squiz, 120-char line limit) |
| Tests | PHPUnit 12 |
| Formatting | Laravel Pint |

---

## Quick Start

### Prerequisites

- PHP 8.3+
- Composer 2
- Node.js 20+ & npm
- MySQL / MariaDB

### Setup

```bash
# 1. Clone and install
git clone <repo-url> nano
cd nano

# 2. One-command setup (installs deps, copies .env, generates key, migrates, builds assets)
composer setup

# 3. Configure .env
cp .env.example .env          # already done by setup
# Set DB_DATABASE, DB_USERNAME, DB_PASSWORD, APP_URL, MAIL_* etc.

# 4. Run migrations (if not run by setup)
php artisan migrate

# 5. Start local dev server
composer dev
```

`composer dev` runs four processes concurrently:
- `php artisan serve` — application server
- `php artisan queue:listen` — job queue
- `php artisan pail` — log viewer
- `npm run dev` — Vite HMR

### Create an admin user

```bash
php artisan tinker
>>> \App\Models\User::factory()->create(['email' => 'admin@example.com', 'password' => bcrypt('password'), 'role' => \App\Enums\Role::Admin])
```

---

## Key Commands

```bash
composer test          # clear config + run PHPUnit (core tests only)
composer stan          # PHPStan static analysis (level 6)
composer cs            # PHP_CodeSniffer check
composer cs-fix        # PHP_CodeSniffer auto-fix
npm run build          # production Vite build
php artisan view:clear # clear compiled Blade cache
php artisan migrate    # run pending migrations

# Plugin tests (each plugin owns its own test suite)
vendor/bin/phpunit -c plugins/Shop/phpunit.xml
```

---

## Environment Variables

| Variable | Description | Example |
|---|---|---|
| `APP_NAME` | Displayed site name | `Nano CMS` |
| `APP_ENV` | `local` / `production` | `local` |
| `APP_DEBUG` | Show detailed errors | `true` |
| `APP_URL` | Full app URL | `http://localhost:8000` |
| `DB_CONNECTION` | Database driver | `mysql` |
| `DB_DATABASE` | Database name | `nano` |
| `DB_USERNAME` | Database user | `root` |
| `DB_PASSWORD` | Database password | — |
| `MAIL_MAILER` | Mail driver | `smtp` / `log` |
| `FILESYSTEM_DISK` | Storage driver | `local` |

---

## License

Proprietary. All rights reserved.
