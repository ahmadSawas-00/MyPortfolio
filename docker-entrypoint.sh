#!/bin/bash
set -e

PORT_TO_USE=${PORT:-80}
sed -i "s/Listen 80/Listen ${PORT_TO_USE}/g" /etc/apache2/ports.conf
sed -i "s/:80/:${PORT_TO_USE}/g" /etc/apache2/sites-available/000-default.conf

mkdir -p /var/www/html/database
touch /var/www/html/database/database.sqlite
chown -R www-data:www-data /var/www/html/database /var/www/html/storage /var/www/html/bootstrap/cache

php artisan config:clear
php artisan migrate --force
php artisan db:seed --class=CvProjectsSeeder --force
php artisan portfolio:sync-github ahmadSawas-00 || true
php artisan route:cache
php artisan view:cache

exec apache2-foreground