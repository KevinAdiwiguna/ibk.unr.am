# Deployment (cPanel without Terminal / SSH)

Target: `https://ibk.unr.am` on shared cPanel hosting where **Terminal and SSH are unavailable** and the document root is locked to `/home/USER/public_html`.

No database server, no Docker, no Node runtime and no Composer on the server.

## Layout on the server

```
/home/USER/
├── ibk-app/            # the Laravel application (outside the web root)
│   ├── app/ bootstrap/ config/ database/ resources/ routes/ storage/ vendor/
│   ├── database/database.sqlite
│   ├── public/         # kept for public_path() / Vite manifest lookups
│   └── .env            # production environment, APP_KEY already generated
└── public_html/         # document root of ibk.unr.am
    ├── index.php        # bootstraps ../ibk-app
    ├── .htaccess
    ├── build/ assets/ fonts/
    ├── storage/         # real folder: uploaded files are written here
    └── favicon.ico favicon.svg apple-touch-icon.png manifest.webmanifest
```

`public_html/index.php` points at the sibling application folder:

```php
$appPath = dirname(__DIR__).'/ibk-app';
```

## Building the deploy archive (on the development machine)

```bash
npm run build                    # refresh public/build
composer install --no-dev --optimize-autoloader   # inside a staging copy, platform php 8.3
zip -r deploy-ibk.zip ibk-app public_html CARA-DEPLOY.txt
```

Important details baked into the archive:

- `composer.json` in the archive is resolved with `config.platform.php = 8.3.0`, because the
  current locked Symfony 8.2 packages require PHP >= 8.4.1 and the host runs PHP 8.3.
  Symfony 7.4 is used instead; the full test suite passes against that dependency set.
- `vendor/` is included so the server never needs Composer.
- `public/build` is included so the server never needs Node.js.
- `database/database.sqlite` is a copy of the working database with
  `general.site_url` set to `https://ibk.unr.am`, sessions/cache/jobs cleared and a new
  admin password hash.
- `public_html/storage` is a real folder (not a symlink) so `php artisan storage:link`
  is not required. `config/filesystems.php` resolves the public disk to
  `~/public_html/storage` automatically when that folder exists next to the app.
- `.env` sets `APP_ENV=production`, `APP_DEBUG=false`, `APP_URL=https://ibk.unr.am`,
  `SESSION_SECURE_COOKIE=true`, `LOG_LEVEL=error` and a freshly generated `APP_KEY`.

## Installing on the server

1. Back up the current `public_html` contents.
2. Upload the ZIP to `/home/USER` (not inside `public_html`) and extract it there.
3. Delete any pre-existing `public_html/index.html` so `index.php` is used.
4. Open `https://ibk.unr.am/__check.php`; every line must read `OK`. Delete the file afterwards.
5. Open the site, then log in at `/login` and change the admin password immediately.

Permissions (File Manager → Change Permissions):

| Path | Mode |
| --- | --- |
| `ibk-app/storage` (recursive) | 775 |
| `ibk-app/bootstrap/cache` (recursive) | 775 |
| `ibk-app/database` | 775 |
| `ibk-app/database/database.sqlite` | 644 |
| `ibk-app/.env` | 644 |
| `public_html/storage` (recursive) | 775 |

## Why there is no `php artisan` step

Without Terminal/SSH nothing can be executed on the server, so the archive is shipped
already bootstrapped:

- config/route/view caches are not required (the app runs without them, slightly slower on the first request),
- package discovery is pre-generated in `bootstrap/cache/`,
- the storage symlink is replaced by a real folder,
- keys, database contents and the compiled assets are already in place.

## Affiliations logo strip

The home page renders an affiliations strip when this file exists in the public assets:

```
public_html/assets/images/logos/affiliations-strip.webp   (preferred)
public_html/assets/images/logos/affiliations-strip.png
public_html/assets/images/logos/affiliations-strip.jpg
```

Both the served document root and the application's `public/` directory are checked, so it can be uploaded either way (on cPanel: `public_html/assets/images/logos/`).

## Updating the site later

Use `update-ui.zip`, which contains only the application code and public assets
(`ibk-app/app`, `ibk-app/config`, `ibk-app/resources`, `ibk-app/routes`, `public_html/build`,
`public_html/assets`, `public_html/fonts`). Extract it at `/home/USER`; it never touches
`.env`, `database/database.sqlite`, or `public_html/storage`.

Because the update archive is merged, the step is the same as the first install: upload to
`/home/USER` and extract there.

After extracting an update that changes the palette, open
`https://ibk.unr.am/__palette.php` once (it writes the new cobalt palette into the
settings table and clears the settings cache), then delete that file. The same values can be
set by hand under **Admin → Appearance**:

| Field | Value |
| --- | --- |
| Accent — light | `#2455d6` |
| Accent — dark | `#7d9bff` |
| Background — light | `#f7f6f2` |
| Background — dark | `#0e0f12` |
| Display typeface | Sans |

## Backups

All state lives in `database/database.sqlite` and `public_html/storage`. Back both up.

## Notes

- Public registration is disabled; the only account is the admin from `ADMIN_EMAIL`.
- The contact page intentionally uses email rather than a form.
- `robots.txt` and `sitemap.xml` are generated by routes, not static files.
