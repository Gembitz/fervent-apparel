#!/usr/bin/env sh
set -eu

PORT_VALUE="${PORT:-8080}"
sed "s/__PORT__/${PORT_VALUE}/g" /etc/nginx/conf.d/default.conf.template > /etc/nginx/conf.d/default.conf

mkdir -p storage/framework/cache/data \
         storage/framework/sessions \
         storage/framework/views \
         storage/logs \
         bootstrap/cache

chown -R www-data:www-data storage bootstrap/cache

php artisan storage:link || true
php artisan migrate --force
php artisan config:cache
php artisan route:cache
php artisan view:cache

php-fpm -D
exec nginx -g "daemon off;"

