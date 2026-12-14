#!/usr/bin/env bash
set -e

cd /var/www/html

if [ ! -f .env ] && [ -f .env.example ]; then
    cp .env.example .env
fi

if ! grep -q "^APP_KEY=base64:" .env 2>/dev/null; then
    php artisan key:generate --force
fi

echo "Waiting for Redis..."
until php -r 'exit(@fsockopen(getenv("REDIS_HOST") ?: "redis", (int)(getenv("REDIS_PORT") ?: 6379)) ? 0 : 1);'; do
    sleep 1
done

php artisan dictionary:load-redis

chown -R www-data:www-data storage bootstrap/cache database

exec apache2-foreground