# Roadmap & Todo

Planned features, improvements, and known issues. Items are roughly ordered by priority within each section.

---

## Status Legend

| Symbol | Meaning |
|---|---|
| ✅ | Done |
| 🔄 | In progress |
| 📋 | Planned — next up |
| 💡 | Idea — to be scoped |
| 🐛 | Known bug / issue |

---

## Completed

### Foundation
- ✅ Laravel 13 + PHP 8.3 setup
- ✅ PHPStan level 6 + Larastan
- ✅ PHPCS Squiz 120-char standard
- ✅ PHP 8.1 backed enums (Role, ArticleStatus, MembershipStatus, SubscriptionStatus, PaymentStatus)

### Authentication
- ✅ Laravel Breeze scaffolding (login, register, email verification, password reset)
- ✅ Role-based middleware (`role:author,admin`)
- ✅ Admin post-login redirect to admin dashboard

### Articles
- ✅ Article CRUD (create, read, update, delete)
- ✅ Slug-based routing (`/articles/{slug}`)
- ✅ Free / Premium article types
- ✅ Draft / Published workflow with `published_at`
- ✅ Article policy (view, create, update, delete)
- ✅ Related articles on detail page (same author; falls back to latest)

### Membership
- ✅ Payment proof upload
- ✅ Admin payment review (approve / reject)
- ✅ Membership activation on payment approval
- ✅ `membership_status` synced on `users` table

### Admin Panel
- ✅ Dashboard with aggregate stats (DashboardStatsService)
- ✅ User management (list, edit role, delete)
- ✅ Article management (list, delete)
- ✅ Payment management (list, view proof inline, approve, reject)

### Frontend / UI
- ✅ Dark / light theme toggle (Alpine.js store + localStorage + FOUC prevention)
- ✅ Navigation redesign (dark/light, scroll effect, auth-aware, theme toggle)
- ✅ Home page redesign (hero, stats, features, latest articles, testimonial, CTA)
- ✅ Articles index redesign (dark hero, Alpine filter tabs, card grid)
- ✅ Article detail redesign (2-column, prose content, sidebar with author/related/share)
- ✅ Login + Register pages redesign (split-panel guest layout, amber theme)

### SEO
- ✅ `<x-seo-head>` component (title, description, OG, Twitter Card)
- ✅ XML sitemap (`/sitemap.xml`)
- ✅ Schema.org microdata on article detail page

---

## Next Up — Short Term

### Content & Articles

- 📋 **Article tags** — add `tags` table + `article_tag` pivot, tag management in article form, tag filter on index
- 📋 **Article categories** — add `categories` table, category select in form, filter by category on index
- 📋 **Article image / thumbnail** — `thumbnail` column (nullable), upload in article form, displayed on cards and detail hero
- 📋 **Rich text editor** — replace plain textarea with a WYSIWYG editor (Trix or TipTap); store HTML, render raw (already `{!! !!}` escaped at output)
- 📋 **Article views counter** — `view_count` column, increment on `show()`, display on detail page and admin
- 📋 **Author profile page** — `/authors/{user}` listing all published articles by that author

### Membership & Payments

- 📋 **Membership expiry job** — queued `CheckMembershipExpiry` job (daily scheduled); marks expired memberships, sets `membership_status` back to `inactive`
- 📋 **Membership plan tiers** — monthly / annual pricing options; `plan` column on memberships
- 📋 **Payment amount validation** — validate that submitted amount matches expected plan price
- 📋 **Email notifications** — notify member on payment approval/rejection; notify admin on new payment submission (use queued mail)

### User Experience

- 📋 **User dashboard** — redesign `dashboard.blade.php` (currently uses old Breeze default); show membership status, recent articles, quick actions
- 📋 **Profile page redesign** — `profile/edit.blade.php` uses old Breeze theme; needs amber/dark redesign
- 📋 **Membership page redesign** — `membership/show.blade.php` and `membership/upload.blade.php`
- 📋 **Toast notifications** — replace `session('success')` / `session('error')` banner with a dismissible toast component (Alpine.js)
- 📋 **Loading states** — add loading spinner to form submit buttons (Alpine `x-data` + `@submit`)

### Admin Panel

- 📋 **Admin article creation / editing** — currently only delete from admin; add create/edit within admin panel
- 📋 **Bulk actions** — select multiple users/articles/payments for bulk status changes
- 📋 **Admin search improvements** — debounced live search (Alpine + Livewire or AJAX)
- 📋 **Export to CSV** — export users or payment records as CSV

---

## Medium Term

### Features

- 💡 **Comments / discussion** — per-article comment threads (members only)
- 💡 **Bookmarks / saved articles** — users can save articles to a personal list
- 💡 **Trading signals** — separate content type for short-form signals (entry/target/stop)
- 💡 **Notification centre** — in-app notification bell for membership updates, new premium articles
- 💡 **Search** — full-text article search (`MATCH AGAINST` or Laravel Scout + Meilisearch)
- 💡 **Social login** — Google / GitHub OAuth via Laravel Socialite
- 💡 **Two-factor authentication** — add 2FA via TOTP (Laravel Fortify)

### Technical

- 💡 **API layer** — JSON API for mobile clients (Laravel Sanctum, separate `routes/api.php`)
- 💡 **Queue + Redis** — switch from `sync` driver to Redis for production jobs (mail, expiry checks)
- 💡 **Image optimisation** — auto-resize uploaded thumbnails/proofs (Intervention Image)
- 💡 **S3 / object storage** — move file uploads from local disk to S3-compatible storage
- 💡 **Telescope** (dev) — add Laravel Telescope for local debugging

---

## Long Term / Ideas

- 💡 **Live trading sessions** — scheduled webinar/Zoom integration with calendar
- 💡 **Course / video module** — separate from articles; video content with progress tracking
- 💡 **Affiliate / referral system** — referral codes, commission tracking
- 💡 **Multi-language** — i18n support via Laravel localisation
- 💡 **PWA / mobile app wrapper** — manifest + service worker for installable PWA

---

## Known Issues / Bugs

- 🐛 **No article tags or categories exist yet** — the article detail sidebar shows static placeholder topic tags. This is intentional until the tags feature is built.
- 🐛 **Dashboard view not redesigned** — `resources/views/dashboard.blade.php` still uses the default Breeze layout / old theme. Needs updating to match the new dark/amber design.
- 🐛 **Profile and membership views not redesigned** — `profile/edit.blade.php`, `membership/show.blade.php`, `membership/upload.blade.php` still use old Breeze components (indigo colors).
- 🐛 **Auth component classes overridden but not globally updated** — Breeze component Blade files (`x-text-input`, `x-primary-button`, etc.) still contain Breeze defaults internally. Custom classes are passed per-usage but the component defaults may bleed through in less-customised places.
- 🐛 **No pagination on article sidebar related articles** — limited to 3; no "load more".
- 🐛 **No rate limiting on payment proof upload** — a user could spam upload proofs; add `throttle` middleware to `POST /membership/upload`.
