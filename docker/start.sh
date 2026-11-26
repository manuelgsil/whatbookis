#!/usr/bin/env bash
set -e

PORT="${PORT:-8080}"

# Bind Apache to Render's dynamic $PORT
sed -ri "s/Listen 80/Listen ${PORT}/g" /etc/apache2/ports.conf
sed -ri "s/<VirtualHost \*:80>/<VirtualHost *:${PORT}>/g" /etc/apache2/sites-available/000-default.conf

# Ensure SQLite DB and writable storage exist
mkdir -p storage/framework/{cache,sessions,views} storage/logs bootstrap/cache
touch database/database.sqlite
chown -R www-data:www-data storage bootstrap/cache database

# Generate an ephemeral APP_KEY if none was provided in environment
if [ -z "${APP_KEY}" ]; then
  export APP_KEY="base64:$(php -r 'echo base64_encode(random_bytes(32));')"
fi

php artisan storage:link || true
php artisan config:clear
php artisan config:cache
php artisan route:cache
php artisan view:cache

exec apache2-foreground
