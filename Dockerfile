# ---------------------------------------------------------------------------
# Stage 1 — Build frontend assets (Vite + Tailwind CSS)
# ---------------------------------------------------------------------------
FROM node:24-alpine AS assets

WORKDIR /app

COPY . .

RUN npm ci --no-audit --no-fund \
    && npm run build

# ---------------------------------------------------------------------------
# Stage 2 — PHP runtime (API + Blade)
# ---------------------------------------------------------------------------
FROM php:8.5-fpm-alpine

RUN apk add --no-cache \
    nginx \
    supervisor \
    bash \
    git \
    curl \
    unzip \
    libzip-dev \
    mariadb-client \
    && docker-php-ext-install pdo_mysql zip

COPY --from=composer:2 /usr/bin/composer /usr/bin/composer

WORKDIR /var/www/html
COPY . .

# Gunakan aset yang baru dibangun, bukan hasil build lokal yang mungkin basi.
RUN rm -rf public/build
COPY --from=assets /app/public/build ./public/build

RUN composer install --no-dev --optimize-autoloader --no-interaction \
    && mkdir -p storage/framework/{sessions,views,cache} storage/logs bootstrap/cache \
    && chown -R www-data:www-data storage bootstrap/cache \
    && chmod -R 775 storage bootstrap/cache

COPY docker/nginx.conf /etc/nginx/http.d/default.conf
COPY docker/supervisord.conf /etc/supervisord.conf

EXPOSE 80
CMD ["/usr/bin/supervisord", "-c", "/etc/supervisord.conf"]
