FROM composer:2 AS dependencies

WORKDIR /app

ENV COMPOSER_ALLOW_SUPERUSER=1
ENV COMPOSER_MEMORY_LIMIT=-1

COPY composer.json composer.lock ./
COPY app/ ./app/
RUN composer install --no-dev --no-interaction --prefer-dist --optimize-autoloader --no-progress --ignore-platform-req=ext-intl -vvv

FROM php:8.2-apache

RUN apt-get update \
    && apt-get install -y --no-install-recommends libicu-dev libonig-dev \
    && docker-php-ext-install intl mbstring mysqli \
    && a2enmod rewrite \
    && sed -ri 's!/var/www/html!/var/www/html/public!g' /etc/apache2/sites-available/*.conf \
    && sed -ri 's/AllowOverride None/AllowOverride All/g' /etc/apache2/apache2.conf \
    && rm -rf /var/lib/apt/lists/*

ENV APACHE_DOCUMENT_ROOT=/var/www/html/public
ENV CI_WRITABLE_PATH=/tmp/rafozone/writable

WORKDIR /var/www/html

COPY --from=dependencies /app/vendor/ ./vendor/
COPY . .

EXPOSE 80
