#!/usr/bin/env bash
set -euo pipefail

echo "==> Laravel boot on port ${PORT:-8000}"

if [ -z "${APP_KEY:-}" ]; then
    echo "ERROR: APP_KEY is not set in Railway Variables."
    exit 1
fi

# File drivers avoid 500s when sessions/cache tables are missing or misconfigured
export SESSION_DRIVER=file
export CACHE_STORE=file
export QUEUE_CONNECTION=sync

php artisan package:discover --ansi
php artisan migrate --force
php artisan db:seed --force
php scripts/railway-preflight.php

echo "==> Starting PHP server..."
exec php artisan serve --host=0.0.0.0 --port="${PORT:-8000}"
