FROM php:8.3-fpm-alpine

# Dépendances système + Nginx
RUN apk add --no-cache \
    nginx \
    curl \
    git \
    unzip \
    libzip-dev \
    libpq \
    mysql-client

# Extensions PHP requises par AYWA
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

# Composer 2
COPY --from=composer:2 /usr/bin/composer /usr/bin/composer

WORKDIR /var/www/html

# Dépendances PHP (sans dev)
COPY composer.json composer.lock ./
RUN composer install --no-dev --no-scripts --no-autoloader --prefer-dist --no-interaction

# Code applicatif
COPY . /var/www/html

RUN composer dump-autoload --optimize --no-interaction \
    && mkdir -p storage/framework/cache/data \
                storage/framework/sessions \
                storage/framework/views \
                storage/logs \
                bootstrap/cache \
                /run/nginx \
    && chown -R www-data:www-data storage bootstrap/cache

# Configuration Nginx & Entrypoint Koyeb
COPY docker/koyeb/nginx.conf /etc/nginx/http.d/default.conf
COPY docker/koyeb/entrypoint.sh /usr/local/bin/koyeb-entrypoint.sh
RUN chmod +x /usr/local/bin/koyeb-entrypoint.sh

EXPOSE 8000

ENTRYPOINT ["/usr/local/bin/koyeb-entrypoint.sh"]
