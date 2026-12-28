FROM php:8.3-fpm-alpine

# Installation des dépendances système
RUN apk add --no-cache \
    curl \
    git \
    unzip \
    libzip-dev \
    libpq \
    mysql-client

# Installation des extensions PHP requises
RUN docker-php-ext-install \
    pdo_mysql \
    bcmath \
    pcntl \
    opcache

RUN apk add --no-cache --virtual .pgsql-build-deps $PHPIZE_DEPS postgresql-dev \
    && docker-php-ext-install pdo_pgsql \
    && apk del .pgsql-build-deps

RUN apk add --no-cache --virtual .build-deps $PHPIZE_DEPS \
    && pecl install redis \
    && docker-php-ext-enable redis \
    && apk del .build-deps

# Intégration de Composer 2
COPY --from=composer:2 /usr/bin/composer /usr/bin/composer

# Création de l'utilisateur non-root 'aywa' pour la conformité sécurité
RUN addgroup -g 1000 aywa && adduser -u 1000 -G aywa -s /bin/sh -D aywa

WORKDIR /var/www/html

# Installation des dépendances PHP (couche mise en cache)
COPY --chown=aywa:aywa composer.json composer.lock ./
RUN composer install --no-dev --no-scripts --no-autoloader --prefer-dist --no-interaction

# Copie du code applicatif dans l'image pour un déploiement autonome
COPY --chown=aywa:aywa . /var/www/html

RUN composer dump-autoload --optimize --no-interaction \
    && mkdir -p storage/framework/cache/data \
                storage/framework/sessions \
                storage/framework/views \
                storage/logs \
                bootstrap/cache \
    && chown -R aywa:aywa storage bootstrap/cache

# Script d'entrypoint pour l'initialisation et l'exécution
COPY docker/php/entrypoint.sh /usr/local/bin/entrypoint.sh
RUN chmod +x /usr/local/bin/entrypoint.sh

USER aywa

EXPOSE 9000

ENTRYPOINT ["/usr/local/bin/entrypoint.sh"]
CMD ["php-fpm"]
