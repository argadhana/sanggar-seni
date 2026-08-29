#!/usr/bin/env sh
set -e

# Ensure storage and cache directories exist
mkdir -p storage/framework/{sessions,views,cache,data} storage/logs bootstrap/cache

# Ensure correct ownership/permissions (best-effort)
chown -R www-data:www-data storage bootstrap/cache || true
chmod -R ug+rwx storage bootstrap/cache || true

# Create storage symlink if missing
php artisan storage:link || true

# Clear and warm caches (safe to run on start)
php artisan config:clear || true
php artisan cache:clear || true
php artisan route:clear || true
php artisan view:clear || true

# Run the given command
exec "$@"
