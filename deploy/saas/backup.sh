#!/usr/bin/env bash
# Nightly backup: database dump + uploads, kept for 14 days, optionally copied off-site.
# Needs: mysqldump, tar; optional: rclone (configured remote named in BACKUP_REMOTE).
set -euo pipefail

APP_DIR="${APP_DIR:-/var/www/saas}"
BACKUP_DIR="${BACKUP_DIR:-/var/backups/saas}"
KEEP_DAYS="${KEEP_DAYS:-14}"
BACKUP_REMOTE="${BACKUP_REMOTE:-}"          # e.g. "b2:my-bucket/saas" (rclone)

# Read DB settings from the app's .env (no secrets in this file)
env_val() { grep -E "^$1=" "$APP_DIR/.env" | tail -1 | cut -d= -f2- | sed -e 's/^"//' -e 's/"$//'; }
DB_HOST="$(env_val DB_HOST)"; DB_PORT="$(env_val DB_PORT)"; DB_NAME="$(env_val DB_DATABASE)"
DB_USER="$(env_val DB_USERNAME)"; DB_PASS="$(env_val DB_PASSWORD)"

STAMP="$(date +%Y%m%d-%H%M%S)"
mkdir -p "$BACKUP_DIR"

MYSQL_PWD="$DB_PASS" mysqldump -h "${DB_HOST:-127.0.0.1}" -P "${DB_PORT:-3306}" -u "$DB_USER" \
    --single-transaction --quick --routines "$DB_NAME" | gzip > "$BACKUP_DIR/db-$STAMP.sql.gz"

tar -czf "$BACKUP_DIR/uploads-$STAMP.tar.gz" -C "$APP_DIR/public" uploads

find "$BACKUP_DIR" -type f -mtime +"$KEEP_DAYS" -delete

if [ -n "$BACKUP_REMOTE" ] && command -v rclone >/dev/null; then
    rclone copy "$BACKUP_DIR" "$BACKUP_REMOTE" --max-age 25h
fi

echo "[$STAMP] backup ok: $(du -sh "$BACKUP_DIR" | cut -f1) in $BACKUP_DIR"
