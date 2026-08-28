#!/usr/bin/env bash
set -e

# init_backend.sh
# Usage: run this script from the repository root or from the workspace container
# It will create a Laravel project in ./backend if it does not exist, then copy stubs (migrations/seeders/models/routes)

ROOT_DIR="$(cd "$(dirname "${BASH_SOURCE[0]}")/.." && pwd)"
BACKEND_DIR="$ROOT_DIR/backend"
STUBS_DIR="$BACKEND_DIR/stubs"

cd "$BACKEND_DIR"

if [ ! -f artisan ]; then
  echo "Laravel app not found in $BACKEND_DIR — creating with composer create-project..."
  composer create-project laravel/laravel . --prefer-dist --no-interaction
else
  echo "Laravel app already present. Skipping create-project."
fi

# Ensure directories exist
mkdir -p database/migrations
mkdir -p database/seeders
mkdir -p app/Models

# Copy stubs into Laravel app (overwrite existing stubs with caution)
if [ -d "$STUBS_DIR/database/migrations" ]; then
  echo "Copying migrations..."
  cp -n $STUBS_DIR/database/migrations/*.php database/migrations/ || true
fi

if [ -d "$STUBS_DIR/database/seeders" ]; then
  echo "Copying seeders..."
  cp -n $STUBS_DIR/database/seeders/*.php database/seeders/ || true
fi

if [ -d "$STUBS_DIR/app/Models" ]; then
  echo "Copying model stubs..."
  cp -n $STUBS_DIR/app/Models/*.php app/Models/ || true
fi

# Append health route to routes/api.php if not present
if ! grep -q "route('\/health'" routes/api.php 2>/dev/null; then
  echo "Adding health route to routes/api.php"
  cat >> routes/api.php <<'PHP'

use Illuminate\Http\Request;

Route::get('/health', function (Request $request) {
    return response()->json(['success' => true, 'message' => 'OK']);
});

PHP
fi

# Install composer dependencies (vendor folder) if missing
if [ ! -d vendor ]; then
  echo "Installing composer dependencies..."
  composer install --no-interaction --prefer-dist
fi

# Generate APP_KEY if not set
if php -r "require 'vendor/autoload.php';" 2>/dev/null; then
  if ! php artisan key:generate --ansi; then
    echo "Failed generating APP_KEY (already set or artisan not available)."
  fi
fi

# Run migrations and seeders
echo "Running migrations and seeders..."
php artisan migrate --seed --force

echo "Initialization complete."
