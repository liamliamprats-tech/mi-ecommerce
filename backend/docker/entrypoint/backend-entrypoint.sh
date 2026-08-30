#!/usr/bin/env bash
set -e

# Wait for Postgres
if [ -n "$DB_HOST" ]; then
  echo "Waiting for database at $DB_HOST:$DB_PORT..."
  until pg_isready -h "$DB_HOST" -p "$DB_PORT"; do
    sleep 1
  done
fi

# Install composer deps if vendor not exists
if [ ! -d "vendor" ]; then
  composer install --no-interaction --prefer-dist --optimize-autoloader
fi

# Copy env if not exists
if [ -f "/var/www/html/.env.example" ] && [ ! -f "/var/www/html/.env" ]; then
  cp /var/www/html/.env.example /var/www/html/.env
fi

# Generate key if not set
if grep -q "APP_KEY=" /var/www/html/.env && [ -z "$(grep APP_KEY /var/www/html/.env | cut -d '=' -f2)" ]; then
  php artisan key:generate
fi

# Serve via artisan for simplicity
php artisan serve --host=0.0.0.0 --port=8000
