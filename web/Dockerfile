FROM php:8.2-apache

# Extensión para que PHP pueda conectarse a MariaDB
RUN docker-php-ext-install pdo pdo_mysql

COPY . /var/www/html/

EXPOSE 80
