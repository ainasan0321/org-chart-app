#!/usr/bin/env bash
echo "Fixing permissions..."
mkdir -p /var/www/html/storage/logs /var/www/html/storage/framework/sessions /var/www/html/storage/framework/views /var/www/html/storage/framework/cache
chmod -R 777 /var/www/html/storage /var/www/html/bootstrap/cache

echo "Running composer..."
composer install --no-dev --working-dir=/var/www/html

echo "Clearing caches..."
php artisan config:clear
php artisan route:clear
php artisan view:clear

echo "Running migrations..."
php artisan migrate --force

echo "Seeding database..."
php artisan db:seed --force