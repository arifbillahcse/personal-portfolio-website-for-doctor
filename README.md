# Prof. Dr. A.K.M. Mustafa Hussain: website

Bilingual (English / বাংলা) portfolio and appointment website for a chest,
asthma and medicine specialist in Dhaka. Laravel 13 with a Filament 5 admin
panel.

| Phase | Status |
|---|---|
| 1. Design prototype | Done. See `prototype/` |
| 2. Laravel foundation: data model, admin panel, roles, languages, settings, media | Done |
| 3. Public pages built from the prototype design, working serial request form | Done |
| 4. Staff email, patient confirmation SMS, Cloudflare Turnstile | Done |
| 5. Photo gallery with lightbox, bulk upload, review summary, Google review QR poster | Done |
| 6. SEO: structured data, sitemap, robots.txt, bilingual condition pages | Done |
| 7. Performance, accessibility, security hardening | Done |
| 8. Deployment kit, backups, launch check, CI | Done (server setup pending: see `docs/DEPLOYMENT.md`) |
| 9. Growth & handover: draft articles, conversion tracking, monthly report, guides | Done |
| 10. Reception tools: patient serial status page, printable daily serial list | Done |
| 11. Polish & handover: icons, share card, dashboard, handover guide | Done. See [`docs/HANDOVER.md`](docs/HANDOVER.md) |
| 12. Reminder SMS the evening before, with a cancel link for the patient | **Done** |

## Stack

- **PHP 8.3+**, Laravel 13, MySQL 8 / MariaDB 10.6+ in production (SQLite locally)
- **Filament 5** admin at `/admin`
- `spatie/laravel-translatable`: every content field stores `{"en": "…", "bn": "…"}`
- `spatie/laravel-medialibrary`: uploads resized to WebP (`thumb` 400 px, `card` 900 px, `large` 1800 px)
- `spatie/laravel-settings`: contact details, links and SEO defaults, edited in the admin panel
- **No Node build step.** The public site uses plain CSS and JavaScript (from the
  prototype) served from `public/`, so the server never needs Node.
  Filament ships its own compiled assets.

`composer.json` pins `config.platform.php` to 8.3 so the lock file installs on
any PHP 8.3 or newer server.

## Local setup

```bash
composer install
cp .env.example .env
php artisan key:generate
touch database/database.sqlite
php artisan migrate --seed
php artisan storage:link
php artisan site:user you@example.com --username=yourname --name="Your Name"
php artisan serve
```

Then open http://localhost:8000 (English), http://localhost:8000/bn (Bangla)
and http://localhost:8000/admin.

The seeder fills in the doctor's profile, degrees, positions, the
10 conditions, the Medinova Malibagh chamber, FAQs and article categories,
using the client's flyer and the approved prototype. It only fills empty
tables, so running it again never overwrites edits made in the admin panel.

## Admin users and roles

| Role | Can do |
|---|---|
| `admin` | Everything: content, settings, users |
| `staff` | Serial requests only: view, add phone bookings, confirm, mark seen. Cannot delete. |

```bash
php artisan site:user reception@example.com --username=reception --name="Reception" --role=staff
```

Users log in with their **username** and password; typing the email in the
same box also works. The email is kept for "Forgot password?". Usernames are
3–30 characters (letters, numbers, dot, dash, underscore), saved in lower
case. Without `--username` the command asks, suggesting the part of the
email before the `@`. Existing users got that as their username when the
column was added.

The password is typed at a prompt (at least 12 characters with letters and
numbers), never passed as an argument. Users can also be managed in
**Admin → Settings → Admin users**, and everyone can change their own
password from the profile menu.

## Languages

- Configured in `config/site.php`. The default locale is served at `/`,
  others under a prefix (`/bn`). Change the default with `SITE_DEFAULT_LOCALE`.
- `routes/site.php` is registered once per locale; route names are
  `en.home`, `bn.home`. In views, use `localized_route('home')`.
  `App\Support\Locales::switchUrl('bn')` gives the current page in another
  language, for the switcher and the hreflang tags.
- Admin forms show one tab per language. English is required; empty Bangla
  fields fall back to English on the site.

## Public site

| URL (English / Bangla) | Page |
|---|---|
| `/` · `/bn` | Home: hero, qualifications, services, career, chamber, videos*, reviews*, serial form, FAQ |
| `/about` | Biography, portrait, career timeline |
| `/services`, `/services/{slug}` | All conditions; one page per condition |
| `/chamber` | Address, weekly hours, live open/closed status, map link |
| `/reviews` | Shown on the homepage too once content exists (*); shows the average rating |
| `/gallery` | In the main menu. Honours photos, then admin uploads, with a keyboard/swipe lightbox |
| `/videos` | Retired: 301 to `/gallery`. Videos show on the homepage only |
| `/articles`, `/articles/{slug}` | Health articles (published and not scheduled) |
| `/faq`, `/appointment` | FAQ; serial request form |
| `/serial-status` | Patient checks status and serial number with reference + mobile (rate-limited, noindex, no personal details shown) |

- Design and motion come from `prototype/`: `public/assets/css/site.css` and
  `public/assets/js/site.js`, served with `asset_v()` cache-busting. No build step.
- Interface text is in `lang/en/site.php` and `lang/bn/site.php`; content comes from the admin panel.
- Rich text from the admin editor is sanitised before display.
- Videos load as click-to-play thumbnails; YouTube plays through `youtube-nocookie.com`.
- The serial form validates on the server (Bangladeshi mobile, open chamber day,
  today to 30 days ahead), has a honeypot field and per-IP rate limits, and does
  not create duplicates for the same phone and day.
- Until a real portrait is uploaded in Admin → Profile & photo, the flyer
  crop in `public/assets/img/doctor-placeholder.webp` is shown.

## SEO

- **Structured data (JSON-LD, `App\Support\Seo\JsonLd`):**
  - On every page: `Physician` (credentials, address, hours, phone, links) and `WebSite`.
  - Page-specific: `BreadcrumbList`, `MedicalWebPage` (conditions), `Article`,
    `FAQPage` and `VideoObject` (YouTube).
  - No self-published review stars: Google ignores them for businesses.
- **`/sitemap.xml`:** every page in both languages, with `hreflang` alternates
  and `x-default`. It leaves out unpublished, draft or empty pages, is cached
  for an hour, and refreshes when content changes.
- **`/robots.txt`:** blocks everything until "Allow Google to index" is switched
  on (Admin → Settings → SEO). After that it blocks only `/admin` and lists the sitemap.
- **Indexing rules:** canonical tags appear only once indexing is on. Empty
  listing pages (no videos, photos, reviews or articles yet) are `noindex, follow`.
- **Condition pages:** draft English and Bangla content (overview, diagnosis,
  treatment, warning signs, symptoms, SEO title and description) for all 10
  conditions lives in `database/content/services.php`.
  - Load it with `php artisan site:fill-service-content`; it only fills empty
    fields and never overwrites admin edits.
  - **The doctor must review each page.** Then set "Content checked by the
    doctor on" in Admin → Services. Only after that does the site show
    "Medically reviewed" and `lastReviewed` in the structured data.
- **Wording:** titles target searches like "Asthma Specialist in Dhaka" and
  "ঢাকায় অ্যাজমা বিশেষজ্ঞ". They avoid a "best …" self-claim in visible text;
  add one in Settings → SEO only if the doctor confirms it is acceptable under
  BMDC rules.

## Media

- **Images on public pages** use `imageUrl()` / `imageSrcset()` (`App\Models\Concerns\HasWebImages`).
  They serve resized WebP versions and fall back to the original until the
  queued resize has run, so a page never shows a broken image.
- **Gallery:** Admin → Media & reviews → Photo gallery → **Add many photos**
  uploads up to 30 at once; captions can be added afterwards.
- **Review QR poster** (Admin → Media & reviews): a printable A5 poster with a
  QR code to the Google review link, in Bangla and English, for the chamber
  desk. Real Google reviews are the strongest local SEO signal. The review link
  is set in Settings → Contact & links.
- `APP_URL` must match the real domain, because image URLs are built from it.

## Reminder SMS (Phase 12)

- **What the patient gets:** the evening before the visit, a text with the
  serial number, day, start time and a short link (`/r/{code}`, `/bn/r/{code}`).
  Example (2 SMS parts in Bangla, 1 in English):
  > রিমাইন্ডার: আগামীকাল (৬ ডিসেম্বর) বিকাল ৪টা থেকে সিরিয়াল নং ১২। আসতে না পারলে বাতিল: https://example.com/bn/r/k3q8x2m7pa
- **When:** `site:send-reminders` runs every 15 minutes. It sends from the time
  set in admin (5–9 PM, default 7 PM) for 3 hours, never after 22:30.
  - Each visit gets at most one reminder, even if the gateway fails or two
    servers run the scheduler (cache lock plus `reminder_sms_sent_at`).
  - Patients who got their confirmation SMS the same day are skipped.
  - `php artisan site:send-reminders --dry-run` lists who would be texted and
    the exact text.
- **Cancel link page:**
  - Shows the serial, day, time and chamber, but never the name, phone or problem.
  - Cancelling needs a POST with a ticked box, so link previews in WhatsApp or
    Messenger and accidental taps cannot cancel.
  - The link stops working once the visit day has passed or the patient is
    marked seen. The 10-character code (about 50 bits) is rate-limited to
    20 requests per minute and 200 per day per IP.
- **Staff side:**
  - A patient cancellation sets the request to Cancelled, adds a staff note
    and emails the staff list.
  - It shows as "by patient (SMS link)" in Serial requests and as a note on
    the daily serial list, so the serial can be given to someone else.
  - The monthly report counts reminders sent and patient cancellations.
- **Cost:** with about 30 confirmed patients a day, reminders add about 60
  Bangla SMS parts a day. Keep the domain under 24 characters so a Bangla
  reminder stays at 2 parts.

## Polish and handover (Phase 11)

- **Icons:** SVG favicon, `favicon.ico`, Apple touch icon and a web app
  manifest with normal and maskable icons (`public/icons`, `public/site.webmanifest`).
- **Social share card:** a 1200×630 image drawn with GD from the name,
  degrees, chamber and portrait (`App\Support\ShareCard`), used as
  `og:image` / `twitter:image`. It is stored in `storage/app/public/share`
  and redrawn when the profile, degrees, chamber or portrait change. Font:
  Inter in `resources/fonts` (SIL Open Font License, see `OFL.txt`).
- **Dashboard:** "Chamber today" (open/closed now, patients on today's list,
  links to the daily serial list), call-backs waiting, requests this week,
  and for admins a **Before launch** checklist that links to each missing
  item and hides itself once everything is done.
- **Handover:** [`docs/HANDOVER.md`](docs/HANDOVER.md) lists what the client
  still has to provide, the accounts to create in the client's name, and the
  launch-day steps.

## Reception tools (Phase 10)

- **Check my serial (`/serial-status`, `/bn/serial-status`):** both the
  reference and the mobile number must match. The patient sees the status,
  serial number, day, start time and chamber, but never their name or
  problem. Lookups use POST, so phone numbers stay out of URLs and logs, and
  are rate-limited to 10 per minute and 60 per day per IP. The request
  confirmation screen links to it with the reference pre-filled.
- **Daily serial list (Admin → Appointments → Daily serial list):**
  - Shows the day's confirmed and seen patients in serial order, with age/sex,
    visit type, mobile, staff notes and a "Seen" box.
  - Has day navigation, a warning about requests still pending, and closed-day
    detection.
  - Prints a clean A4 sheet. Staff and admins can use it.

## Growth and handover (Phase 9)

- **Health articles:** six bilingual draft articles in `database/content/articles.php`
  (inhaler technique, Dhaka air pollution, COPD from cooking smoke, TB myths,
  what to do in an asthma attack, pneumonia warning signs).
  `php artisan site:seed-articles` adds them as **drafts** and skips existing
  slugs. `--publish` also publishes the bundled drafts right away (for a demo
  or an early launch); they stay unmarked as doctor-reviewed until the doctor
  sets "Reviewed by the doctor on". Articles without a cover photo show a
  lungs icon and their category instead. In Admin → Health articles, **Preview → বাংলা / English** opens a
  signed, 2-hour, noindex preview for the doctor's review.
- **Conversion tracking (GA4):** `call_click`, `whatsapp_click`,
  `directions_click` (with where on the page) and `generate_lead` (serial
  request sent). They are only sent when a GA4 ID is set, and never include
  personal data.
- **Monthly report:** `php artisan site:report [--month=YYYY-MM] [--email]`
  shows serial requests (website vs phone, confirmation rate, language, new
  vs follow-up, SMS sent, busiest days) and content activity. Counts only. It
  is emailed to the staff list on the 1st of each month.
- **Guides:**
  - [`docs/ADMIN-GUIDE.md`](docs/ADMIN-GUIDE.md): admin guide in Bangla for the chamber staff and doctor.
  - [`docs/LOCAL-SEO.md`](docs/LOCAL-SEO.md): Google Business Profile, Search Console, GA4 key events, reviews, content, monthly checks.
  - [`docs/MAINTENANCE.md`](docs/MAINTENANCE.md): automatic jobs, weekly/monthly/quarterly tasks, troubleshooting.

## Notifications and anti-spam

| What | When | Setup |
|---|---|---|
| Email to staff | Each new website request (not duplicates, not phone bookings) | Recipients in Admin → Settings → Contact & links; a mailer in `.env` (`MAIL_*`) |
| SMS to the patient | Only when staff press **Confirm** and leave "Text the serial number" ticked | Turn on in Admin → Settings → Contact & links; gateway in `.env` (`SMS_*`) |
| Reminder SMS | The evening before the visit, to confirmed patients, with a cancel link | Turn on and pick the time in Admin → Settings → Contact & links |
| Email to staff | When a patient cancels from the reminder link | Same recipients as new requests |
| Cloudflare Turnstile | Every form submission, when keys are set | `TURNSTILE_SITE_KEY` / `TURNSTILE_SECRET_KEY` |

- Both email and SMS go through the **queue**, so production needs a queue worker (Phase 8).
- **Emails leave out the patient's description of the problem.** Health details
  stay in the admin panel behind a login.
- **The public form never sends SMS.** Otherwise anyone could use the website to
  send paid messages to any number (SMS pumping fraud).
- **SMS works with any Bangladeshi gateway.** The `http` driver is configured
  entirely from `.env` (endpoint, field names, number format, API key, success
  text), so switching provider needs no code change. With `SMS_DRIVER=log`
  messages are only written to the log.
- The SMS goes out in the patient's language. A Bangla SMS is longer than
  70 characters, so it is billed as 2 parts.
- Turnstile fails open if Cloudflare cannot be reached (logged), so patients
  are never locked out. A token Cloudflare rejects is always refused.

## Content model

| Model | Notes |
|---|---|
| `DoctorProfile` | Single record: name, specialty, bio, portrait, BMDC number |
| `Qualification` | Degrees and fellowships (FRCP, FCCP, …) |
| `Position` | Career positions; `is_highlighted` ones appear on the homepage |
| `Service` | Conditions treated; one page each at `/services/{slug}` (Phase 3) |
| `Chamber` | Address, phones, weekly schedule; `isOpenAt()` uses Dhaka time |
| `Video` | YouTube / Facebook links; YouTube IDs are parsed for thumbnails |
| `Testimonial` | Patient reviews. **Cannot be published without recorded consent** (form validation plus a model guard) |
| `Faq`, `Article`, `ArticleCategory`, `GalleryItem` | |
| `AppointmentRequest` | Serial requests with reference `SR-YYMMDD-XXXX`; closed requests are deleted after `APPOINTMENT_RETENTION_DAYS` by `model:prune` (scheduled daily) |

## Performance

Measured on an emulated mid-range phone (4× slower CPU, slow 4G, uncompressed
local server):

| Page | Largest Contentful Paint | Layout shift |
|---|---|---|
| Home (en / bn) | 1.1 s / 1.2 s | 0 |
| Condition page | 0.9–1.0 s | 0 |
| About, FAQ, Appointment | 0.9 s | 0 |

The target is under 2.5 s. Before Phase 7 the homepage took 2.7–3.4 s, because the
hero only appeared after JavaScript ran its entrance animation. Now:

- The hero name, portrait and page headings are rendered by the server and
  animated with CSS only, so they paint on the first frame.
- Scroll-in animations hide only content **below** the fold.
- **Fonts:** `php artisan site:fetch-fonts` downloads the fonts in
  `config('site.google_fonts_url')` (Fraunces, Cormorant Garamond, Inter, Hind
  Siliguri; Latin and Bengali only) into `public/fonts`, and the layout serves
  them locally instead of from Google. `deploy/deploy.sh` runs it with
  `--if-changed`, so a change to the font list is picked up on the next deploy.
- CSS (13 KB gzipped) and JS (6 KB gzipped) need no build step. Enable
  gzip/brotli and long cache headers for `/assets` and `/fonts` on the web
  server (Phase 8). `asset_v()` adds a version query string to each file.

## Security

- **Security headers on every response:** `X-Content-Type-Options`,
  `Referrer-Policy`, `X-Frame-Options`, `Permissions-Policy`,
  `Cross-Origin-Opener-Policy`, and HSTS over HTTPS in production.
- **Content-Security-Policy on public pages:** scripts only from the site
  itself, plus Turnstile and Google Analytics when enabled. Inline scripts need
  a fresh per-request nonce (`Vite::cspNonce()`). The admin panel is excluded
  because Livewire/Alpine need dynamic scripts. Add any new third-party script
  or iframe host to `app/Http/Middleware/SecurityHeaders.php`.
- **Uploads:** only JPG, PNG and WebP are accepted, both in the admin forms and
  in the media collections. SVG is blocked because it can carry scripts.
- **Expired form sessions:** a patient whose form session expires (419) is sent
  back to the form with their details kept, not shown an error page.
- **Error pages:** `500`/`503` pages are bilingual and need no database, and they
  show the serial phone number (`SITE_FALLBACK_PHONE`).
- **Proxy trust:** `TRUSTED_PROXIES` (config, read per request) controls which
  proxies' `X-Forwarded-For` is trusted, so the form rate limits use the real
  visitor IP.
- `composer audit`: no known vulnerabilities at the time of Phase 7.

## Accessibility

Checked on every public page, desktop and 320 px: one `h1` per page, no
skipped heading levels, alt text on all images, accessible names on all links
and buttons, labelled form fields, no duplicate IDs, text contrast ≥ 4.5:1
(3:1 for large text), no horizontal scrolling, and a skip link as the first
Tab stop. Animations respect "reduce motion". This was an automated custom
check, not a full manual screen-reader audit.

## Privacy and safety defaults

- **Search engine indexing is OFF** until switched on in Admin → Settings → SEO,
  so a staging copy never gets indexed.
- Admin avatars are drawn locally; no names are sent to third-party avatar services.
- Patient phone numbers are normalised (`+880…`, Bangla digits) and validated
  as Bangladeshi mobiles.
- Old, closed appointment requests are pruned automatically.

## Tests

```bash
php artisan test
```

The tests cover access rules for every admin screen (admin vs staff vs
guest), bilingual routing, hreflang and noindex, admin forms (bilingual save,
required English, review consent, phone bookings, confirm action), phone and
YouTube URL parsing, opening hours in Dhaka time, and data pruning.

## Production

Full step-by-step guide: **[docs/DEPLOYMENT.md](docs/DEPLOYMENT.md)** (Ubuntu + Nginx + PHP 8.3-FPM + MySQL, Cloudflare, CloudPanel notes, launch checklist).

| File | Purpose |
|---|---|
| `deploy/nginx/doctor-site.conf` | Nginx site: HTTPS, gzip, long caching for `/assets` and `/fonts`, PHP only via `index.php` |
| `deploy/supervisor/doctor-site-worker.conf` | Queue worker (emails, SMS, photo resizing) |
| `deploy/cron/doctor-site` | Scheduler: backups, pruning, heartbeat |
| `deploy/deploy.sh` | Update in place: maintenance mode → pull (fast-forward only) → composer → migrate → caches → worker restart → live → `site:check` |
| `deploy/scripts/cloudflare-real-ip.sh` | Real visitor IPs behind Cloudflare, from Cloudflare's official IP lists |
| `.github/workflows/tests.yml` | Pint and the test suite on every push to `main` |

- **`php artisan site:check`:** launch and health checklist. `FAIL` means it must
  be fixed (exit code 1); `WARN` lines are to-dos. It covers env, database,
  migrations, storage link, cron heartbeat, queue backlog, failed jobs,
  backups, fonts, admin user, portrait, doctor review and indexing.
- **Backups (`spatie/laravel-backup`):** nightly at 02:30 Dhaka time. The
  database and uploaded photos go into an AES-256 encrypted zip
  (`BACKUP_ARCHIVE_PASSWORD`), stored on the `backups` disk plus any
  off-server disks in `BACKUP_DISKS`. Failures are emailed to
  `BACKUP_NOTIFY_EMAIL`. Restore uses 7-Zip (see the guide).

## Repository layout

- `prototype/`: Phase 1 static design prototype (approved look and feel).
- `legacy/wordpress-theme/`: an unrelated WordPress theme that was in this
  repository before. It was moved here instead of deleted; remove it when
  no longer needed.
