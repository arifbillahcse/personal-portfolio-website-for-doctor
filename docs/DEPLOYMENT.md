# Deployment guide

Production setup for the doctor website on one Ubuntu 24.04 VPS (for example
Contabo, DigitalOcean or Hetzner, 2 GB RAM is enough), with Nginx, PHP 8.3-FPM,
MySQL 8 and, optionally, Cloudflare in front.

Replace `your-domain.com`, `/var/www/doctor-site` and passwords with real values.
Files referenced below are in `deploy/`.

---

## 1. Server packages

```bash
sudo apt update && sudo apt upgrade -y
sudo apt install -y nginx mysql-server supervisor git unzip curl \
  php8.3-fpm php8.3-cli php8.3-mysql php8.3-sqlite3 php8.3-gd php8.3-intl \
  php8.3-mbstring php8.3-xml php8.3-curl php8.3-zip php8.3-bcmath php8.3-opcache
```

Install Composer from the instructions at getcomposer.org/download, then:

```bash
sudo ufw allow OpenSSH && sudo ufw allow 'Nginx Full' && sudo ufw enable
```

Production PHP settings (`/etc/php/8.3/fpm/conf.d/99-doctor-site.ini`):

```ini
expose_php = Off
memory_limit = 256M
upload_max_filesize = 10M
post_max_size = 20M
opcache.enable = 1
opcache.validate_timestamps = 1
```

`sudo systemctl restart php8.3-fpm`

## 2. Database

```bash
sudo mysql
```

```sql
CREATE DATABASE doctor_site CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
CREATE USER 'doctor_site'@'localhost' IDENTIFIED BY 'a-long-random-password';
GRANT ALL PRIVILEGES ON doctor_site.* TO 'doctor_site'@'localhost';
FLUSH PRIVILEGES;
```

## 3. Code

```bash
sudo mkdir -p /var/www/doctor-site && sudo chown $USER:www-data /var/www/doctor-site
git clone https://github.com/arifbillahcse/personal-portfolio-website-for-doctor.git /var/www/doctor-site
cd /var/www/doctor-site
composer install --no-dev --optimize-autoloader
cp .env.example .env
php artisan key:generate
```

The repository is public; nothing secret is committed. If it is made private,
use a read-only deploy key for `git clone`.

### `.env` for production

```dotenv
APP_NAME="Prof. Dr. A.K.M. Mostafa Hossain"
APP_ENV=production
APP_DEBUG=false
APP_URL=https://your-domain.com

DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=doctor_site
DB_USERNAME=doctor_site
DB_PASSWORD=a-long-random-password

SESSION_SECURE_COOKIE=true
QUEUE_CONNECTION=database
QUEUE_CONVERSIONS_BY_DEFAULT=true

MAIL_MAILER=smtp
MAIL_HOST=…            # your mail provider
MAIL_PORT=587
MAIL_USERNAME=…
MAIL_PASSWORD=…
MAIL_FROM_ADDRESS="no-reply@your-domain.com"

BACKUP_ARCHIVE_PASSWORD=…   # store this in a password manager too
BACKUP_NOTIFY_EMAIL=you@example.com
```

Optional: `SMS_*` (patient SMS), `TURNSTILE_*` (anti-spam), `TRUSTED_PROXIES`.
See `.env.example`.

### First run

```bash
php artisan migrate --force --seed       # tables + content from the flyer
php artisan site:fill-service-content    # draft condition pages (only fills empty fields)
php artisan storage:link
php artisan site:add-gallery-photos       # the bundled gallery photos (skips ones already added)
php artisan site:fetch-fonts             # self-host the fonts
php artisan site:user you@example.com --username=yourname --name="Your Name"   # admin login
php artisan optimize && php artisan filament:optimize

sudo chown -R $USER:www-data storage bootstrap/cache
sudo chmod -R ug+rwX storage bootstrap/cache
```

## 4. Nginx and HTTPS

```bash
sudo cp deploy/nginx/doctor-site.conf /etc/nginx/sites-available/doctor-site
sudo sed -i 's/your-domain.com/REAL-DOMAIN/g' /etc/nginx/sites-available/doctor-site
sudo ln -s /etc/nginx/sites-available/doctor-site /etc/nginx/sites-enabled/
sudo rm /etc/nginx/sites-enabled/default
```

Pick one way to get a certificate:

- **Let's Encrypt:** `sudo apt install certbot`, then
  `sudo mkdir -p /var/www/letsencrypt && sudo certbot certonly --webroot -w /var/www/letsencrypt -d your-domain.com -d www.your-domain.com`.
  Comment out the 443 server blocks until the certificate exists.
- **Cloudflare:** SSL/TLS → Origin Server → Create Certificate. Save it as
  `/etc/ssl/cloudflare/your-domain.pem` and `.key`, point `ssl_certificate*`
  at them, and set Cloudflare SSL mode to **Full (strict)**.

`sudo nginx -t && sudo systemctl reload nginx`

### Behind Cloudflare

```bash
sudo bash deploy/scripts/cloudflare-real-ip.sh
```

Then uncomment the `include /etc/nginx/snippets/cloudflare-real-ip.conf;` line
in the site config and reload Nginx. Laravel then sees real visitor IPs, so the
form rate limits work, and `TRUSTED_PROXIES` can stay empty.

Recommended Cloudflare settings:
- Always Use HTTPS
- Brotli on
- Cache level Standard (pages are dynamic and are not cached by Cloudflare by default)

## 5. Queue worker and scheduler

```bash
sudo cp deploy/supervisor/doctor-site-worker.conf /etc/supervisor/conf.d/
sudo supervisorctl reread && sudo supervisorctl update
sudo cp deploy/cron/doctor-site /etc/cron.d/doctor-site
```

The worker sends staff emails and SMS, and resizes uploaded photos. The
scheduler runs the nightly backup (02:30 Dhaka), cleans up old backups,
prunes old serial requests and records a heartbeat.

## 6. Check everything

```bash
php artisan site:check
```

`FAIL` must be fixed; `WARN` lines are launch to-dos (portrait, doctor
review, indexing…). After a couple of minutes the scheduler line should be
`OK`.

## 7. Updating the site later

```bash
cd /var/www/doctor-site && bash deploy/deploy.sh
```

The script puts the site in maintenance mode (visitors see a bilingual page
with the phone number), pulls `main` (fast-forward only), installs
dependencies, migrates, rebuilds caches, restarts the worker, brings the site
back and runs `site:check`. If a step fails, the site stays in maintenance
mode and the script explains what to do.

GitHub Actions (`.github/workflows/tests.yml`) runs the test suite on every
push to `main`. Deploy only when it is green.

## 8. Backups and restore

- Backups run nightly: the database and uploaded photos, as an encrypted zip
  in `storage/app/backups`. 7 days are kept in full, then thinned out
  (see `config/backup.php`).
- **Keep a copy off the server.** For example:
  1. Create an S3-compatible bucket (Backblaze B2, Cloudflare R2, Wasabi).
  2. `composer require league/flysystem-aws-s3-v3`
  3. Fill in the `AWS_*` variables (endpoint, key, secret, bucket).
  4. Set `BACKUP_DISKS=backups,s3`.
- Problems are emailed to `BACKUP_NOTIFY_EMAIL`.
- `mysqldump` must exist on the server (it comes with `mysql-server` /
  `mysql-client`).

Restore (archives are AES-256 encrypted, which plain `unzip` cannot open; use 7-Zip):

```bash
sudo apt install -y p7zip-full
7z x -p"$BACKUP_ARCHIVE_PASSWORD" "storage/app/backups/<APP_NAME>/2026-…zip" -o/tmp/restore
mysql doctor_site < /tmp/restore/db-dumps/mysql-doctor_site.sql
cp -a /tmp/restore/storage/app/public/. storage/app/public/
```

Practise a restore once before launch.

## 9. Monitoring

- Uptime: point a free monitor (UptimeRobot, Better Stack…) at
  `https://your-domain.com/up` (Laravel's health route).
- Errors are in `storage/logs/laravel.log`; the worker log is in `storage/logs/worker.log`.

## CloudPanel instead of plain Nginx

1. Create a **PHP site** (PHP 8.3) with the document root
   `/home/<site-user>/htdocs/<domain>/public`.
2. In the site's Vhost editor, add the static-file `location` blocks from
   `deploy/nginx/doctor-site.conf`: long cache for `/assets` and `/fonts`,
   no PHP under `/storage`, and deny hidden files.
3. Issue the certificate from the panel. Create the database under Databases.
4. Add the cron line under Cron Jobs, running as the site user.
5. Run the queue worker with Supervisor, as in step 5, with paths and user
   changed to the site user.

Steps 3, 6, 7 and 8 are the same.

## cPanel (shared hosting or WHM)

Laravel must be served from `public/`. Two ways:

- **Recommended:** keep the project outside the web folder and make
  `public_html` a link to its `public/` folder:
  `mv ~/public_html ~/doctor-site && ln -s ~/doctor-site/public ~/public_html`.
- **Project inside `public_html`:** clone it straight into `public_html`. The
  `.htaccess` in the project root sends every request into `public/`, so the
  source and `.env` are never served. Check after each deploy:
  `curl -s -o /dev/null -w '%{http_code}\n' https://your-domain.com/.env`
  must print `404`.

Then:

1. Set PHP 8.3 in MultiPHP Manager. Install Composer in `~/bin` if it is missing.
2. Create the MySQL database, user and a `noreply@` mailbox in cPanel.
   Set `DB_HOST=localhost` and `MAIL_HOST=mail.your-domain.com`, port 465,
   `MAIL_SCHEME=smtps`.
3. Run sections 3 and First run above (without `sudo`).
4. cPanel has no Supervisor, so run the queue worker from cron. In Cron Jobs,
   add both lines "once per minute":

   ```
   cd ~/public_html && /opt/cpanel/ea-php83/root/usr/bin/php artisan schedule:run >> /dev/null 2>&1
   cd ~/public_html && /opt/cpanel/ea-php83/root/usr/bin/php artisan queue:work --stop-when-empty --max-time=55 >> /dev/null 2>&1
   ```

   (Use `~/doctor-site` instead of `~/public_html` with the recommended layout.)
5. If the project folder is moved, re-create the storage link and the caches,
   because both hold absolute paths:
   `rm public/storage && php artisan storage:link && php artisan optimize:clear && php artisan optimize`.
6. Uploaded photos live in `storage/app/public` and are served from `/storage/...`.
   With the link in place the web server sends them directly. If the link is
   missing (new clone, moved folder, host that forbids symlinks), Laravel still
   serves the images through a fallback route, only slower, so re-create the
   link when you notice. Check:
   `ls -l public/storage` must show `-> .../storage/app/public`.
7. If uploaded photos show as broken images, check in this order:
   - the link (step 6),
   - `php artisan migrate --force` has run (one migration moves photos that
     older versions saved on the private disk),
   - the cron queue line (step 4): without it the resized WebP versions are
     never made, so pages show the full-size original,
   - then purge the Cloudflare cache.

---

# Launch checklist

- [ ] `php artisan site:check` has no `FAIL` lines
- [ ] Real portrait uploaded (Admin → Doctor profile → Profile & photo)
- [ ] The doctor has read all 10 condition pages; "Content checked by the doctor on" is set
- [ ] WhatsApp number, notification emails and Google reviews link set (Settings → Contact & links)
- [ ] Map latitude/longitude set (Admin → Chambers)
- [ ] Test serial request sent from a phone → staff email received → confirmed in admin
- [ ] Backup restored once on a test database
- [ ] Settings → SEO → **Allow Google to index** switched ON
- [ ] Domain added to Google Search Console; `https://your-domain.com/sitemap.xml` submitted
- [ ] Google Business Profile created/claimed; review QR poster printed for the chamber
