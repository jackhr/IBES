# IBES — Ibes Car Rental

## 1. What this site is

The website for Ibes Car Rental (ibescarrental.com), a car rental and taxi company in Antigua. The home page shows
the fleet with prices; **bookings are made in the HQ Rentals widget** on the Book Now page (`/reservation`; HQ
Rentals is the company's rental software, at ibes-car-rental-and-taxi-service.hqrentals.app). The site also takes
**taxi requests** (`/taxi`: saved in the database and emailed to the office) and contact-form messages, and has
About, FAQ and an order lookup (`/confirmation`) for booking requests made before HQ.

The fleet on the home page, the taxi requests and the visitor statistics are in a MySQL database and are seen in
the admin portal at `/admin`. HQ does not tell this site its prices, so **when a price changes in HQ, change it in
the admin too**. Everything else on the pages is plain HTML in `app/pages/`. Built on Tropical core (`core/`, see
`core/VERSION`); the rules every site follows are in `core/STANDARD.md`.

Until 2026 the site was a React app with a Laravel back end and a separate Laravel admin. This version keeps the
same pages, look and addresses in plain PHP.

## 2. Where it lives

| | |
|---|---|
| Production | https://www.ibescarrental.com (branch `main`) |
| Staging | https://staging.ibescarrental.com (branch `staging`) |
| Server | Tropical Studios InMotion VPS, cPanel account in `site.json` |
| Code on the server | `/home/<cpanel user>/sites/ibescarrental.com/production/` and `…/staging/`, outside `public_html`; each domain's document root is that folder's `public/` |
| Database | MySQL; name and user are in the server's `.env` (`DB_NAME`, `DB_USER`) |
| Email | PHP `mail()` from the server (`MAIL_DRIVER=mail`); addresses in `.env` |
| Bookings | HQ Rentals (ibes-car-rental-and-taxi-service.hqrentals.app), not this site |
| Spam check | hCaptcha on the contact and taxi forms (keys in `.env`) |
| PHP | 8.1 or newer (version in `site.json`) |

## 3. How to edit content

**Data:** log in at `/admin`.

- **Dashboard** (the first screen): website visitors for the last 7, 30 or 90 days (unique visitors, page views,
  share on a phone, taxi requests, each against the period before), a chart of visitors per day and a row per day.
  A day opens the list of visits that day (filter by device, bots, where they came from, pages, length); a visit
  opens the pages it looked at. Counted by Antigua day; search-engine bots are left out unless a filter asks for
  them. It also shows how many booking requests were made on the old website before HQ (new bookings and their
  revenue are in HQ).
- **Vehicles:** name, type, prices (US$ and EC$), collision insurance rate, seats, bags, doors, 4WD/AC/manual and
  photo (saved as AVIF). Shown as tiles or a list, in home page order. Vehicles are never deleted, because old
  booking records point at them: untick **Showing** to take one off the site.
- **Home page lineup:** on the Vehicles page itself. The star on each showing vehicle adds it to the home page
  (at the end) or takes it off; a filled star shows its position. Sorted by Home page, the starred vehicles come
  first and can be dragged into order by the handle (or arrow keys on the handle), or put in price order in one
  click (Low → high / High → low, after a confirmation). Positions renumber themselves.
- **Prices:** the home page price ("FROM USD$…/DAY") and the insurance rate on each card are the ones in the
  admin. Keep them the same as in HQ Rentals.
- **Taxi requests:** every request sent from the Taxi page, newest first (sortable, 50 a page). The customer's
  email address is not stored (the old site did not store it either); it is in the email the office received.
- Saving never reloads the page: forms are sent in the background and the result appears in place, with the
  message as a pop-up at the bottom (`public/admin/assets/admin.js`). Logging in and out are normal page loads.
- **Sorting:** click a column heading to sort any list (again to reverse). Long lists (audit log, taxi requests)
  are sorted by the server across all their pages (`admin_sort()` in `app/admin/admin.php`); the shorter lists
  sort in the browser and remember the choice.
- **Admin users, Audit log, Password:** manage the admin accounts. Every change is recorded in the audit log,
  with what it was before and after.

**Page text** lives in `app/pages/` (`home.php`, `about.php`, `faq.php`, `taxi.php`, `contact.php`,
`reservation.php`, `confirmation.php`, `404.php`), the menus/footer and site-wide search-engine data in
`app/partials/`, and the emails' wording in `app/partials/emails/`. These are HTML files: edit the words between
the tags. Leave anything inside `<?= ... ?>` or `<?php ... ?>` alone. The FAQ questions are a list at the top of
`app/pages/faq.php` (they also feed Google's FAQ data). Then: commit → push to `staging` → check the staging site
→ open a pull request from `staging` into `main` on GitHub → merge.

Styles are in `public/assets/css/site.css` (plus one file per page); behaviour (menus, FAQ, home page search, date
pickers, forms, visit counting) in `public/assets/js/site.js`. The icons are inline SVGs from `app/data/icons.php`.

**The HQ booking widget** (`app/pages/reservation.php`) loads HQ's script, which loads more from HQ's own hosts.
The browser only allows the hosts listed under `csp` in `config/config.php`. If the Book Now page ever comes up
empty, open the browser console: a "violates the following Content Security Policy directive" message names the
host to add there. HQ's widget also adds a few styles of its own that the policy blocks (one console message about
an inline style is expected); their equivalents are at the end of `public/assets/css/reservation.css`.

**Forms** (`app/data/forms.php`): the contact and taxi forms are refused when the hidden honeypot field is filled,
when one visitor sends more than `FORM_RATE_LIMIT_MAX` in `FORM_RATE_LIMIT_WINDOW` seconds, or when hCaptcha says
no. hCaptcha is on when `HCAPTCHA_SITE_KEY` and `HCAPTCHA_SECRET_KEY` are both set.

**Visit counting** (`app/data/analytics.php`): each page sends one small request to `/api/visitor-events`. The
browser keeps a random visitor id and session id (localStorage/sessionStorage, no cookies); the server stores the
page, where the visitor came from, device, browser and IP address. `VISITOR_TRACKING_ENABLED=false` turns it off.

## 4. Running it locally

Needs PHP 8.1+ (with `mysqli`, `curl` and `gd`) and a local MySQL or MariaDB (MAMP is fine).

```sh
cp .env.example .env              # set APP_ENV=local, APP_URL=http://127.0.0.1:8080, your DB_* values, MAIL_DRIVER=log
php core/bin/migrate.php          # creates all tables in an empty database
mysql -u USER -p DB_NAME < database/seeds/0001_sample_data.sql   # sample vehicles (local only)
php app/bin/import-vehicle-photos.php                            # vehicle photos into public/uploads/vehicles/
php core/bin/create-admin.php you@example.com "Your Name"        # asks for a password
php -S 127.0.0.1:8080 -t public public/index.php
```

Then open http://127.0.0.1:8080 and http://127.0.0.1:8080/admin. Vehicle photos are not in git; the import script
downloads them from the live site. With `MAIL_DRIVER=log`, emails are written to `storage/logs/mail.log` instead of
being sent. For the captcha locally, use hCaptcha's test keys: site key `10000000-ffff-ffff-ffff-000000000001`,
secret `0x0000000000000000000000000000000000000000`.

Before pushing, run `php core/bin/check-layout.php` (it checks the repo still matches the standard layout).

## 5. Deploying

Push to `staging` → staging.ibescarrental.com within a minute or two. Merge a pull request from `staging` into
`main` → production. Nobody pushes to `main` directly.

How it works: on every push GitHub runs the `ci` workflow. Its `checks` job checks PHP syntax and the layout.
When that passes on `staging` (or on `main`, for a merged pull request from `staging`), the `deploy` job rings
the site's deploy doorbell (`https://<domain>/_deploy`) and waits. The server then runs `core/bin/deploy.sh`,
which verifies the commit with GitHub again, backs up the database to `storage/backups/`, runs the new
migrations and switches the site to the new commit. If anything is wrong (uncommitted changes on the server,
failed checks, a failed migration) the site stays as it was and the `deploy` job fails on GitHub with the reason.
A direct push to `main` is never deployed. Log: `storage/logs/deploy.log`. Deploys never touch `public/uploads/`,
`storage/` or `.env`.

**Setting up a checkout on the server** (once per branch; production uses `main` and `production/`):

1. cPanel → Git Version Control → Create: clone `https://github.com/<owner>/<repo>.git` into
   `/home/<cpanel user>/sites/ibescarrental.com/staging`, branch `staging`.
2. Database: staging gets its own copy of the live database (export from phpMyAdmin, import into a new one);
   production keeps the existing database. Give the user SELECT, INSERT, UPDATE, DELETE, CREATE, ALTER, INDEX,
   REFERENCES on it.
3. Create `.env` from `.env.example` and `chmod 600 .env`:
   - `APP_ENV=staging`, `APP_URL=https://staging.ibescarrental.com` (production: `APP_ENV=production`,
     `APP_URL=https://www.ibescarrental.com`) and the `DB_*` values.
   - `MAIL_DRIVER=mail`, `MAIL_FROM=` an address at ibescarrental.com, `MAIL_FROM_NAME=Ibes Car Rental`.
   - `CONTACT_EMAIL`: who gets contact messages and taxi requests (the old site's `CONTACT_EMAIL_STRING`).
     Several are allowed, comma-separated.
   - `HCAPTCHA_SITE_KEY` and `HCAPTCHA_SECRET_KEY`: the old site's keys (same names in its `.env`). Add the staging
     domain to the site key's allowed domains in the hCaptcha dashboard, or use the test keys on staging.
   - On staging, set `MAIL_REDIRECT_TO` to your own address: every email then goes only to you. Leave it empty
     to send nothing and only log.
4. Point the domain's document root at `…/staging/public` (untick "Share document root") and set its PHP
   version in MultiPHP Manager. If cPanel changes `public/.htaccess`, commit that change so the checkout stays clean.
5. In Terminal, from the checkout:
   - `php app/bin/check-schema.php`: compares the database with `database/migrations/0001_baseline.sql` (read-only).
     It must say "The database matches the baseline"; if it lists a PROBLEM, stop and sort that out first.
   - `php app/bin/retire-laravel-admin.php`: the old Laravel admin kept its accounts in a table called
     `admin_users`, the same name the new admin uses. This renames it (and `admin_api_tokens`) to
     `laravel_admin_users` / `laravel_admin_api_tokens`; nothing is deleted. The old admin logins do not carry over.
   - `php core/bin/migrate.php --mark-applied=site/0001_baseline.sql` (the tables already exist and the file
     would fail on them), then `php core/bin/migrate.php`: creates core's admin tables and runs
     `0002_vehicles_image.sql` (points each vehicle at its photo), `0003_home_page_lineup.sql` (numbers the home
     page lineup 1, 2, 3…) and `0004_form_attempts.sql` (the forms' rate limit).
   - `php app/bin/import-vehicle-photos.php`: puts the vehicle photos in `public/uploads/vehicles/` (`700/` for
     the site, `original/`) and checks every vehicle has one. It downloads them from the old live site
     (`https://www.ibescarrental.com/gallery/…`), so run it while the old site is still up; or give it the old
     site's gallery folder on the server: `php app/bin/import-vehicle-photos.php /path/to/old/public/gallery`.
     `--dry-run` shows what it would do.
   - `php core/bin/create-admin.php <email> "<name>"`.
6. Doorbell: generate a secret (`openssl rand -hex 32`), put it in the checkout's `.env` as `DEPLOY_SECRET=…` and
   in the GitHub repo as the Actions secret `DEPLOY_SECRET` (same value for staging and production).
7. Optional: cPanel → Cron Jobs → every 15 minutes, a safety net that retries a deploy if a ring was lost (without
   it, re-run the failed `deploy` job on GitHub):
   `/bin/bash /home/<cpanel user>/sites/ibescarrental.com/staging/core/bin/deploy.sh`

Old addresses keep working: `/gallery/<photo>` (old vehicle photos), `/assets/images/…`, `/about.php` and the like
redirect to the new ones (`app/redirects.php` and `app/routes.php`). Addresses with a trailing slash (`/about/`)
redirect to the address without it.

## 6. Server-only data and backups

None of these are in git; they exist only on the server and must be backed up there:

- `.env` — settings, database password, email addresses, hCaptcha keys
- `public/uploads/` — vehicle photos (`vehicles/700/` for the site, `vehicles/original/` as uploaded)
- `storage/` — logs, sessions, cache, and the database backup taken before each deploy (`storage/backups/`, newest 10)
- the MySQL database (taxi requests, visitor records with IP addresses, and the booking requests from before HQ
  Rentals: personal data)

## 7. Database

Schema changes are plain SQL files in `database/migrations/`, applied in file-name order by
`php core/bin/migrate.php` (core's own tables come from `core/migrations/`). Applied files are recorded in the
`schema_migrations` table and never run twice. `--dry-run` lists what would run.

To change the schema, add the next numbered file (e.g. `0005_add_vehicle_colour.sql`) with one change in it.
Never edit a migration that has already run anywhere.

**Additive only:** during a deploy, the old code may briefly run against the new schema. Add tables and nullable
columns; do not rename or drop anything in the same release as the code that stops using it.

`0001_baseline.sql` describes the tables that already existed (written from the old Laravel site's migrations).
On a database that already has them, check them with `php app/bin/check-schema.php`, then record the file without
running it: `php core/bin/migrate.php --mark-applied=site/0001_baseline.sql`.

Tables: `vehicles` (managed in the admin), `taxi_requests` (from the Taxi page), `visitor_sessions` and
`visitor_page_views` (visit counting), `form_attempts` (the forms' rate limit, kept for a day).
`order_requests`, `contact_info`, `order_request_add_ons`, `add_ons` and `vehicle_discounts` are left from the
booking engine the site had before HQ Rentals: the confirmation page and the dashboard read `order_requests`;
nothing writes to them. The old Laravel tables (`laravel_admin_users`, `analytics_daily_metrics`, `users`,
`cache`, `jobs`, `migrations`…) are left alone and unused.

`database/seeds/` holds sample data for local development only. Never load it on staging or production.
