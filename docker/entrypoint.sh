#!/usr/bin/env sh
set -e

# Ensure required storage directories exist (especially when a Railway Volume is mounted)
mkdir -p \
    /app/storage/app/private \
    /app/storage/app/public \
    /app/storage/framework/cache/data \
    /app/storage/framework/sessions \
    /app/storage/framework/views \
    /app/storage/logs \
    /app/bootstrap/cache

chmod -R 775 /app/storage /app/bootstrap/cache || true

# Create public/storage symlink if missing
php artisan storage:link --force 2>/dev/null || php artisan storage:link || true

# Run database migrations
php artisan migrate --force

# Optionally run DatabaseSeeder (set RUN_SEEDER=true in Railway Variables on first deploy)
if [ "${RUN_SEEDER:-false}" = "true" ]; then
    php artisan db:seed --force
fi

# Cache config, routes, views, and events for production performance
php artisan optimize

exec php artisan serve --host=0.0.0.0 --port="${PORT:-8080}"
