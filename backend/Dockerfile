# backend/Dockerfile
FROM php:8.2-fpm

WORKDIR /var/www/html

# Instala extensiones necesarias
RUN apt-get update && apt-get install -y \
    git \
    unzip \
    libzip-dev \
    && docker-php-ext-install zip pdo pdo_mysql

# Instala Composer
COPY --from=composer:2 /usr/bin/composer /usr/bin/composer

# Copia todo el código
COPY . .

CMD ["php-fpm"]
