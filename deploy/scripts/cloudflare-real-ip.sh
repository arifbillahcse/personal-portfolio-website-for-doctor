#!/usr/bin/env bash
#
# Behind Cloudflare, Nginx sees Cloudflare's IP for every visitor. This
# writes /etc/nginx/snippets/cloudflare-real-ip.conf from Cloudflare's
# official IP lists so Nginx (and Laravel's rate limits) see the real
# visitor IP from the CF-Connecting-IP header — but only when the request
# really comes from Cloudflare.
#
#   sudo bash deploy/scripts/cloudflare-real-ip.sh
#
# Then uncomment the `include /etc/nginx/snippets/cloudflare-real-ip.conf;`
# line in the site config. Re-run monthly (e.g. from root's crontab), as
# Cloudflare occasionally adds ranges.

set -Eeuo pipefail

OUT="${OUT:-/etc/nginx/snippets/cloudflare-real-ip.conf}"
TMP="$(mktemp)"
trap 'rm -f "$TMP"' EXIT

{
    echo "# Generated $(date -u +%F) from https://www.cloudflare.com/ips/ — do not edit."
    for list in ips-v4 ips-v6; do
        curl -fsS --max-time 20 "https://www.cloudflare.com/$list" | while read -r range; do
            [ -n "$range" ] && echo "set_real_ip_from $range;"
        done
    done
    echo "real_ip_header CF-Connecting-IP;"
} > "$TMP"

if [ "$(grep -c set_real_ip_from "$TMP")" -lt 10 ]; then
    echo "Cloudflare IP list looks incomplete; not changing $OUT." >&2
    exit 1
fi

install -m 0644 "$TMP" "$OUT"
nginx -t
systemctl reload nginx
echo "Wrote $OUT ($(grep -c set_real_ip_from "$OUT") ranges) and reloaded Nginx."
