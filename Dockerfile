FROM php:8.2-apache

RUN docker-php-ext-install pdo_mysql

RUN sed -ri 's!/var/www/html!/var/www/html/public!g' \
    /etc/apache2/sites-available/000-default.conf

WORKDIR /var/www/html

COPY public/ ./public/
COPY config/ ./config/
COPY src/ ./src/

EXPOSE 80