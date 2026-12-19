#!/usr/bin/env bash
#
# Deploy the latest code on the server. Run from anywhere, as the user that
# owns the app files (usually www-data or a deploy user):
#
#   bash deploy/deploy.sh             # deploys origin/main
#   BRANCH=staging bash deploy/deploy.sh
#
# Steps: maintenance mode → fast-forward pull → composer → migrate →
# caches → restart queue workers → live → site:check.
# If a step fails the site STAYS in maintenance mode (visitors see the
# bilingual 503 page with the phone number) until you fix it and rerun,
# or run `php artisan up`.

set -Eeuo pipefail

APP_DIR="${APP_DIR:-$(cd "$(dirname "${BASH_SOURCE[0]}")/.." && pwd)}"
BRANCH="${BRANCH:-main}"
PHP="${PHP:-php}"
COMPOSER="${COMPOSER:-composer}"

cd "$APP_DIR"

on_error() {
    echo
    echo "✖ Deploy failed at line $1. The site is still in maintenance mode."
    echo "  Fix the problem and run this script again, or bring the old version back with:"
    echo "  cd $APP_DIR && $PHP artisan up"
}
trap 'on_error $LINENO' ERR

echo "→ Deploying origin/$BRANCH in $APP_DIR (current: $(git rev-parse --short HEAD))"

git fetch --quiet origin "$BRANCH"
if git diff --quiet HEAD "origin/$BRANCH"; then
    echo "  Already up to date; refreshing caches only."
fi

# Maintenance mode with a secret bypass URL for checking the site meanwhile.
SECRET="$(head -c 16 /dev/urandom | od -An -tx1 | tr -d ' \n')"
$PHP artisan down --retry=15 --secret="$SECRET" --render="errors::503" || true
echo "  Maintenance mode on. To preview meanwhile, open: $($PHP artisan tinker --execute 'echo config("app.url");' 2>/dev/null)/$SECRET"

# Only fast-forward: refuses to deploy if someone edited files on the server.
git merge --ff-only "origin/$BRANCH"

$COMPOSER install --no-dev --prefer-dist --optimize-autoloader --no-interaction --no-progress

$PHP artisan migrate --force
$PHP artisan storage:link 2>/dev/null || true

# Downloads the fonts the first time, and again whenever the font list in config/site.php changes.
$PHP artisan site:fetch-fonts --if-changed || echo "  (fonts: could not refresh from Google; run site:fetch-fonts later)"

$PHP artisan optimize:clear
$PHP artisan optimize
$PHP artisan filament:optimize
$PHP artisan queue:restart

$PHP artisan up
trap - ERR

echo "✔ Live: $(git rev-parse --short HEAD)"
echo
$PHP artisan site:check || true
