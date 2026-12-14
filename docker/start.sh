#!/usr/bin/env sh
set -e

PORT="${PORT:-8080}"

printf "Listen %s\n" "${PORT}" > /etc/apache2/ports.conf
sed -ri "s/<VirtualHost \*:[0-9]+>/<VirtualHost *:${PORT}>/g" /etc/apache2/sites-available/000-default.conf

mkdir -p storage/framework/sessions storage/framework/views storage/framework/cache/data storage/logs bootstrap/cache public/uploads/dogs
chown -R www-data:www-data storage bootstrap/cache public/uploads

php artisan config:clear || true
php artisan route:cache || true
php artisan view:cache || true

exec apache2-foreground
