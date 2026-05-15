FROM composer:2 AS vendor
WORKDIR /app
COPY composer.json composer.lock* ./
RUN composer install --no-interaction --no-dev --prefer-dist --optimize-autoloader --no-scripts || true
COPY . .
RUN composer install --no-interaction --no-dev --prefer-dist --optimize-autoloader

FROM php:8.4-cli-alpine
WORKDIR /var/www/html

RUN apk add --no-cache bash curl icu-dev oniguruma-dev libzip-dev \
    && docker-php-ext-install intl mbstring zip

COPY --from=vendor /app /var/www/html

RUN mkdir -p storage/framework/cache/data storage/framework/sessions storage/framework/testing storage/framework/views storage/logs bootstrap/cache \
    && chmod -R 775 storage bootstrap/cache

EXPOSE 8000

CMD ["sh", "-lc", "cp -n .env.example .env || true && php artisan key:generate --force --ansi || true && php artisan serve --host=0.0.0.0 --port=8000"]
