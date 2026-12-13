# GetRider — Website & Admin CMS

GetRider is an all-in-one delivery and rider service in Karachi, Pakistan. This project contains its public one-page website and an admin CMS. The owner can change every piece of website content from the admin without touching code.

| Part | Technology | Location |
|---|---|---|
| Public website | React 19 + Vite + Tailwind CSS 4 | `frontend/` |
| Backend, API, admin CMS | Laravel 13 (PHP 8.3+) | `backend/` |
| Database | MySQL 8 (SQLite also works for local development) | migrations in `backend/database/migrations` |

---

## 1. How it fits together

```
                     ┌──────────────────────── backend/ (Laravel) ────────────────────────┐
Browser ── GET / ──▶ │ SiteController → site.blade.php                                    │
                     │   • SEO <title>, meta, Open Graph, canonical, JSON-LD (from DB)    │
                     │   • crawler-readable fallback content                              │
                     │   • window.__GETRIDER__ = all page content (no extra API call)     │
                     │   • loads the React build from public/site/                       │
                     │                                                                    │
React app ─────────▶ │ POST /api/v1/contact   (validated, rate-limited, honeypot)         │
                     │ GET  /api/v1/site      (same content as JSON; used in development) │
                     │                                                                    │
Owner ─── /admin ──▶ │ Blade admin CMS (session auth, CSRF, role middleware)             │
                     │ GET /sitemap.xml, /robots.txt                                      │
                     └───────────────────────────────── MySQL ────────────────────────────┘
```

* Production runs from **one origin**. Laravel serves the website, the admin and the API, so there is no CORS and no second server.
* The public content is cached and the cache is cleared whenever the admin saves a change. Edits appear on the site immediately.
* `frontend/` is built into `backend/public/site/`.

## 2. Project structure

```
GetRiderWebsite/
├── backend/                         Laravel application
│   ├── app/
│   │   ├── Http/Controllers/
│   │   │   ├── SiteController.php           public page, sitemap.xml, robots.txt
│   │   │   ├── Api/V1/                      public JSON API (site content, contact form)
│   │   │   └── Admin/                       CMS controllers (+ Auth/ login & password reset)
│   │   ├── Http/Middleware/                 EnsureUserHasRole, SecurityHeaders
│   │   ├── Http/Requests/                   server-side validation (FormRequests)
│   │   ├── Mail/NewContactInquiry.php       inquiry notification email
│   │   ├── Models/                          User, SiteSetting, HomepageSection, Service,
│   │   │                                    Testimonial, ContactInquiry, SeoSetting
│   │   ├── Services/SiteContent.php         builds + caches public payload, SEO & JSON-LD
│   │   ├── Services/ImageUploader.php       safe uploads (re-encode → WebP, resize)
│   │   └── Support/                         Phone/WhatsApp helpers, media URLs, asset manifest
│   ├── config/getrider.php                  settings schema, icons, upload & rate limits
│   ├── database/migrations | seeders
│   ├── resources/views/
│   │   ├── site.blade.php                   SEO shell for the React site
│   │   ├── admin/ layouts/ components/      admin panel (Blade + Tailwind)
│   │   └── errors/ mail/ seo/ maintenance.blade.php
│   ├── routes/web.php, routes/api.php
│   └── tests/Feature/                       35 feature tests
├── frontend/                        React website
│   └── src/
│       ├── App.jsx, main.jsx, index.css
│       ├── sections/                        Hero, About, Services, HowItWorks, WhyChooseUs,
│       │                                    Testimonials, CallToAction, Contact(+Form)
│       ├── components/layout/               Header, Footer, FloatingWhatsApp
│       ├── components/ui/                   Button, Icon, Logo, Reveal, SectionHeading, BrandIcons
│       ├── components/RiderIllustration.jsx default hero artwork (SVG)
│       ├── hooks/ lib/                      data loading, nav state, WhatsApp/tel helpers, API client
└── docs/nginx.conf.example
```

## 3. Requirements

* PHP **8.3+** with the extensions `pdo_mysql`, `mbstring`, `openssl`, `fileinfo`, `gd` (used for image optimisation), `intl`, `zip` and `curl`
* Composer 2
* MySQL 8 (or MariaDB 10.6+)
* Node.js 20+ and npm (only needed to *build* the assets)

## 4. Local development

### 4.0 With Docker (recommended: same setup as apnikhareedari)

You only need Docker Desktop; PHP, Composer, MySQL and Node all run in containers. The ports are offset from apnikhareedari, so both projects can run at the same time.

| Service | GetRider | (apnikhareedari) |
|---|---|---|
| Website + admin (Nginx + PHP 8.3-FPM) | http://localhost:8100 (admin: `/admin`) | :8000 |
| Vite dev server (hot reload) | http://localhost:5174 | :5173 |
| MySQL 8.0 | localhost:3317 (`gr_user` / `gr_password`, database `getrider`) | :3307 |
| MailHog (catches all outgoing email) | http://localhost:8026 | :8025 |

`backend/.env` is already set for Docker (`DB_HOST=mysql`, `MAIL_HOST=mailhog`, `APP_URL=http://localhost:8100`). For a fresh checkout, copy `.env.example` to `.env` and set those values.

First run:

```bash
docker compose up -d --build

docker compose exec app composer install
docker compose exec app php artisan key:generate        # only if APP_KEY is empty
docker compose exec app php artisan migrate --seed      # prints the generated admin password once
docker compose exec app php artisan storage:link

# Build the admin panel assets and the public website (into backend/public/site)
docker compose exec frontend sh -c "cd /backend && npm install && npm run build"
docker compose exec frontend npm run build
```

Day-to-day:

* **Website:** http://localhost:8100 (the production build). For live editing of React code, use http://localhost:5174, which proxies `/api` and `/storage` to Laravel.
* **After editing backend PHP files**, run `docker compose restart app`. Like apnikhareedari, OPcache doesn't re-check timestamps, for speed. `artisan` commands always run fresh code.
* **Tests:** `docker compose exec app php artisan test`
* **Password reset emails** appear in MailHog at http://localhost:8026.

### 4.1 Backend (without Docker)

```bash
cd backend
composer install
cp .env.example .env
php artisan key:generate
```

Edit `.env` for local use:

```dotenv
APP_ENV=local
APP_DEBUG=true
APP_URL=http://localhost:8000
SESSION_SECURE_COOKIE=false
MAIL_MAILER=log              # emails are written to storage/logs/laravel.log

# Use MySQL…
DB_CONNECTION=mysql
DB_DATABASE=getrider
DB_USERNAME=root
DB_PASSWORD=
# …or, for a quick start without MySQL:
# DB_CONNECTION=sqlite        (and create the empty file database/database.sqlite)
```

```bash
php artisan migrate --seed     # tables + sample content + admin account
php artisan storage:link       # makes uploaded images public
npm install && npm run build   # admin panel CSS/JS
php artisan serve              # http://localhost:8000
```

### 4.2 Frontend

You have two ways to work on the website:

```bash
cd frontend
npm install

npm run dev     # http://localhost:5173: hot reload; /api and /storage are proxied to Laravel :8000
npm run build   # writes the production build to backend/public/site → visit http://localhost:8000
```

If Laravel runs somewhere other than `127.0.0.1:8000`, copy `frontend/.env.example` to `frontend/.env` and set `VITE_BACKEND_URL`.

### 4.3 Tests

```bash
cd backend
php artisan test
```

The suite uses an in-memory SQLite database. It covers the public site and SEO output, the contact API (validation, honeypot, rate limit, email notification), admin authentication (login, throttling, inactive users, roles, password reset, password change) and every CMS screen (settings, sections, services, testimonials, inquiries, SEO, uploads).

## 5. Default admin account

`php artisan db:seed` creates the first administrator from these `.env` values:

```dotenv
ADMIN_NAME="GetRider Admin"
ADMIN_EMAIL=admin@getrider.pk
ADMIN_PASSWORD=          # leave empty → a strong random password is generated and printed ONCE
```

* Admin URL: **`/admin`**, for example `https://www.getrider.pk/admin`
* If you set `ADMIN_PASSWORD` in `.env`, remove it again after seeding.
* After your first login, change the password under **My Account**.
* If you forget the password, use **Forgot password?** on the login page. Mail must be configured for this to work.
* The seeder never overwrites an existing admin or existing content, so it is safe to run again.

## 6. Production deployment

### 6.1 VPS (Ubuntu + Nginx + PHP-FPM)

```bash
# 1. Get the code onto the server, e.g. /var/www/getrider
cd /var/www/getrider/backend
composer install --no-dev --optimize-autoloader
cp .env.example .env && nano .env         # APP_ENV=production, APP_DEBUG=false, APP_URL, DB_*, MAIL_*, ADMIN_*
php artisan key:generate
php artisan migrate --force --seed
php artisan storage:link

# 2. Build assets (can also be done on your computer, then upload backend/public/build + backend/public/site)
npm ci && npm run build                   # admin panel
cd ../frontend && npm ci && npm run build # public website → backend/public/site
cd ../backend

# 3. Optimise
php artisan config:cache && php artisan route:cache && php artisan view:cache && php artisan event:cache

# 4. Permissions
sudo chown -R www-data:www-data storage bootstrap/cache
```

* Point the web root at **`backend/public`**. A sample Nginx config is in [docs/nginx.conf.example](docs/nginx.conf.example).
* Enable HTTPS with Let's Encrypt (`certbot --nginx`). Production forces `https` URLs and secure cookies.
* Add a cron entry so the scheduler and queue keep running: `* * * * * cd /var/www/getrider/backend && php artisan schedule:run >> /dev/null 2>&1`

### 6.2 Shared hosting (cPanel)

1. Create a MySQL database and user in cPanel.
2. Build locally: run `npm run build` in `backend/` and in `frontend/`, and `composer install --no-dev` in `backend/`.
3. Upload the `backend/` folder, for example to `~/getrider`. Then do one of the following:
   * point the domain's document root to `~/getrider/public` (preferred), or
   * copy the contents of `public/` into `public_html` and change the two paths in `public_html/index.php` to `../getrider/...`.
4. Create `.env` from `.env.example`, then run `php artisan key:generate`, `php artisan migrate --force --seed` and `php artisan storage:link` from cPanel's Terminal.
5. Enable AutoSSL / Let's Encrypt for the domain.

### 6.3 After every update

```bash
git pull
composer install --no-dev --optimize-autoloader
php artisan migrate --force
(cd ../frontend && npm ci && npm run build) && npm ci && npm run build
php artisan optimize:clear && php artisan optimize
```

### 6.4 Production checklist

- [ ] `APP_ENV=production`, `APP_DEBUG=false`, a correct `APP_URL` (with `https://`)
- [ ] HTTPS is active; `SESSION_SECURE_COOKIE=true`
- [ ] SMTP mail settings work (test with **Forgot password**)
- [ ] The admin password has been changed and `ADMIN_PASSWORD` removed from `.env`
- [ ] `php artisan storage:link` has been run and uploads display
- [ ] `/robots.txt` shows `Allow: /` (robots allows indexing only when `APP_ENV=production`)
- [ ] `/sitemap.xml` has been submitted in Google Search Console
- [ ] Contact details, social links and the map have been checked in **Settings**
- [ ] A Google Business Profile has been created for local search (strongly recommended for "… in Karachi" searches)

## 7. Admin guide (for the owner)

| Menu | What you can do |
|---|---|
| **Dashboard** | Totals for inquiries (new, contacted, resolved), services and testimonials; latest inquiries |
| **Inquiries** | Read contact-form messages; search; filter by status or date; mark as New, Contacted or Resolved; add private notes; reply by WhatsApp, phone or email; delete |
| **Homepage** | Edit each section: Hero (heading, text, image, button labels), About, Services intro, How It Works steps, Why Choose Us benefits, Testimonials heading, Call to Action and Contact. You can add, remove and reorder cards, and hide optional sections. |
| **Services** | Add, edit and delete services; upload images; pick icons; write key points; set the booking button text and its WhatsApp message; reorder (▲▼); show or hide |
| **Testimonials** | Add, edit and delete testimonials; enable or disable them; add a rating and photo. The section only appears when at least one testimonial is enabled. |
| **SEO** | Google title, description and keywords; social-share title, description and image; canonical URL; indexing; live Google preview |
| **Settings → General** | Company name, tagline, logo, favicon, phone, WhatsApp number, email, address, header button text |
| **Settings → Social Media** | Facebook, Instagram, TikTok, X, LinkedIn and YouTube links. Empty links are hidden. |
| **Settings → Footer** | Footer description, contact overrides, copyright text (`{year}` is filled in automatically) |
| **Settings → Configuration** | Google Maps embed link, default WhatsApp booking message, inquiry email notifications, the "thank you" message, **maintenance mode** |
| **My Account** | Change your name, login email and password |

**Notes**

* **Testimonials:** the sample testimonials are seeded *disabled* and labelled "Sample". Replace them with genuine customer feedback before enabling any. Publishing invented reviews misleads customers and can breach consumer-protection rules.
* **Maintenance mode:** visitors see a "back soon" page that still has the WhatsApp and Call buttons. While logged in, you can still view the full site with a banner across it.
* **Images:** uploads are resized to at most 1600 px wide and converted to WebP. You do not need to optimise photos yourself. The limit is 2 MB per image.
* **Map:** in Google Maps, search for your area or address, then choose **Share → Embed a map** and copy only the `src="…"` link.

## 8. Features checklist

**Website**
* Sticky header with a scroll-aware style and active-section highlight; hamburger menu on mobile (Escape closes it, and page scrolling is locked while it is open)
* Hero with **Book a Rider** (WhatsApp with a pre-filled message) and **Call Now** (`tel:+923123333949`) buttons
* About, Services (cards plus an accessible *Learn more* dialog, with a WhatsApp message per service), How It Works (4 steps), Why Choose Us (6 benefits), Testimonials (shown only when enabled), Call to Action, Contact (details, form, Google Map) and Footer
* WhatsApp links in the header, hero, every service card, the CTA, the contact section, the footer and a floating button. All use `https://wa.me/923123333949?text=…`.
* Contact form with client-side and server-side validation, inline errors, a success state and a hidden honeypot field
* Scroll-reveal animations, hover effects and smooth scrolling, all of which respect *prefers-reduced-motion*
* Self-hosted font with no third-party font requests, a lightweight SVG hero artwork, lazy-loaded images and map; about 85 KB of gzipped JS
* Accessibility: semantic landmarks, a single H1, an ordered heading hierarchy, a skip link, labelled controls, focus styles, `aria` on the menu and dialog

**SEO**
* Server-rendered `<title>`, meta description, keywords, canonical URL, robots, Open Graph and Twitter Card tags (all editable)
* **LocalBusiness** and **WebSite** JSON-LD: Karachi address, phone, area served, `sameAs` social links and a service catalogue built from active services
* `/sitemap.xml` (with last-modified dates from content changes) and `/robots.txt` (blocks `/admin` and `/api`, and blocks everything outside production)
* Crawler-readable fallback HTML (heading, intro, services, contact links) inside `#root`
* `en-PK` language plus `geo.region` and `geo.placename` meta; a default 1200×630 Open Graph image

**Security**
* Laravel session authentication with hashed passwords (bcrypt). Login is throttled to 5 attempts per minute per email and IP. Session IDs are regenerated at login. Inactive accounts are blocked.
* `role:admin` middleware and an extensible role structure (`users.role` plus `config('getrider.roles')`)
* CSRF protection on every admin form; Eloquent and the query builder for all queries (no raw SQL with user input); LIKE wildcards escaped in search
* XSS: Blade `{{ }}` escaping; React renders text only (no `dangerouslySetInnerHTML`); the JSON payload is embedded with `Js::from` (hex-escaped); HTML is stripped from contact input
* Uploads: a MIME and extension whitelist (JPG, PNG, WebP; PNG or ICO for the favicon; no SVG), size limits and random filenames. Images are re-encoded with GD, which strips any embedded payload.
* URL validation: social links must be http(s), and the map embed must be a Google Maps URL, so arbitrary iframes cannot be added
* Contact form: 5 per minute and 20 per day per IP (configurable), plus a honeypot. Password-reset requests are throttled and do not reveal which emails exist.
* Security headers (`X-Content-Type-Options`, `X-Frame-Options`, `Referrer-Policy`, `Permissions-Policy`, HSTS on HTTPS); `noindex` and `no-store` on admin pages
* Branded error pages (403, 404, 419, 429, 500, 503); debug output is off in production

## 9. Data model

| Table | Purpose |
|---|---|
| `users` | Admin accounts: `role`, `is_active`, `last_login_at` |
| `site_settings` | Key/value settings grouped as general, social, footer and config. The schema is in `config/getrider.php`. |
| `homepage_sections` | One row per homepage section: eyebrow, heading, content, image, button labels, `items` JSON (cards or steps), `is_active` |
| `services` | Title, unique slug, icon, image, descriptions, `features` JSON, button label, WhatsApp message, `sort_order`, `is_active` |
| `testimonials` | Name, designation, message, rating, photo, `sort_order`, `is_active` |
| `contact_inquiries` | Form submissions with `status` (new, contacted, resolved), admin notes, IP and user agent; indexed on status and date |
| `seo_settings` | Per-page SEO (`page` = `home` today) |

## 10. Planned for future phases

This phase is a company website and CMS by design. The codebase is organised so the next features slot in without a rebuild:

* **Online booking and orders:** add `bookings` and `booking_items` tables and `/api/v1/bookings`. `ContactInquiry` already shows the request, status and admin-workflow pattern.
* **Customer and rider accounts:** add roles to `config/getrider.roles` and reuse the `role:` middleware. Add Laravel Sanctum for mobile or SPA tokens under the versioned `/api/v1` (or `/api/v2`) prefix.
* **Live tracking and payments:** add these as separate services and controllers. The public React app already loads its data through one API client (`frontend/src/lib/api.js`).
* **More pages** (for example one page per service for SEO): `SeoSetting::PAGES`, the `services.slug` column and the sitemap builder are already in place.
* **More admin users:** the `users.role` column and middleware exist. Only a user-management screen needs adding.

## 11. Customisation reference

* **Logo:** the vector mark is `backend/public/images/logo-mark.svg`, and the same artwork is inlined in `frontend/src/components/ui/Logo.jsx`. The wordmark "Get Rider" uses Poppins Bold. The original logo file is `backend/public/images/logo.jpg`, which is used in the Google structured data. A logo uploaded in **Settings → General** replaces the built-in one on the website.
* **Favicons:** `favicon.ico` (16, 32 and 48px), `favicon.svg`, `apple-touch-icon.png`, `icon-192.png`, `icon-512.png` and `site.webmanifest`, all in `backend/public`. A favicon uploaded in **Settings → General** takes priority.
* **Brand colours:** `frontend/src/index.css` and `backend/resources/css/app.css` (`--color-brand-*`, and `--color-accent-*`, which is the logo orange `#FB6C1E`, in `@theme`)
* **Icons available in the admin:** `backend/config/getrider.php` → `icons`, mapped in `frontend/src/components/ui/Icon.jsx` (keep both in sync)
* **New setting fields:** add them to `config/getrider.php` → `settings`. The admin form and validation are generated from it. Expose them to the site in `app/Services/SiteContent.php`.
* **Upload and rate limits:** `config/getrider.php` → `uploads` and `contact`
