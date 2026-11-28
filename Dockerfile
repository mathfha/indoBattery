# syntax=docker/dockerfile:1

FROM serversideup/php:8.4-fpm-nginx AS base

USER root

RUN install-php-extensions intl gd

FROM base AS composer_deps

WORKDIR /app

COPY composer.json composer.lock ./
RUN composer install \
    --no-dev \
    --prefer-dist \
    --no-interaction \
    --no-progress \
    --optimize-autoloader \
    --no-scripts

FROM node:22-alpine AS assets

WORKDIR /app

COPY package.json package-lock.json ./
RUN npm ci

COPY vite.config.js ./
COPY resources ./resources
COPY app ./app
COPY --from=composer_deps /app/vendor ./vendor

RUN npm run build

FROM base AS production

WORKDIR /var/www/html

COPY --chown=www-data:www-data . /var/www/html
COPY --from=composer_deps --chown=www-data:www-data /app/vendor /var/www/html/vendor
COPY --from=assets --chown=www-data:www-data /app/public/build /var/www/html/public/build

RUN mkdir -p \
        storage/framework/cache/data \
        storage/framework/sessions \
        storage/framework/views \
        storage/logs \
        bootstrap/cache \
        public/images/reviews \
    && chown -R www-data:www-data \
        storage \
        bootstrap/cache \
        public/images/reviews \
        public/js \
        public/css \
        public/fonts

USER www-data

RUN php artisan package:discover --ansi \
    && php artisan filament:assets
