FROM php:8.2-fpm
# Instalamos extensiones necesarias para que PHP hable con la base de datos
RUN apt-get update && apt-get install -y libpng-dev libjpeg-dev libfreetype6-dev zip git unzip
RUN docker-php-ext-install pdo_mysql gd
# Instalamos Composer (el gestor de paquetes de PHP, como npm para JS)
COPY --from=composer:latest /usr/bin/composer /usr/bin/composer
WORKDIR /var/www