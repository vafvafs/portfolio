#!/usr/bin/env bash
set -euo pipefail

echo "==> Laravel boot on port ${PORT:-8000}"

if [ -z "${APP_KEY:-}" ]; then
    echo "ERROR: APP_KEY is not set in Railway Variables."
    exit 1
fi

php artisan package:discover --ansi
php artisan migrate --force

echo "==> Starting PHP server..."
exec php artisan serve --host=0.0.0.0 --port="${PORT:-8000}"
