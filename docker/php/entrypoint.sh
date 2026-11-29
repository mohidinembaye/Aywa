#!/bin/sh
set -e

# Préparation et garantie d'existence des répertoires de stockage et cache
mkdir -p storage/framework/cache/data \
         storage/framework/sessions \
         storage/framework/views \
         storage/logs \
         bootstrap/cache

# Neutraliser APP_KEY vide s'il provient d'un environnement parent
if [ -z "${APP_KEY:-}" ]; then
    unset APP_KEY
fi

if [ -f /var/www/html/.env ] && ! grep -Eq '^APP_KEY=.+$' /var/www/html/.env 2>/dev/null; then
    php artisan key:generate --force >/dev/null 2>&1 || true
fi

# Exécution des migrations uniquement si activée (évite les race conditions multi-conteneurs)
if [ "${RUN_MIGRATIONS:-true}" = "true" ]; then
    php artisan migrate --force >/dev/null 2>&1 || true
fi

if [ $# -eq 0 ]; then
    exec php-fpm
fi

exec "$@"
