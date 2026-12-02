#!/usr/bin/env bash
set -e

# Ensure .env exists if platform injects environment variables directly
if [ ! -f .env ]; then
    cp .env.example .env
fi

# Generate APP_KEY if not provided in environment
if [ -z "$APP_KEY" ]; then
    php artisan key:generate --force
fi

# Clear any stale cached config/routes before running migrations
php artisan optimize:clear || true

# Safely create public/storage symlink only if it does not already exist
if [ ! -L public/storage ] && [ ! -e public/storage ]; then
    php artisan storage:link
fi

# Run MySQL migrations safely (all migrations are idempotent)
php artisan migrate --force

# Seed initial demo data only if users table is empty (safe on restarts)
USER_COUNT=$(php -r 'require "vendor/autoload.php"; $app = require "bootstrap/app.php"; $app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap(); echo App\Models\User::count();' 2>/dev/null || echo "0")
if [ "$USER_COUNT" = "0" ]; then
    php artisan db:seed --force
fi

# Cache configuration, routes, and views for production speed
php artisan config:cache
php artisan route:cache
php artisan view:cache

# Start web server on Railway-provided PORT (defaults to 8080)
exec php artisan serve --host=0.0.0.0 --port="${PORT:-8080}"
