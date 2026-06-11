#!/bin/bash
set -e

echo "Starting deployment process..."

echo "Pulling latest code from origin main..."
git pull origin main

echo "Installing dependencies..."
composer install --no-dev --optimize-autoloader

echo "Caching configurations..."
php artisan config:cache
php artisan route:cache
php artisan view:cache

echo "Running migrations..."
php artisan migrate --force

echo "Linking storage..."
php artisan storage:link

echo "Setting permissions for storage and bootstrap/cache..."
chmod -R 775 storage bootstrap/cache

echo "Deployment finished successfully!"
