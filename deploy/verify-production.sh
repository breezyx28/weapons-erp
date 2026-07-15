#!/usr/bin/env bash
# Run on the VPS: bash deploy/verify-production.sh
set -euo pipefail

ROOT="$(cd "$(dirname "$0")/.." && pwd)"
cd "$ROOT"

echo "=== Laravel production check ==="
echo "Path: $ROOT"
echo ""

fail() {
  echo "FAIL: $1"
  exit 1
}

[[ -f .env ]] || fail ".env missing — decrypt failed or file not created"
[[ -f .env.enc ]] || echo "WARN: .env.enc missing (future deploys need it in git)"

if ! grep -q '^APP_KEY=base64:' .env; then
  fail "APP_KEY is missing or invalid in .env"
fi

echo "-- Permissions --"
ls -la .env storage bootstrap/cache 2>/dev/null | head -20

echo ""
echo "-- PHP --"
php -v | head -1
php -m | grep -E '^(pdo_mysql|pdo_sqlite|mbstring|xml|curl|zip|gd|bcmath)$' || true

echo ""
echo "-- Database --"
php artisan about --only=environment,cache,drivers 2>/dev/null || php artisan about

echo ""
echo "-- Migrations --"
php artisan migrate:status | tail -20

echo ""
echo "-- Health --"
php artisan route:list --path=up --columns=method,uri,name 2>/dev/null || true
curl -sS -o /dev/null -w "HTTP /up => %{http_code}\n" http://127.0.0.1/up 2>/dev/null \
  || curl -sS -o /dev/null -w "HTTP /up => %{http_code}\n" https://guns.kat-jr.com/up 2>/dev/null \
  || echo "Could not curl /up (check nginx + APP_URL)"

echo ""
echo "-- Last errors (laravel.log) --"
if [[ -f storage/logs/laravel.log ]]; then
  tail -n 40 storage/logs/laravel.log
else
  echo "No laravel.log yet — try: APP_DEBUG=true temporarily, reload page, then check again"
fi

echo ""
echo "Done."
