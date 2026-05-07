#!/bin/sh
# Не использовать set -e на всём файле: chown/chmod на bind-mount с Windows часто возвращают ненулевой код —
# контейнер тогда завершался до exec php-fpm, nginx давал 502 Bad Gateway.

cd /var/www/html || exit 1

mkdir -p \
    storage/framework/views \
    storage/framework/cache/data \
    storage/framework/sessions \
    storage/logs \
    bootstrap/cache \
    || true

# php-fpm работает от www-data; bind-mount с Windows часто запрещает chown/chmod частично
if chown -R www-data:www-data storage bootstrap/cache 2>/dev/null; then
    chmod -R ug+rwX storage bootstrap/cache 2>/dev/null || true
else
    chmod -R 777 storage bootstrap/cache 2>/dev/null || true
fi

exec docker-php-entrypoint "$@"
