#!/bin/sh
set -e

API_URL="${API_URL:-http://api:8080}"

# Remplace l'URL hardcodée dans tous les fichiers PHP
find /var/www/html -name "*.php" -exec sed -i "s|http://localhost:8080|${API_URL}|g" {} \;

# Dossier de sessions PHP
mkdir -p /tmp/sessions
chown www-data:www-data /tmp/sessions

# Lance PHP-FPM en arrière-plan
php-fpm -D

# Lance nginx au premier plan (process principal du container)
exec nginx -g "daemon off;"
