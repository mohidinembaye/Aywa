#!/bin/sh
set -e

# Préparation et garantie d'existence des répertoires de stockage et cache
mkdir -p storage/framework/cache/data \
         storage/framework/sessions \
         storage/framework/views \
         storage/logs \
         bootstrap/cache

# Si aucun argument n'est transmis au conteneur, démarrer le serveur de développement Laravel
if [ $# -eq 0 ]; then
    exec php artisan serve --host=0.0.0.0 --port=8000
fi

# Exécution de la commande transmise (ex: php artisan test, sh, etc.)
exec "$@"
