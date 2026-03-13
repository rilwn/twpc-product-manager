#!/bin/sh

set -e

if [ ! -f .env ]; then
  echo "Creating .env from example..."
  cp .env.example .env
  php artisan key:generate
fi

echo "Running migrations..."
php artisan migrate --force

echo "Running seeders..."
php artisan db:seed --force || true

echo "Starting PHP-FPM..."

exec "$@"
