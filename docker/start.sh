#!/bin/sh
set -e

cd /var/www/html

# Wait for DB
echo "Waiting for database..."
until php artisan db:show > /dev/null 2>&1; do
    sleep 2
done
echo "Database connected."

# Run migrations
php artisan migrate --force

# Cache config for production
if [ "$APP_ENV" = "production" ]; then
    php artisan config:cache
    php artisan route:cache
    php artisan view:cache
fi

# Create log dir
mkdir -p /var/log/supervisor
chown -R www-data:www-data /var/www/html/storage

# Start supervisor
exec /usr/bin/supervisord -c /etc/supervisor/conf.d/supervisord.conf
