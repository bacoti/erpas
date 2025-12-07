#!/bin/sh
set -e

echo "Starting application initialization..."

# Wait for database if configured
if [ -n "$DB_HOST" ]; then
    echo "Waiting for database connection at $DB_HOST:${DB_PORT:-3306}..."
    sleep 10
    echo "Proceeding with database setup..."
fi

# Generate APP_KEY if not exists
if [ -z "$APP_KEY" ] || [ "$APP_KEY" = "base64:=" ]; then
    echo "Generating application key..."
    php artisan key:generate --force
fi

# Clear all caches (important for fresh start with env vars)
echo "Clearing caches..."
php artisan config:clear || true
php artisan cache:clear || true
php artisan view:clear || true
php artisan route:clear || true

# Run database migrations
echo "Running database migrations..."
php artisan migrate --force --no-interaction || echo "Migration failed or already completed"

# Cache configuration for production
echo "Caching configuration..."
php artisan config:cache || true
php artisan route:cache || true
php artisan view:cache || true

# Create storage link if not exists
if [ ! -L public/storage ]; then
    echo "Creating storage link..."
    php artisan storage:link || true
fi

# Fix permissions
echo "Setting permissions..."
chown -R www-data:www-data /app/storage /app/bootstrap/cache 2>/dev/null || true
chmod -R 775 /app/storage /app/bootstrap/cache 2>/dev/null || true

echo "Application ready! Starting server..."

# Execute the CMD
exec "$@"
