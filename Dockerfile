# FINORA Docker image (independent from EKSPLORE)

FROM php:8.5-cli AS php-base

RUN apt-get update \
    && apt-get install -y --no-install-recommends \
        curl \
        git \
        gosu \
        unzip \
        libzip-dev \
        libpng-dev \
        libjpeg62-turbo-dev \
        libfreetype6-dev \
        libonig-dev \
    && docker-php-ext-configure gd --with-freetype --with-jpeg \
    && docker-php-ext-install -j"$(nproc)" \
        pdo_mysql \
        mbstring \
        bcmath \
        exif \
        pcntl \
        gd \
        zip \
    && apt-get clean \
    && rm -rf /var/lib/apt/lists/*

COPY --from=composer:2 /usr/bin/composer /usr/bin/composer

WORKDIR /var/www/html

# Install Laravel dependencies
FROM php-base AS vendor

COPY . .

RUN composer install \
    --no-dev \
    --prefer-dist \
    --no-interaction \
    --no-progress \
    --optimize-autoloader

# Build frontend assets
FROM node:22-alpine AS frontend

WORKDIR /app

COPY . .

RUN npm ci && npm run build

# Final application image
FROM php-base AS app

WORKDIR /var/www/html

COPY --from=vendor /var/www/html /var/www/html

COPY --from=frontend /app/public/build /var/www/html/public/build

RUN mkdir -p \
        storage/app/public \
        storage/framework/cache \
        storage/framework/sessions \
        storage/framework/views \
        storage/logs \
        bootstrap/cache \
    && rm -rf public/storage \
    && php artisan storage:link \
    && chown -R www-data:www-data storage bootstrap/cache public/storage

COPY docker/entrypoint.sh /usr/local/bin/finora-entrypoint

RUN chmod +x /usr/local/bin/finora-entrypoint

EXPOSE 8000

HEALTHCHECK --interval=15s --timeout=5s --start-period=30s --retries=5 \
    CMD curl -fsS http://127.0.0.1:8000/health/ready > /dev/null || exit 1

ENTRYPOINT ["finora-entrypoint"]

CMD ["php", "artisan", "serve", "--host=0.0.0.0", "--port=8000"]
