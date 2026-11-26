# Stage 1: Build frontend assets with Vite
FROM node:22-alpine AS assets
WORKDIR /app
COPY package.json package-lock.json* ./
RUN npm ci
COPY vite.config.js postcss.config.js* tailwind.config.js* ./
COPY resources ./resources
COPY public ./public
RUN npm run build

# Stage 2: PHP 8.3 + Apache runtime
FROM php:8.3-apache

RUN apt-get update && apt-get install -y --no-install-recommends \
    git \
    unzip \
    libsqlite3-dev \
    libzip-dev \
    libicu-dev \
    libonig-dev \
  && docker-php-ext-install -j$(nproc) pdo_sqlite zip intl mbstring opcache \
  && a2enmod rewrite headers \
  && rm -rf /var/lib/apt/lists/*

# Configure Apache DocumentRoot -> /var/www/html/public
ENV APACHE_DOCUMENT_ROOT=/var/www/html/public
RUN sed -ri -e 's!/var/www/html!${APACHE_DOCUMENT_ROOT}!g' /etc/apache2/sites-available/*.conf \
  && sed -ri -e 's!/var/www/!${APACHE_DOCUMENT_ROOT}!g' /etc/apache2/apache2.conf /etc/apache2/conf-available/*.conf \
  && sed -ri -e 's/AllowOverride None/AllowOverride All/g' /etc/apache2/apache2.conf

COPY --from=composer:2 /usr/bin/composer /usr/bin/composer

WORKDIR /var/www/html

COPY composer.json composer.lock ./
RUN composer install --no-dev --no-interaction --prefer-dist --no-scripts --optimize-autoloader

COPY . .
COPY --from=assets /app/public/build ./public/build

RUN composer dump-autoload --optimize --no-dev \
  && sed -i 's/\r$//' docker/start.sh \
  && chmod +x docker/start.sh \
  && chown -R www-data:www-data storage bootstrap/cache database

EXPOSE 8080
CMD ["./docker/start.sh"]
