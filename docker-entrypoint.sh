#!/usr/bin/env bash
set -e

cd /app

# Ensure .env exists (Railway injects env vars directly; .env is fallback for artisan)
if [ ! -f .env ]; then
    cp .env.example .env
fi

# Ensure SQLite database file exists when using sqlite
if [ "${DB_CONNECTION:-sqlite}" = "sqlite" ]; then
    DB_FILE="${DB_DATABASE:-/app/database/database.sqlite}"
    mkdir -p "$(dirname "$DB_FILE")"
    touch "$DB_FILE"
fi

# Ensure writable directories
mkdir -p storage/framework/sessions storage/framework/views storage/framework/cache/data storage/logs bootstrap/cache
chmod -R ug+rwx storage bootstrap/cache

# Generate APP_KEY only if not provided in environment
if [ -z "${APP_KEY:-}" ]; then
    php artisan key:generate --force
fi

# Link public storage
php artisan storage:link --force || true

# Run migrations
php artisan migrate --force

# Seed demo data only if users table is empty (idempotent on restarts)
USER_COUNT=$(php -r "
require 'vendor/autoload.php';
\$app = require 'bootstrap/app.php';
\$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();
echo App\Models\User::count();
" 2>/dev/null || echo "0")

if [ "$USER_COUNT" = "0" ]; then
    echo "Seeding Nirmana Creative Academy demo data..."
    php artisan db:seed --force
fi

# Optimize config/route/view caches
php artisan config:clear
php artisan route:cache || true
php artisan view:cache || true

PORT="${PORT:-8080}"
echo "Starting Nirmana Creative Academy LMS on 0.0.0.0:${PORT}..."
exec php artisan serve --no-reload --host=0.0.0.0 --port="${PORT}"
