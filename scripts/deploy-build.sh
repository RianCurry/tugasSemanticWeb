#!/usr/bin/env bash
set -euo pipefail

composer install --no-dev --no-interaction --prefer-dist --optimize-autoloader

if [ -f package-lock.json ]; then
  npm ci
else
  npm install --no-audit --no-fund
fi

npm run build
php artisan package:discover --ansi
