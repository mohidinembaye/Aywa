#!/bin/sh
set -e

# Préparation et garantie d'existence des répertoires de stockage et cache
mkdir -p storage/framework/cache/data \
         storage/framework/sessions \
         storage/framework/views \
         storage/logs \
         bootstrap/cache

# Générer la clé Laravel automatiquement si elle est absente.
# Sans cette clé, l'application ne démarre pas et la route /health renvoie 500.
# Important : l'environnement Docker peut injecter APP_KEY='' depuis .env.example ;
# dans ce cas, il faut neutraliser la variable d'environnement pour laisser Laravel lire le .env généré.
if [ -z "${APP_KEY:-}" ] || [ "${APP_KEY:-}" = "" ]; then
    unset APP_KEY
fi

if ! grep -Eq '^APP_KEY=.+$' /var/www/html/.env 2>/dev/null; then
    php artisan key:generate --force >/dev/null 2>&1 || true
fi

# L'application dépend des tables Laravel (sessions/cache) et schema de la couche métier.
# Sans migration, la route /health échoue avec une erreur 500 dès le premier accès HTTP.
php artisan migrate --force >/dev/null 2>&1 || true

# Si aucun argument n'est transmis au conteneur, lancer php-fpm par défaut
if [ $# -eq 0 ]; then
    exec php-fpm
fi

# Exécution de la commande transmise (ex: php artisan test, sh, etc.)
exec "$@"
