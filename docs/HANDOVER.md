# Handover

What has been built, what the client still has to provide, and what to hand
over at launch. Server setup: [`DEPLOYMENT.md`](DEPLOYMENT.md). Running costs
and routine work: [`MAINTENANCE.md`](MAINTENANCE.md).

## What the site does

| Area | Delivered |
|---|---|
| Public site | English at `/` and Bangla at `/bn`: home, about, 10 condition pages, chamber with live open/closed status, videos, reviews, gallery, health articles, FAQ |
| Serial requests | Form on every page; reference `SR-YYMMDD-XXXX`; staff email; patient SMS on confirmation; reminder SMS the evening before with a cancel link; patient can check status at `/serial-status` |
| Reception | Appointments list, phone bookings, Confirm / Seen actions, printable daily serial list (A4) |
| Admin | Filament panel at `/admin`: all content in both languages, photos, settings, users. Roles `admin` and `staff` |
| SEO | Structured data (Physician, MedicalClinic, FAQ, articles), sitemap, robots.txt, hreflang, social share card, local SEO plan |
| Quality | Mobile LCP about 1 s, WCAG AA colours and keyboard support, strict security headers, 160+ automated tests, CI on GitHub |
| Operations | Nginx/Supervisor/cron configs, deploy script, encrypted daily backups, `site:check`, monthly report email |

## Dashboard

After logging in, admins see:

- **Chamber today:** open or closed now, with the number of patients on
  today's list. Clicking it opens the daily serial list.
- **Waiting for a call-back** and **Requests this week**.
- **Before launch:** a to-do list of content and settings that are still
  missing, with links to fix each one. It disappears once everything is done.

Staff see the first three only.

## Still needed from the client

| Item | Where it goes | Why |
|---|---|---|
| Professional portrait (at least 1200 px tall) | Admin → Profile & photo | The site uses the photo cropped from the flyer |
| Doctor's review of the 10 condition pages | Admin → Services / conditions, set "Content checked by the doctor on" | Medical accuracy; Google weighs reviewed health content |
| Doctor's review of the 6 bundled articles | Admin → Articles → Preview, then set "Reviewed by the doctor on" (and publish, if still drafts) | Medical accuracy. If they were published early with `site:seed-articles --publish`, they are already public |
| Current DMCH position (head of department now, or former?) | Admin → Career & positions | It is shown on the homepage |
| WhatsApp number | Admin → Settings → Contact & links | The WhatsApp button stays hidden without it |
| Staff email address(es) | Same page | To receive new serial requests |
| Google Business Profile link for reviews | Same page | For the review QR poster |
| Chamber map location (latitude/longitude) | Admin → Chambers & hours | Directions and Google Maps |
| BMDC registration number | Admin → Profile & photo | Shown on the About page |
| Domain, server, mail and SMS accounts | `.env` on the server | See below |

## Accounts to set up and hand over

Put these in the client's name and keep a copy in a password manager shared
with the client. The client owns them, not the developer.

- **Domain and DNS** (Cloudflare recommended)
- **Server** (VPS with 1 vCPU / 2 GB RAM is enough) and its SSH key
- **Mail** for staff notifications (Microsoft 365, Google Workspace, Zoho, or
  an SMTP service such as Brevo). Set up SPF, DKIM and DMARC.
- **SMS gateway** (a Bangladeshi provider with an HTTP API). Optional.
- **Cloudflare Turnstile** keys. Optional, but turn it on if spam appears.
- **Google Search Console**, **Google Analytics 4** and **Google Business
  Profile**, with the client as owner and the developer as a user.
- **Backup storage** (S3-compatible bucket off the server) and the backup
  password. Without the password, backups cannot be opened.

## Launch day

1. Deploy as in `DEPLOYMENT.md` and run `php artisan site:check`. Fix every
   FAIL.
2. Log in as admin and clear the **Before launch** list, except indexing.
3. Send a test serial request from a phone. Check the staff email arrives,
   confirm it in admin and check the SMS. For a test reminder, confirm a
   serial for tomorrow and run `php artisan site:send-reminders --dry-run`.
4. Turn on **Allow Google to index this website** (Admin → Settings → SEO).
5. Submit `https://<domain>/sitemap.xml` in Search Console.
6. Check the share preview by pasting the domain into a WhatsApp chat and
   the Facebook Sharing Debugger.
7. Print the review QR poster for the chamber.
8. Give the reception staff their `staff` login and
   [`ADMIN-GUIDE.md`](ADMIN-GUIDE.md).

## Notes for future developers

- No Node build: CSS and JS are plain files in `public/assets`. Edit them
  directly; `asset_v()` busts the cache.
- Content is translatable JSON (`spatie/laravel-translatable`). Add both
  `en` and `bn` values.
- The social share card (`App\Support\ShareCard`) is drawn with GD from the
  profile, degrees and chamber, and is redrawn automatically when those
  change. It uses Inter from `resources/fonts` (SIL Open Font License,
  `resources/fonts/OFL.txt`).
- The `legacy/wordpress-theme` folder is an old, unrelated theme kept from
  the original repository. It is not used and can be deleted once the client
  agrees.
- Run `./vendor/bin/pint` and `php artisan test` before each push. CI runs
  the same on GitHub.
