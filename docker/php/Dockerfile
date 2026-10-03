FROM php:8.3-cli-alpine

# Installation des dépendances système
RUN apk add --no-cache \
    curl \
    git \
    unzip \
    libzip-dev \
    mysql-client

# Installation des extensions PHP requises
RUN docker-php-ext-install \
    pdo_mysql \
    bcmath \
    pcntl \
    opcache

# Intégration de Composer 2
COPY --from=composer:2 /usr/bin/composer /usr/bin/composer

# Création de l'utilisateur non-root 'aywa' pour la conformité sécurité
RUN addgroup -g 1000 aywa && adduser -u 1000 -G aywa -s /bin/sh -D aywa

WORKDIR /var/www/html

# Script d'entrypoint pour l'initialisation et l'exécution
COPY docker/php/entrypoint.sh /usr/local/bin/entrypoint.sh
RUN chmod +x /usr/local/bin/entrypoint.sh

USER aywa

EXPOSE 8000

ENTRYPOINT ["/usr/local/bin/entrypoint.sh"]
CMD ["php", "artisan", "serve", "--host=0.0.0.0", "--port=8000"]
