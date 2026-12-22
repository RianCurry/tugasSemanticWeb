#!/usr/bin/env sh
set -eu

PORT="${PORT:-8080}"
export PORT

echo "[entrypoint] rendering nginx config for PORT=${PORT}"
envsubst '${PORT}' < /etc/nginx/http.d/default.conf.template > /etc/nginx/http.d/default.conf

cd /var/www/html

if [ -z "${APP_KEY:-}" ]; then
  echo "[entrypoint] ERROR: APP_KEY belum diset. Set APP_KEY di environment hosting." >&2
  exit 1
fi

php artisan package:discover --ansi >/dev/null 2>&1 || true
php artisan config:cache --ansi
php artisan route:cache --ansi || true
php artisan view:cache --ansi || true

if [ "${RUN_MIGRATIONS:-true}" = "true" ]; then
  echo "[entrypoint] running migrations"
  php artisan migrate --force --isolated || php artisan migrate --force
fi

if [ "${SEED_REFERENCE:-false}" = "true" ]; then
  echo "[entrypoint] seeding reference data (idempotent)"
  php artisan db:seed --class=Database\\Seeders\\RoleSeeder --force || true
  php artisan db:seed --class=Database\\Seeders\\ReferenceDataSeeder --force || true
fi

echo "[entrypoint] starting php-fpm and nginx"
php-fpm -D
exec nginx -g 'daemon off;'
