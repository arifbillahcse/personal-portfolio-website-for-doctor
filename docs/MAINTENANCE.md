# Maintenance plan

What keeps the site safe, fast and running after launch. Commands run on the
server in the app directory (`/var/www/doctor-site`).

## Automatic (already scheduled)

| When (Dhaka time) | What |
|---|---|
| Every minute | Scheduler heartbeat (checked by `site:check`) |
| Every 15 minutes | Reminder SMS for tomorrow's confirmed patients, only in the evening window set in admin and only when switched on |
| 02:30 daily | Encrypted backup: database + uploaded photos |
| 03:15 daily | Delete finished serial requests older than 365 days |
| 03:30 daily | Remove old backups (keeps 7 days in full, then daily/weekly/monthly) |
| 09:00 daily | Backup health check; emails `BACKUP_NOTIFY_EMAIL` on problems |
| 1st of month, 09:10 | Monthly website report emailed to the staff list |

## Weekly (5 minutes)

- `php artisan site:check`: no `FAIL` lines; scheduler and worker `OK`.
- `php artisan queue:failed`: retry with `php artisan queue:retry all`
  after fixing the cause (usually mail or SMS credentials).
- Skim `storage/logs/laravel.log` for new errors.

## Monthly (30 minutes)

1. Security updates on the server: `sudo apt update && sudo apt upgrade`.
2. App dependencies, locally or on a staging copy first:
   ```bash
   composer update --with-all-dependencies
   composer audit
   php artisan test
   ```
   Commit `composer.lock`, push, wait for GitHub Actions to be green, then
   run `bash deploy/deploy.sh` on the server.
3. Read the monthly report and the SEO checks in `docs/LOCAL-SEO.md`.
4. Check that there is an off-server backup copy (`BACKUP_DISKS`).

## Every 3 months

- **Restore test:** restore the latest backup into a scratch database and open
  a few pages. A backup that has never been restored is not a backup.
- Re-run `sudo bash deploy/scripts/cloudflare-real-ip.sh` if Cloudflare is used.
- Review admin users; remove staff who have left.
- Check the SSL certificate auto-renewal: `sudo certbot renew --dry-run`.

## Yearly

- Renew the domain (set auto-renew).
- PHP version: plan the move to the next supported PHP and Laravel versions
  before security support ends (php.net/supported-versions.php).
- Ask the doctor to re-review the condition pages and update their review dates.

## If something breaks

| Symptom | First check |
|---|---|
| Site shows "Back in a few minutes" | A deploy stopped halfway: rerun `bash deploy/deploy.sh`, or `php artisan up` |
| Error page (500) | `tail -50 storage/logs/laravel.log` |
| No staff emails | `site:check` (Mailer, Queue worker), `php artisan queue:failed`, MAIL_* in `.env` |
| Photos missing | `php artisan storage:link`; the worker is running (resizing) |
| "Open now" badge wrong | Chamber hours in Admin → Chambers |
| Form says "Too many requests" for everyone | Behind Cloudflare without the real-IP snippet: see DEPLOYMENT.md |
