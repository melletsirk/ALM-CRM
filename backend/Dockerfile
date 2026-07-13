# ── Stage 1: Build ────────────────────────────────────────────────
FROM php:8.2-fpm-alpine AS builder

# Instala dependencias del sistema
RUN apk add --no-cache \
    git \
    curl \
    libpng-dev \
    libxml2-dev \
    zip \
    unzip \
    oniguruma-dev \
    postgresql-dev

# Instala extensiones PHP necesarias para Laravel + PostgreSQL
RUN docker-php-ext-install \
    pdo \
    pdo_pgsql \
    pgsql \
    mbstring \
    exif \
    pcntl \
    bcmath \
    gd \
    xml

# Instala Composer
COPY --from=composer:latest /usr/bin/composer /usr/bin/composer

WORKDIR /var/www

# Copia solo composer files primero (optimiza cache de Docker)
COPY composer.json composer.lock ./

# Instala dependencias PHP (sin dev, optimizado para producción)
RUN composer install \
    --no-dev \
    --optimize-autoloader \
    --no-scripts \
    --no-interaction \
    --prefer-dist

# Copia el resto del código
COPY . .

# ── Stage 2: Production ───────────────────────────────────────────
FROM php:8.2-fpm-alpine

# Instala Nginx y supervisord
RUN apk add --no-cache \
    nginx \
    supervisor \
    postgresql-dev \
    libpng-dev \
    oniguruma-dev \
    libxml2-dev

# Instala extensiones PHP
RUN docker-php-ext-install \
    pdo \
    pdo_pgsql \
    pgsql \
    mbstring \
    pcntl \
    bcmath \
    gd \
    xml \
    opcache

WORKDIR /var/www

# Copia la app desde el stage builder
COPY --from=builder /var/www /var/www

# Configuración de Nginx
COPY docker/nginx.conf /etc/nginx/nginx.conf

# Configuración de Supervisord (maneja Nginx + PHP-FPM juntos)
COPY docker/supervisord.conf /etc/supervisor/conf.d/supervisord.conf

# Configuración de PHP optimizada para producción
COPY docker/php.ini /usr/local/etc/php/conf.d/app.ini

RUN find /usr/local/etc -name "*.conf" -o -name "*.ini"

# Permisos de Laravel
RUN chown -R www-data:www-data /var/www \
    && chmod -R 755 /var/www/storage \
    && chmod -R 755 /var/www/bootstrap/cache

# Script de entrada (corre migraciones, cachea config, etc.)
COPY docker/entrypoint.sh /entrypoint.sh
RUN chmod +x /entrypoint.sh

EXPOSE 8080

ENTRYPOINT ["/entrypoint.sh"]
