#!/usr/bin/env bash

#cp /var/www/html/.env.example /var/www/html/.env
chmod 777 -R /var/www/html
chown -R 1001:1001 *
php artisan key:generate --force
php artisan optimize:clear
php artisan cache:clear
php artisan config:clear
php artisan storage:link
service nginx start
php-fpm