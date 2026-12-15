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

# Lien symbolique storage -> public/storage
php artisan storage:link >/dev/null 2>&1 || true

# Exécution des migrations avec tentatives (résilience réseau au démarrage)
if [ "${RUN_MIGRATIONS:-true}" = "true" ]; then
    MIGRATE_OK=0
    for i in 1 2 3; do
        if php artisan migrate --force; then
            MIGRATE_OK=1
            break
        fi
        echo "[koyeb] Nouvelle tentative de migration dans 3s ($i/3)..."
        sleep 3
    done

    if [ "$MIGRATE_OK" -ne 1 ]; then
        echo "[koyeb] ERREUR: les migrations ont échoué. Vérifiez DB_HOST, DB_PORT, DB_DATABASE, DB_USERNAME, DB_PASSWORD et MYSQL_ATTR_SSL_CA."
    fi
fi

# Exécution automatique du seeder si la base est vide (RUN_SEED=auto par défaut) ou si RUN_SEED=true
SEED_MODE="${RUN_SEED:-auto}"
if [ "$SEED_MODE" = "true" ]; then
    php artisan db:seed --force || echo "[koyeb] Attention: db:seed a échoué."
elif [ "$SEED_MODE" = "auto" ]; then
    USER_COUNT=$(php -r "
        require '/var/www/html/vendor/autoload.php';
        \$app = require '/var/www/html/bootstrap/app.php';
        \$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();
        try {
            echo Illuminate\Support\Facades\Schema::hasTable('users') ? App\Models\User::count() : '-1';
        } catch (Throwable \$e) {
            echo '-1';
        }
    " 2>/dev/null || echo "-1")

    if [ "$USER_COUNT" = "0" ]; then
        echo "[koyeb] Base vide détectée : exécution automatique de php artisan db:seed --force..."
        php artisan db:seed --force || echo "[koyeb] Attention: db:seed a échoué."
    fi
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
