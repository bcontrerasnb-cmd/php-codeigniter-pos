#!/usr/bin/env bash
set -e

PORT_TO_USE="${PORT:-8080}"
sed -i "s/Listen 80/Listen ${PORT_TO_USE}/g" /etc/apache2/ports.conf
sed -i "s/:80/:${PORT_TO_USE}/g" /etc/apache2/sites-available/000-default.conf

mkdir -p /var/www/html/writable/database /var/www/html/writable/cache /var/www/html/writable/logs /var/www/html/writable/session /var/www/html/writable/uploads
php /var/www/html/app/Database/init_db.php
chown -R www-data:www-data /var/www/html/writable

exec apache2-foreground