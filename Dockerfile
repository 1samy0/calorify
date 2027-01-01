# Le site : PHP avec le serveur web Apache
FROM php:8.3-apache

# Le module qui permet à PHP de parler à MySQL
RUN docker-php-ext-install pdo_mysql

COPY . /var/www/html/
