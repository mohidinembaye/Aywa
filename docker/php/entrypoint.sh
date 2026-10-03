#!/bin/sh
set -e

# Préparation et garantie d'existence des répertoires de stockage et cache
mkdir -p storage/framework/cache/data \
         storage/framework/sessions \
         storage/framework/views \
         storage/logs \
         bootstrap/cache

# Si aucun argument n'est transmis au conteneur, lancer php-fpm par défaut
if [ $# -eq 0 ]; then
    exec php-fpm
fi

# Exécution de la commande transmise (ex: php artisan test, sh, etc.)
exec "$@"
