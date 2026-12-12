# IBK Personal Website

Reconstruction of the academic website of **Ida Bagus Ketut Widiartha, Ph.D.** (reference: `ibk.unr.am`, canonical: `widi.unram.ac.id`) with a database-driven Laravel CMS.

## Stack

- Laravel 13, PHP 8.3+
- Livewire 4 and Flux UI
- Tailwind CSS 4 with Vite+
- GSAP + ScrollTrigger for public motion (bundled by Vite)
- SQLite (no database server and no Docker required)
- Fortify authentication, PHPUnit, Pint, Larastan

## Local setup

```bash
composer install
cp .env.example .env
php artisan key:generate
touch database/database.sqlite
php artisan migrate --seed
php artisan storage:link
php artisan serve
```

No database server, container, or Node process is required. SQLite stores everything in `database/database.sqlite`.

The seeder creates the administrator from `ADMIN_EMAIL` / `ADMIN_PASSWORD` (defaults: `widi@unram.ac.id` / `password`). Change the password before deploying.

> The PHP CLI needs the `pdo_sqlite` and `sqlite3` extensions. If they are not enabled globally, enable them in `php.ini` (or install the PHP SQLite package for your distribution).

## Public site

`/` · `/about` · `/research` · `/publications` · `/teaching` · `/community` · `/international` · `/gallery` · `/contact` · custom pages at `/p/{slug}`

The public site is server-rendered Blade with a GSAP-powered editorial motion layer. It remains a Laravel monolith: no React, Vue, or SPA. Motion respects `prefers-reduced-motion`, and the site remains usable without JavaScript. The contact page intentionally uses email; there is no contact form.

## Admin

`/admin` (login at `/login`) provides:

- Dashboard and content overview
- General, profile, social, and appearance settings
- Automatic SEO metadata from page content (no separate SEO admin page)
- Pages and section copy
- Projects, research areas, publications, intellectual property
- Education, experience, memberships, awards
- Teaching groups, courses, supervision themes
- Community projects, international activities, gallery
- Media library

Public registration is disabled. Only users with `is_admin = true` can enter `/admin`.

## Documentation

- `documentation/website-audit.md`
- `documentation/route-inventory.md`
- `documentation/design-system.md`
- `documentation/asset-inventory.md`
- `documentation/interaction-inventory.md`
- `documentation/content-inventory.md`
- `documentation/deployment.md`
- `documentation/implementation-progress.md`

## Assets

`public/build` contains the compiled CSS used by Blade. Node/Vite is **only a build tool** for regenerating styles when the design changes; it is never used as an application server. The Laravel/PHP server serves the prebuilt files directly. To rebuild styles:

```bash
npm install
npm run build
```

## Quality checks

```bash
php artisan test
./vendor/bin/pint --test
phpstan analyse --memory-limit=1G
```
