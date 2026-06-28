#!/bin/bash
set -e

# Sesuaikan port Apache dengan $PORT yang diberikan Railway.
apache-port.sh

# Generate APP_KEY otomatis kalau env APP_KEY belum di-set di Railway.
if [ -z "$APP_KEY" ]; then
    php artisan key:generate --force
fi

# Jalankan migration otomatis tiap deploy (aman dijalankan berulang).
php artisan migrate --force

# Pastikan symlink storage ada (untuk upload foto kain/logo/cerita).
php artisan storage:link || true

# Cache konfigurasi & route untuk performa produksi.
php artisan config:cache
php artisan route:cache
php artisan view:cache

exec "$@"
