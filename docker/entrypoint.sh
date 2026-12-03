#!/bin/sh
set -e

# Ensure Laravel writable directories exist even when a volume is mounted over
# storage/app/public (the named volume starts empty and is owned by root).
mkdir -p \
    storage/app/public \
    storage/framework/cache \
    storage/framework/sessions \
    storage/framework/views \
    storage/logs \
    bootstrap/cache

chown -R www-data:www-data storage bootstrap/cache

if [ ! -L public/storage ]; then
    rm -rf public/storage
    php artisan storage:link || true
    chown -h www-data:www-data public/storage || true
fi

exec gosu www-data "$@"
