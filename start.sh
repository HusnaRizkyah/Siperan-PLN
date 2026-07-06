#!/usr/bin/env bash
# Exit on error
set -o errexit

# Run database migrations
php artisan migrate --force

# Start PHP-FPM in the foreground
php-fpm
