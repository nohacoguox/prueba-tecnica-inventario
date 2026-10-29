#!/usr/bin/env bash
set -e

cd /app

if [ ! -f .env ]; then
    cp .env.example .env
fi

if ! grep -q "^APP_KEY=base64:" .env; then
    php artisan key:generate --force
fi

php artisan migrate --force --seed

exec php artisan serve --host=0.0.0.0 --port=9200