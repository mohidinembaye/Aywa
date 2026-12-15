#!/bin/sh
set -e

PORT="${PORT:-8000}"
sed -i "s/__PORT__/${PORT}/g" /etc/nginx/http.d/default.conf

# Répertoires Laravel requis
mkdir -p /var/www/html/storage/framework/cache/data \
         /var/www/html/storage/framework/sessions \
         /var/www/html/storage/framework/views \
         /var/www/html/storage/logs \
         /var/www/html/bootstrap/cache \
         /run/nginx

chown -R www-data:www-data /var/www/html/storage /var/www/html/bootstrap/cache

# Exécuter les migrations (et le seeder si RUN_SEED=true)
if [ "${RUN_MIGRATIONS:-true}" = "true" ]; then
    php artisan migrate --force || echo "[koyeb] Attention: migrate a échoué (vérifiez la connexion DB)."
fi

if [ "${RUN_SEED:-false}" = "true" ]; then
    php artisan db:seed --force || echo "[koyeb] Attention: seed a échoué ou déjà exécuté."
fi

# Mise en cache Laravel en production
if [ "${APP_ENV:-production}" = "production" ]; then
    php artisan config:cache || true
    php artisan route:cache || true
    php artisan view:cache || true
fi

# Démarrer PHP-FPM en arrière-plan
php-fpm -D

# Démarrer un worker de file léger si QUEUE_CONNECTION != sync
if [ "${QUEUE_CONNECTION:-database}" != "sync" ]; then
    (
        while true; do
            php /var/www/html/artisan queue:work --sleep=3 --tries=3 --max-time=3600 --no-interaction || true
            sleep 5
        done
    ) &
fi

# Démarrer Nginx au premier plan
exec nginx -g "daemon off;"
